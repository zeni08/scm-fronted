<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PembelianController extends Controller
{
    public function index()
    {
        $response = Http::get('http://localhost:8080/api/pembelian');

        $daftarPembelian = [];
        if ($response->successful()) {
            $daftarPembelian = $response->json();
        } else {
            Log::error('Gagal mengambil data dari API Pembelian: ' . $response->body());
        }

        return view('pembelian.index', ['daftarPembelian' => $daftarPembelian]);
    }

    // app/Http/Controllers/PembelianController.php
// ... di dalam class PembelianController
public function create()
{
    // Ambil daftar supplier
    $supplierResponse = Http::get('http://localhost:8080/api/supplier');
    $daftarSupplier = $supplierResponse->successful() ? $supplierResponse->json() : [];

    // TAMBAHAN: Ambil daftar produk
    $produkResponse = Http::get('http://localhost:8080/api/produk');
    $daftarProduk = $produkResponse->successful() ? $produkResponse->json() : [];

    // Kirim KEDUA data (supplier dan produk) ke view
    return view('pembelian.create', [
        'daftarSupplier' => $daftarSupplier,
        'daftarProduk'   => $daftarProduk, // Variabel baru
    ]);
}

public function store(Request $request)
{
    // 1. Ambil data detail produk dari form.
    //    Laravel akan menerimanya sebagai array karena nama inputnya (contoh: name="produk_id[]")
    $produk_ids = $request->input('produk_id');
    $jumlahs = $request->input('jumlah');
    $hargas = $request->input('harga_beli_satuan');

    // 2. Susun ulang data detail menjadi format yang benar untuk API Go
    $details = [];
    $totalBiaya = 0;

    if (is_array($produk_ids)) {
        for ($i = 0; $i < count($produk_ids); $i++) {
            // Pastikan semua data ada untuk baris ini
            if (isset($produk_ids[$i], $jumlahs[$i], $hargas[$i])) {
                $subtotal = (int)$jumlahs[$i] * (float)$hargas[$i];
                $details[] = [
                    'produk_id'        => (int)$produk_ids[$i],
                    'jumlah'           => (int)$jumlahs[$i],
                    'harga_beli_satuan'=> (float)$hargas[$i],
                    'subtotal'         => $subtotal,
                ];
                $totalBiaya += $subtotal;
            }
        }
    }

    // 3. Susun payload (data lengkap) untuk dikirim ke API Go
    $payload = [
        'supplier_id'   => (int) $request->input('supplier_id'),
        'tanggal_pesan' => $request->input('tanggal_pesan'),
        'status'        => 'Dipesan', // Status default saat pesanan baru dibuat
        'total_biaya'   => $totalBiaya,
        'details'       => $details,
    ];

    // 4. Kirim data ke API Go
    $response = Http::post('http://localhost:8080/api/pembelian', $payload);

    // 5. Tangani respons dari API
    if ($response->successful()) {
        return redirect()->route('pembelian.index')->with('success', 'Pesanan pembelian berhasil dibuat!');
    } else {
        return back()->with('error', 'Gagal membuat pesanan pembelian: ' . $response->body());
    }
}

public function show($id)
{
    // Panggil API Go untuk mengambil data detail satu pembelian
    $response = Http::get('http://localhost:8080/api/pembelian/' . $id);

    if ($response->successful()) {
        $pembelian = $response->json();
        // Tampilkan view 'pembelian.show' dan kirim data pembelian tersebut
        return view('pembelian.show', ['pembelian' => $pembelian]);
    } else {
        // Jika tidak ditemukan, kembali ke daftar dengan pesan error
        return redirect()->route('pembelian.index')->with('error', 'Pesanan pembelian tidak ditemukan.');
    }
}

// app/Http/Controllers/PembelianController.php
public function destroy($id)
{
    $response = Http::delete('http://localhost:8080/api/pembelian/' . $id);

    if ($response->successful()) {
        return redirect()->route('pembelian.index')->with('success', 'Pesanan pembelian berhasil dihapus!');
    } else {
        return back()->with('error', 'Gagal menghapus pesanan pembelian: ' . $response->body());
    }
}

// app/Http/Controllers/PembelianController.php
public function update(Request $request, $id)
{
    $produk_ids = $request->input('produk_id');
    $jumlahs = $request->input('jumlah');
    $hargas = $request->input('harga_beli_satuan');

    $details = [];
    $totalBiaya = 0;
    if (is_array($produk_ids)) {
        for ($i = 0; $i < count($produk_ids); $i++) {
            if (isset($produk_ids[$i], $jumlahs[$i], $hargas[$i])) {
                $subtotal = (int)$jumlahs[$i] * (float)$hargas[$i];
                $details[] = [
                    'produk_id'        => (int)$produk_ids[$i],
                    'jumlah'           => (int)$jumlahs[$i],
                    'harga_beli_satuan'=> (float)$hargas[$i],
                    'subtotal'         => $subtotal,
                ];
                $totalBiaya += $subtotal;
            }
        }
    }

    $payload = [
        'supplier_id'   => (int) $request->input('supplier_id'),
        'tanggal_pesan' => $request->input('tanggal_pesan'),
        'total_biaya'   => $totalBiaya,
        'details'       => $details,
    ];

    // Panggil API Go dengan method PUT
    $response = Http::put('http://localhost:8080/api/pembelian/' . $id, $payload);

    if ($response->successful()) {
        return redirect()->route('pembelian.index')->with('success', 'Pesanan pembelian berhasil diupdate!');
    } else {
        return back()->with('error', 'Gagal mengupdate pesanan pembelian: ' . $response->body());
    }
}

public function terima($id)
{
    $response = Http::put('http://localhost:8080/api/pembelian/' . $id . '/terima');

    if ($response->successful()) {
        return redirect()->route('pembelian.show', $id)->with('success', 'Pesanan berhasil diterima! Stok telah diperbarui.');
    } else {
        // Ambil detail error dari respons JSON
        $errorData = $response->json();
        // Gunakan data_get untuk mengambil 'detail' dengan aman, jika tidak ada, beri pesan default
        $detailMessage = data_get($errorData, 'detail', 'Tidak ada detail error dari API.');

        // Tampilkan pesan error yang lebih detail
        return redirect()->route('pembelian.show', $id)->with('error', 'Gagal memproses penerimaan. Error dari server: ' . $detailMessage);
    }
}
}
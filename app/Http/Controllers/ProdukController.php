<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // Gunakan Facade HTTP
use Illuminate\Support\Facades\Log;

class ProdukController extends Controller
{
   public function index()
{
    // Selalu inisialisasi $produk sebagai array kosong untuk keamanan
    $produk = []; 

    // Panggil API Golang
    $response = Http::get('http://localhost:8080/api/produk');

    // Periksa apakah request berhasil (status code 2xx)
    if ($response->successful()) {
        $produk = $response->json();
    } else {
        // Jika gagal, $produk akan tetap menjadi array kosong yang aman.
        // Kita juga bisa tambahkan log untuk membantu debugging di masa depan.
        Log::error('Gagal mengambil data dari API Go: ' . $response->body());
    }

    // Kirim data ke view. $produk di sini dijamin sebuah array.
    return view('produk.index', ['daftarProduk' => $produk]);
}

    // (Di dalam class ProdukController)

// Menampilkan halaman form tambah produk
public function create()
{

    return view('produk.create');
}

// Menyimpan data produk baru
public function store(Request $request)
{
    // Panggil API backend Go dengan method POST
    // ...
$response = Http::post('http://localhost:8080/api/produk', [
    'sku' => $request->input('sku'),
    'nama_produk' => $request->input('nama_produk'),
    'kategori' => $request->input('kategori'), // <-- TAMBAHKAN BARIS INI
    'satuan' => $request->input('satuan'),
    'harga_jual' => (float) $request->input('harga_jual'),
]);
// ...

    if ($response->successful()) {
        // Jika berhasil, kembali ke halaman daftar produk dengan pesan sukses
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    } else {
        // Jika gagal, kembali ke form dengan pesan error
        return back()->with('error', 'Gagal menambahkan produk: ' . $response->body());
    }
}
public function edit($id)
{
    // Panggil API Go untuk mengambil data satu produk berdasarkan ID
    // Pastikan URL ini sudah benar
    $response = Http::get('http://localhost:8080/api/produk/' . $id);

    if ($response->successful()) {
        $produk = $response->json();
        // Tampilkan view 'produk.edit' dan kirim data produk tersebut
        return view('produk.edit', ['produk' => $produk]);
    } else {
        // Jika produk tidak ditemukan di API, kembali ke daftar dengan error
        return redirect()->route('produk.index')->with('error', 'Produk tidak ditemukan.');
    }
}

public function update(Request $request, $id)
{
    // Panggil API Go dengan method PUT
    $response = Http::put('http://localhost:8080/api/produk/' . $id, [
        'sku' => $request->input('sku'),
        'nama_produk' => $request->input('nama_produk'),
        'kategori' => $request->input('kategori'),
        'satuan' => $request->input('satuan'),
        'harga_jual' => (float) $request->input('harga_jual'),
    ]);

    if ($response->successful()) {
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate!');
    } else {
        return back()->with('error', 'Gagal mengupdate produk: ' . $response->body());
    }
}

public function destroy($id)
{
    // Panggil API Go dengan method DELETE
    $response = Http::delete('http://localhost:8080/api/produk/' . $id);

    if ($response->successful()) {
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    } else {
        return back()->with('error', 'Gagal menghapus produk: ' . $response->body());
    }
}

public function show($id)
{
    // Panggil API Go untuk mengambil data satu produk
    $response = Http::get('http://localhost:8080/api/produk/' . $id);

    if ($response->successful()) {
        $produk = $response->json();
        // Tampilkan view 'produk.show' (yang akan kita buat) dan kirim datanya
        return view('produk.show', ['produk' => $produk]);
    } else {
        // Jika produk tidak ditemukan, kembali ke daftar
        return redirect()->route('produk.index')->with('error', 'Produk tidak ditemukan.');
    }
}

}
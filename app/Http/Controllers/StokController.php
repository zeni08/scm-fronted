<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StokController extends Controller
{
    public function index()
    {
        $response = Http::get('http://localhost:8080/api/stok');
        $daftarStok = $response->successful() ? $response->json() : [];
        return view('stok.index', ['daftarStok' => $daftarStok]);
    }

    // --- METHOD YANG BARU DITAMBAHKAN ---
    public function showAdjustForm()
    {
        $produkResponse = Http::get('http://localhost:8080/api/produk');
        $daftarProduk = $produkResponse->successful() ? $produkResponse->json() : [];

        $gudangResponse = Http::get('http://localhost:8080/api/gudang');
        $daftarGudang = $gudangResponse->successful() ? $gudangResponse->json() : [];

        return view('stok.adjust', [
            'daftarProduk' => $daftarProduk,
            'daftarGudang' => $daftarGudang,
        ]);
    }

    // --- METHOD UNTUK LANGKAH SELANJUTNYA ---
    public function storeAdjustment(Request $request)
    {
        $response = Http::post('http://localhost:8080/api/stok/adjust', [
            'produk_id' => (int) $request->input('produk_id'),
            'gudang_id' => (int) $request->input('gudang_id'),
            'jumlah'    => (int) $request->input('jumlah'),
        ]);

        if ($response->successful()) {
            return redirect()->route('stok.index')->with('success', 'Stok berhasil disesuaikan!');
        } else {
            return back()->with('error', 'Gagal menyesuaikan stok: ' . $response->body());
        }
    }
}
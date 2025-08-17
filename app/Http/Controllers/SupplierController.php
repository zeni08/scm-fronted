<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    /**
     * Menampilkan daftar semua supplier.
     */
    public function index()
    {
        $response = Http::get('http://localhost:8080/api/supplier');

        $daftarSupplier = [];
        if ($response->successful()) {
            $daftarSupplier = $response->json();
        } else {
            Log::error('Gagal mengambil data dari API Supplier: ' . $response->body());
        }

        return view('supplier.index', ['daftarSupplier' => $daftarSupplier]);
    }

    /**
     * Menampilkan form untuk membuat supplier baru.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Menyimpan supplier baru ke database.
     */
    public function store(Request $request)
    {
        $response = Http::post('http://localhost:8080/api/supplier', [
            'nama_supplier' => $request->input('nama_supplier'),
            'alamat' => $request->input('alamat'),
            'kontak' => $request->input('kontak'),
            'contact_person' => $request->input('contact_person'),
            'rating' => (float) $request->input('rating'),
        ]);

        if ($response->successful()) {
            return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan!');
        } else {
            return back()->with('error', 'Gagal menambahkan supplier: ' . $response->body());
        }
    }


    // ... di dalam class SupplierController

    
    /**
     * Menampilkan form untuk mengedit supplier.
     */
    public function edit($id)
    {
        $response = Http::get('http://localhost:8080/api/supplier/' . $id);

        if ($response->successful()) {
            $supplier = $response->json();
            return view('supplier.edit', ['supplier' => $supplier]);
        } else {
            return redirect()->route('supplier.index')->with('error', 'Supplier tidak ditemukan.');
        }
    }
    
    // app/Http/Controllers/SupplierController.php
// ... (di dalam class SupplierController)
public function update(Request $request, $id)
{
    // Panggil API Go dengan method PUT untuk mengirim data yang sudah diubah
    $response = Http::put('http://localhost:8080/api/supplier/' . $id, [
        'nama_supplier' => $request->input('nama_supplier'),
        'alamat' => $request->input('alamat'),
        'kontak' => $request->input('kontak'),
        'contact_person' => $request->input('contact_person'),
        'rating' => (float) $request->input('rating'),
    ]);

    if ($response->successful()) {
        // Jika sukses, kembali ke daftar supplier dengan pesan sukses
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diupdate!');
    } else {
        // Jika gagal, kembali ke halaman sebelumnya (form edit) dengan pesan error
        return back()->with('error', 'Gagal mengupdate supplier: ' . $response->body());
    }
}

public function destroy($id)
{
    // Panggil API Go dengan method DELETE
    $response = Http::delete('http://localhost:8080/api/supplier/' . $id);

    if ($response->successful()) {
        // Jika sukses, kembali ke daftar supplier dengan pesan sukses
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus!');
    } else {
        // Jika gagal, kembali ke halaman sebelumnya dengan pesan error
        return back()->with('error', 'Gagal menghapus supplier: ' . $response->body());
    }
}

/**
 * Menampilkan detail satu supplier.
 */
public function show($id)
{
    // 1. Panggil API Go untuk mengambil data satu supplier berdasarkan ID
    $response = Http::get('http://localhost:8080/api/supplier/' . $id);

    // 2. Periksa apakah panggilannya berhasil (mendapat respons sukses)
    if ($response->successful()) {
        
        // 3. Ambil data JSON dari respons dan kirim ke view 'supplier.show'
        $supplier = $response->json();
        return view('supplier.show', ['supplier' => $supplier]);

    } else {
        
        // 4. Jika gagal (misal, supplier tidak ditemukan),
        //    kembali ke halaman daftar dengan pesan error.
        return redirect()->route('supplier.index')->with('error', 'Supplier tidak ditemukan.');
    }
}

}
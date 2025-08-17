<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GudangController extends Controller
{
    public function index()
    {
        $response = Http::get('http://localhost:8080/api/gudang');
        $daftarGudang = $response->successful() ? $response->json() : [];
        return view('gudang.index', ['daftarGudang' => $daftarGudang]);
    }

    public function create()
    {
        return view('gudang.create');
    }

    public function store(Request $request)
    {
        $response = Http::post('http://localhost:8080/api/gudang', [
            'nama_gudang' => $request->input('nama_gudang'),
            'lokasi' => $request->input('lokasi'),
        ]);
        return redirect()->route('gudang.index')->with('success', 'Gudang berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $response = Http::get('http://localhost:8080/api/gudang/' . $id);
        $gudang = $response->successful() ? $response->json() : null;
        if (!$gudang) {
            return redirect()->route('gudang.index')->with('error', 'Gudang tidak ditemukan.');
        }
        return view('gudang.edit', ['gudang' => $gudang]);
    }

    public function update(Request $request, $id)
    {
        $response = Http::put('http://localhost:8080/api/gudang/' . $id, [
            'nama_gudang' => $request->input('nama_gudang'),
            'lokasi' => $request->input('lokasi'),
        ]);
        return redirect()->route('gudang.index')->with('success', 'Gudang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $response = Http::delete('http://localhost:8080/api/gudang/' . $id);
        return redirect()->route('gudang.index')->with('success', 'Gudang berhasil dihapus!');
    }
}
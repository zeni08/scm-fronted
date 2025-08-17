@extends('layouts.app')

{{-- Mengatur judul halaman yang akan tampil di tab browser --}}
@section('title', 'Manajemen Produk')

{{-- Semua konten unik untuk halaman ini diletakkan di dalam section 'content' --}}
@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h1 class="h3 mb-0">Manajemen Produk</h1>
        </div>
        <div class="card-body">
            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tombol Aksi di Atas Tabel --}}
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('pembelian.create') }}" class="btn btn-success me-2">Buat Pesanan Baru</a>
                <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk Baru</a>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th>Satuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarProduk as $produk)
                            <tr>
                                <td>{{ $produk['produk_id'] }}</td>
                                <td><span class="badge bg-secondary">{{ $produk['sku'] }}</span></td>
                                <td>{{ $produk['nama_produk'] }}</td>
                                <td>{{ data_get($produk, 'kategori.String', 'N/A') }}</td>
                                <td>Rp {{ number_format($produk['harga_jual'], 2, ',', '.') }}</td>
                                <td>{{ $produk['satuan'] }}</td>
                                <td>
                                    <a href="{{ route('produk.show', ['id' => $produk['produk_id']]) }}" class="btn btn-sm btn-info">Detail</a>
                                    <a href="{{ route('produk.edit', ['id' => $produk['produk_id']]) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('produk.destroy', ['id' => $produk['produk_id']]) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Tidak ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
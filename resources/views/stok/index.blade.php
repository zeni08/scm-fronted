@extends('layouts.app')

@section('title', 'Manajemen Stok')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h1 class="h3 mb-0">Manajemen Stok</h1>
    </div>
    <div class="card-body">
         @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('stok.adjust.create') }}" class="btn btn-info">Sesuaikan Stok</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID Stok</th>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th>Jumlah</th>
                        <th>Terakhir Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarStok as $stok)
                        <tr>
                            <td>{{ $stok['stok_id'] }}</td>
                            <td>{{ $stok['nama_produk'] }}</td>
                            <td>{{ $stok['nama_gudang'] }}</td>
                            <td>{{ $stok['jumlah'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($stok['tanggal_update'])->format('d M Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Manajemen Pembelian')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h1 class="h3 mb-0">Manajemen Pembelian</h1>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('pembelian.create') }}" class="btn btn-primary">Buat Pesanan Baru</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Supplier</th>
                        <th>Tanggal Pesan</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPembelian as $pembelian)
                        <tr>
                            <td>#{{ $pembelian['pembelian_id'] }}</td>
                            <td>{{ $pembelian['nama_supplier'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($pembelian['tanggal_pesan'])->format('d M Y') }}</td>
                            <td>Rp {{ number_format(data_get($pembelian, 'total_biaya.Float64', 0), 2, ',', '.') }}</td>
                            <td>
                                @if($pembelian['status'] == 'Dipesan')
                                    <span class="badge text-bg-primary">{{ $pembelian['status'] }}</span>
                                @else
                                    <span class="badge text-bg-success">{{ $pembelian['status'] }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pembelian.show', ['id' => $pembelian['pembelian_id']]) }}" class="btn btn-sm btn-info">Detail</a>
                                {{-- Kita belum buat fitur edit pembelian, jadi linknya placeholder --}}
                                <a href="#" class="btn btn-sm btn-warning disabled">Edit</a>
                                <form action="{{ route('pembelian.destroy', ['id' => $pembelian['pembelian_id']]) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus pesanan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data pesanan pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
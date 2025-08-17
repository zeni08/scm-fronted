@extends('layouts.app')

@section('title', 'Manajemen Gudang')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
        <h1 class="h3 mb-0">Manajemen Gudang</h1>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('gudang.create') }}" class="btn btn-secondary">Tambah Gudang Baru</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Gudang</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarGudang as $gudang)
                        <tr>
                            <td>{{ $gudang['gudang_id'] }}</td>
                            <td>{{ $gudang['nama_gudang'] }}</td>
                            <td>{{ $gudang['lokasi'] }}</td>
                            <td>
                                <a href="{{ route('gudang.edit', ['id' => $gudang['gudang_id']]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('gudang.destroy', ['id' => $gudang['gudang_id']]) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus gudang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data gudang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
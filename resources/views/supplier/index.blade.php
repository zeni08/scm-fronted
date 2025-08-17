@extends('layouts.app')

@section('title', 'Manajemen Supplier')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h1 class="h3 mb-0">Manajemen Supplier</h1>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('supplier.create') }}" class="btn btn-success">Tambah Supplier Baru</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>
                        <th>Contact Person</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarSupplier as $supplier)
                        <tr>
                            <td>{{ $supplier['supplier_id'] }}</td>
                            <td>{{ $supplier['nama_supplier'] }}</td>
                            <td>{{ data_get($supplier, 'kontak.String', '-') }}</td>
                            <td>{{ data_get($supplier, 'contact_person.String', '-') }}</td>
                            <td>{{ data_get($supplier, 'rating.Float64', 'N/A') }}</td>
                            <td>
                                <a href="{{ route('supplier.show', ['id' => $supplier['supplier_id']]) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('supplier.edit', ['id' => $supplier['supplier_id']]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('supplier.destroy', ['id' => $supplier['supplier_id']]) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus supplier ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
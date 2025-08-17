<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h1 class="h3 mb-0">Edit Supplier: {{ $supplier['nama_supplier'] }}</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('supplier.update', ['id' => $supplier['supplier_id']]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama_supplier" class="form-label">Nama Supplier</label>
                        <input type="text" class="form-control" id="nama_supplier" name="nama_supplier" value="{{ $supplier['nama_supplier'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ $supplier['alamat']['String'] ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="kontak" class="form-label">Kontak (Telepon/Email)</label>
                        <input type="text" class="form-control" id="kontak" name="kontak" value="{{ $supplier['kontak']['String'] ?? '' }}">
                    </div>
                     <div class="mb-3">
                        <label for="contact_person" class="form-label">Contact Person</label>
                        <input type="text" class="form-control" id="contact_person" name="contact_person" value="{{ $supplier['contact_person']['String'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating (1.0 - 5.0)</label>
                        <input type="number" step="0.1" min="1" max="5" class="form-control" id="rating" name="rating" value="{{ $supplier['rating']['Float64'] ?? '' }}">
                    </div>
                    <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
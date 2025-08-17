<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h1 class="h3 mb-0">Edit Produk: {{ $produk['nama_produk'] }}</h1>
            </div>
            <div class="card-body">
                
                {{-- INI BAGIAN PALING PENTING YANG DIPERBAIKI --}}
                {{-- Action form ini mengarah ke route 'produk.update' --}}
                <form action="{{ route('produk.update', ['id' => $produk['produk_id']]) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Memberitahu Laravel ini adalah request UPDATE --}}

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $produk['nama_produk'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="sku" class="form-label">SKU (Stock Keeping Unit)</label>
                        <input type="text" class="form-control" id="sku" name="sku" value="{{ $produk['sku'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="kategori" name="kategori" value="{{ $produk['kategori']['String'] ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label for="harga_jual" class="form-label">Harga Jual</label>
                        <input type="number" step="0.01" class="form-control" id="harga_jual" name="harga_jual" value="{{ $produk['harga_jual'] }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="satuan" class="form-label">Satuan (e.g., Pcs, Kg, Box)</label>
                        <input type="text" class="form-control" id="satuan" name="satuan" value="{{ $produk['satuan'] }}" required>
                    </div>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
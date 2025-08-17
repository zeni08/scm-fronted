<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h1 class="h3 mb-0">Detail Produk</h1>
            </div>
            <div class="card-body">
                <h5 class="card-title mb-4">{{ $produk['nama_produk'] }}</h5>

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 25%;">ID Produk</th>
                            <td>{{ $produk['produk_id'] }}</td>
                        </tr>
                        <tr>
                            <th>SKU</th>
                            <td><span class="badge bg-secondary">{{ $produk['sku'] }}</span></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $produk['kategori']['String'] ?? 'Tidak ada kategori' }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $produk['deskripsi']['String'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>Rp {{ number_format($produk['harga_jual'], 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Satuan</th>
                            <td>{{ $produk['satuan'] }}</td>
                        </tr>
                         <tr>
                            <th>Berat</th>
                            <td>{{ $produk['berat_kg']['Float64'] ?? '0' }} Kg</td>
                        </tr>
                    </tbody>
                </table>

                <a href="{{ route('produk.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>
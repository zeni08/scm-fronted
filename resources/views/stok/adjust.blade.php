<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesuaikan Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h1>Form Penyesuaian Stok</h1>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <form action="{{ route('stok.adjust.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="produk_id" class="form-label">Produk</label>
                        <select name="produk_id" id="produk_id" class="form-select" required>
                            <option value="">Pilih Produk...</option>
                            @foreach($daftarProduk as $produk)
                                <option value="{{ $produk['produk_id'] }}">{{ $produk['nama_produk'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="gudang_id" class="form-label">Gudang</label>
                        <select name="gudang_id" id="gudang_id" class="form-select" required>
                            <option value="">Pilih Gudang...</option>
                            @foreach($daftarGudang as $gudang)
                                <option value="{{ $gudang['gudang_id'] }}">{{ $gudang['nama_gudang'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Stok Baru</label>
                        <input type="number" class="form-control" id="jumlah" name="jumlah" min="0" required placeholder="Masukkan jumlah stok...">
                    </div>
                    <a href="{{ route('stok.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
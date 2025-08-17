<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan Pembelian - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h1 class="h3 mb-0">Detail Pesanan #{{ data_get($pembelian, 'pembelian_id') }}</h1>
            </div>
            <div class="card-body">
                {{-- Bagian Informasi Header --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Supplier:</strong> {{ data_get($pembelian, 'nama_supplier') }} <br>
                        <strong>Status:</strong> <span class="badge bg-info">{{ data_get($pembelian, 'status') }}</span>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Tanggal Pesan:</strong> {{ \Carbon\Carbon::parse(data_get($pembelian, 'tanggal_pesan'))->format('d M Y') }} <br>
                        <strong>Estimasi Tiba:</strong> {{ data_get($pembelian, 'estimasi_tiba.String', 'N/A') }}
                    </div>
                </div>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <strong>Gagal!</strong> {{ session('error') }}
                    </div>
                @endif
                {{-- Bagian Tabel Detail Produk --}}
                <h5 class="mb-3">Rincian Produk</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (data_get($pembelian, 'details', []) as $detail)
                                <tr>
                                    <td>{{ $detail['nama_produk'] }}</td>
                                    <td>{{ $detail['jumlah'] }}</td>
                                    <td>Rp {{ number_format($detail['harga_beli_satuan'], 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail['subtotal'], 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada item produk dalam pesanan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Biaya:</th>
                                <th class="fw-bold">Rp {{ number_format(data_get($pembelian, 'total_biaya.Float64', 0), 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
                @if ($pembelian['status'] == 'Dipesan')
                <form action="{{ route('pembelian.terima', ['id' => $pembelian['pembelian_id']]) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PUT') {{-- Kita gunakan method PUT karena ini aksi update status --}}
                    <button type="submit" class="btn btn-success mt-3" onclick="return confirm('Anda yakin ingin mengubah status menjadi Diterima? Stok akan diperbarui secara otomatis.');">
                        Tandai Sebagai Diterima
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
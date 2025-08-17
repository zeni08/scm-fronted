<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Supplier - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h1 class="h3 mb-0">Detail Supplier</h1>
            </div>
            <div class="card-body">
                <h5 class="card-title mb-4">{{ data_get($supplier, 'nama_supplier', 'Nama Tidak Ditemukan') }}</h5>

                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 25%;">ID Supplier</th>
                            <td>{{ data_get($supplier, 'supplier_id', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ data_get($supplier, 'alamat.String', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Kontak</th>
                            <td>{{ data_get($supplier, 'kontak.String', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Contact Person</th>
                            <td>{{ data_get($supplier, 'contact_person.String', '-') }}</td>
                        </tr>
                        <tr>
                            <th>Rating</th>
                            <td>{{ number_format(data_get($supplier, 'rating.Float64', 0), 1) }} / 5.0</td>
                        </tr>
                    </tbody>
                </table>

                <a href="{{ route('supplier.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>
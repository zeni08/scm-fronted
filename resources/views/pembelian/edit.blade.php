<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan Pembelian - SCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h1 class="h3 mb-0">Edit Pesanan Pembelian #{{ $pembelian['pembelian_id'] }}</h1>
            </div>
            <div class="card-body">
                {{-- Form ini akan kita aktifkan di langkah selanjutnya --}}
                <form action="{{ route('pembelian.update', ['id' => $pembelian['pembelian_id']]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- BAGIAN HEADER PEMBELIAN --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select class="form-select" id="supplier_id" name="supplier_id" required>
                                <option value="">Pilih Supplier...</option>
                                @foreach ($daftarSupplier as $supplier)
                                    <option value="{{ $supplier['supplier_id'] }}" {{ $supplier['supplier_id'] == $pembelian['supplier_id'] ? 'selected' : '' }}>
                                        {{ $supplier['nama_supplier'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_pesan" class="form-label">Tanggal Pesan</label>
                            <input type="date" class="form-control" id="tanggal_pesan" name="tanggal_pesan" value="{{ \Carbon\Carbon::parse($pembelian['tanggal_pesan'])->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    <hr>
                    {{-- BAGIAN DETAIL PRODUK --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Detail Produk</h5>
                        <button type="button" id="tambah-produk" class="btn btn-secondary btn-sm">Tambah Produk</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Produk</th>
                                    <th style="width: 15%;">Jumlah</th>
                                    <th style="width: 25%;">Harga Beli Satuan</th>
                                    <th style="width: 25%;">Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="detail-produk-list">
                                {{-- Baris yang sudah ada akan dibuat oleh JavaScript di sini --}}
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    {{-- BAGIAN TOTAL & TOMBOL SUBMIT --}}
                    <div class="text-end">
                        <h4>Total Biaya: <span id="total-biaya-span" class="fw-bold">Rp 0,00</span></h4>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <template id="produk-row-template">
        <tr>
            <td><select class="form-select produk-select" name="produk_id[]" required><option value="">Pilih Produk...</option></select></td>
            <td><input type="number" class="form-control jumlah" name="jumlah[]" value="1" min="1" required></td>
            <td><input type="number" class="form-control harga" name="harga_beli_satuan[]" step="100" min="0" required></td>
            <td><input type="text" class="form-control subtotal" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button></td>
        </tr>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const allProducts = @json($daftarProduk);
            const existingDetails = @json($pembelian['details']);
            
            const tombolTambah = document.getElementById('tambah-produk');
            const detailList = document.getElementById('detail-produk-list');
            const template = document.getElementById('produk-row-template');

            function addRow(detail = null) {
                const newRow = template.content.cloneNode(true);
                const produkSelect = newRow.querySelector('.produk-select');

                if (allProducts.length > 0) {
                    allProducts.forEach(function (produk) {
                        const option = new Option(produk.nama_produk, produk.produk_id);
                        if(detail && produk.produk_id == detail.produk_id) {
                            option.selected = true;
                        }
                        produkSelect.add(option);
                    });
                }

                if(detail) {
                    newRow.querySelector('.jumlah').value = detail.jumlah;
                    newRow.querySelector('.harga').value = detail.harga_beli_satuan;
                }
                
                detailList.appendChild(newRow);
            }
            
            tombolTambah.addEventListener('click', () => addRow());

            detailList.addEventListener('input', (e) => {
                if (e.target.classList.contains('jumlah') || e.target.classList.contains('harga')) calculateTotals();
            });

            detailList.addEventListener('click', (e) => {
                if (e.target.classList.contains('hapus-baris')) {
                    e.target.closest('tr').remove();
                    calculateTotals();
                }
            });

            function calculateTotals() {
                let grandTotal = 0;
                detailList.querySelectorAll('tr').forEach((row) => {
                    const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
                    const harga = parseFloat(row.querySelector('.harga').value) || 0;
                    const subtotal = jumlah * harga;
                    row.querySelector('.subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');
                    grandTotal += subtotal;
                });
                document.getElementById('total-biaya-span').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
            }

            // Saat halaman dimuat, buat baris untuk setiap item detail yang sudah ada
            if (existingDetails) {
                existingDetails.forEach(detail => addRow(detail));
            }
            calculateTotals(); // Hitung total awal
        });
    </script>
</body>
</html>
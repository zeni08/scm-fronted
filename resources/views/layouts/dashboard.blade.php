@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <h1 class="mb-4">Dashboard</h1>

    {{-- Baris untuk Kartu Statistik --}}
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-uppercase small">Produk</div>
                        <div class="h2 fw-bold">{{ data_get($stats, 'jumlah_produk', 0) }}</div>
                    </div>
                    <i class="bi bi-box-seam" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
        {{-- ... (lanjutkan untuk kartu supplier, pesanan, dan gudang dengan pola yang sama) ... --}}
    </div>

    {{-- Baris untuk Grafik dan Tabel --}}
    <div class="row mt-2">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">Stok Berdasarkan Produk</div>
                <div class="card-body"><canvas id="stokChart" style="min-height: 250px;"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header">5 Pesanan Pembelian Terakhir</div>
                <div class="card-body table-responsive p-2">
                    <table class="table table-sm table-hover mb-0">
                        <tbody>
                            @forelse($pembelianTerakhir as $pembelian)
                            <tr>
                                <td>
                                    <a href="{{ route('pembelian.show', $pembelian['pembelian_id']) }}" class="text-decoration-none text-dark">
                                        <strong>#{{$pembelian['pembelian_id']}}</strong> - {{$pembelian['nama_supplier']}}
                                        <br>
                                        <small class="text-muted">{{\Carbon\Carbon::parse($pembelian['tanggal_pesan'])->diffForHumans()}}</small>
                                    </a>
                                </td>
                                <td class="text-end align-middle">
                                    @if($pembelian['status'] == 'Dipesan')
                                        <span class="badge rounded-pill text-bg-primary">{{$pembelian['status']}}</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-success">{{$pembelian['status']}}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td>Tidak ada data pembelian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('http://localhost:8080/api/dashboard/stok-per-produk')
        .then(response => response.ok ? response.json() : Promise.reject('Failed to load'))
        .then(data => {
            if (!data.labels || data.labels.length === 0) return;
            const ctx = document.getElementById('stokChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Jumlah Stok',
                        data: data.data,
                        backgroundColor: 'rgba(25, 135, 84, 0.6)',
                        borderColor: 'rgba(25, 135, 84, 1)',
                        borderWidth: 1
                    }]
                },
                options: { scales: { y: { beginAtZero: true } }, maintainAspectRatio: false }
            });
        })
        .catch(error => console.error('Error fetching chart data:', error));
});
</script>
@endpush
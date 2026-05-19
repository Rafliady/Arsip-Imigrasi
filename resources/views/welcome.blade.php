@extends('layout.admin')

@section('content')
<style>
    /* Animasi Hover untuk Kotak Statistik */
    .stat-card {
        transition: all 0.3s ease-in-out;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    /* Tambahan agar saat card diklik, warna tulisan tidak berubah biru seperti link biasa */
    a.card-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }
</style>

<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-9">
            <div class="mb-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                    <i class="bi bi-calendar3 me-2"></i>{{ date('d M Y') }}
                </span>
            </div>
            <h3 class="fw-bold text-dark mb-1">Sistem Pengolahan Arsip</h3>
            <p class="text-secondary mb-0">Monitor data kearsipan Kantor Imigrasi Wonosobo secara realtime.</p>
        </div>
        <div class="col-md-3 text-end d-none d-md-block">
            <img src="https://illustrations.popsy.co/blue/work-from-home.svg" alt="Icon" style="height: 90px; object-fit: contain;">
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="{{ route('arsip.index') }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card h-100" style="border-left: 5px solid #3b82f6;">
                <small class="text-muted fw-bold" style="font-size: 0.75rem;">TOTAL ARSIP</small>
                <h3 class="fw-bold mb-0 text-primary mt-1">{{ $totalArsip }}</h3>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('arsip.index', ['kategori' => 'hari_ini']) }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card h-100" style="border-left: 5px solid #10b981;">
                <small class="text-muted fw-bold" style="font-size: 0.75rem;">MASUK HARI INI</small>
                <h3 class="fw-bold mb-0 text-success mt-1">{{ $arsipHariIni }}</h3>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('arsip.index', ['bulan' => date('m'), 'tahun' => date('Y')]) }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card h-100" style="border-left: 5px solid #f59e0b;">
                <small class="text-muted fw-bold" style="font-size: 0.75rem;">MASUK BULAN INI</small>
                <h3 class="fw-bold mb-0 text-warning mt-1">{{ $arsipBulanIni }}</h3>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('arsip.index', ['tahun' => date('Y')]) }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card h-100" style="border-left: 5px solid #8b5cf6;">
                <small class="text-muted fw-bold" style="font-size: 0.75rem;">MASUK TAHUN INI</small>
                <h3 class="fw-bold mb-0 mt-1" style="color: #8b5cf6;">{{ $arsipTahunIni }}</h3>
            </div>
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('peminjaman.index') }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card text-center text-dark">
                <h5 class="fw-bold mb-0">
                    {{ $totalPinjam }} <small class="fs-6 fw-normal text-muted ms-1">Dipinjam</small>
                </h5>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('arsip.index', ['kategori' => 'selesai']) }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card text-center text-success">
                <h5 class="fw-bold mb-0">
                    {{ $arsipSelesai ?? 0 }} <small class="fs-6 fw-normal text-muted ms-1">Selesai</small>
                </h5>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('arsip.index', ['kategori' => 'gagal']) }}" class="card-link">
            <div class="card border-0 shadow-sm p-3 rounded-4 stat-card text-center bg-dark text-white">
                <h5 class="fw-bold mb-0">
                    {{ $arsipGagal ?? 0 }} <small class="fs-6 fw-normal opacity-75 ms-1">Gagal</small>
                </h5>
            </div>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4 mb-4">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        
        <h5 class="fw-bold mb-0 text-dark">
            <i class="bi bi-graph-up-arrow text-primary me-2"></i>{{ $titleGrafik }}
        </h5>
        
        <div class="d-flex flex-wrap align-items-center gap-2">
            
            <form action="{{ url('/') }}" method="GET" class="d-flex gap-2">
                <select name="bulan" class="form-select form-select-sm" required>
                    @php
                        $listBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    @endphp
                    @foreach($listBulan as $index => $nama)
                        <option value="{{ $index + 1 }}" {{ $bulan == ($index + 1) ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
                
                <select name="tahun" class="form-select form-select-sm" required>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                
                <button type="submit" class="btn btn-sm btn-primary px-3">Cari</button>
                <a href="{{ url('/') }}" class="btn btn-sm btn-outline-danger">Reset</a>
            </form>

            <div class="vr mx-2 d-none d-md-block"></div>

            <div class="d-flex gap-2">
                <a href="{{ route('dashboard.trenDetail')}}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-list-ul"></i> Detail
                </a>
                <a href="{{ route('arsip.cetak', request()->all()) }}" target="_blank" class="btn btn-sm btn-danger rounded-pill px-3">
                    <i class="bi bi-printer"></i> Cetak Laporan Grafik
                </a>
            </div>

        </div>
    </div>

    <div style="height: 300px; width: 100%;">
        <canvas id="arsipChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let chartStatus = Chart.getChart("arsipChart");
        if (chartStatus != undefined) {
            chartStatus.destroy();
        }

        const ctx = document.getElementById('arsipChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Jumlah Arsip',
                    data: @json($values), 
                    fill: true,
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endsection
@extends('layout.admin')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm me-3 rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali
            </a>
            <div>
                <h4 class="fw-bold mb-0 text-dark">Analisa Strategis Tren Mingguan</h4>
                <p class="text-muted small mb-0">Visualisasi data arsip periode 7 hari terakhir</p>
            </div>
        </div>
        <!-- TOMBOL DOWNLOAD GRAFIK -->
        <button onclick="downloadChart()" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm">
            <i class="bi bi-download me-1"></i> Simpan Gambar
        </button>
    </div>

    <!-- Statistik Ringkas dengan Icon -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small fw-bold opacity-75 mb-1">TOTAL SELURUH ARSIP</p>
                            <h2 class="fw-bold mb-0">{{ $totalArsip }}</h2>
                        </div>
                        <i class="bi bi-layers fs-1 opacity-25"></i>
                    </div>
                    <div class="mt-3 small border-top border-white border-opacity-25 pt-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Berkas tersinkronisasi
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small fw-bold opacity-75 mb-1">MASUK HARI INI</p>
                            <h2 class="fw-bold mb-0">{{ $arsipHariIni }}</h2>
                        </div>
                        <i class="bi bi-plus-square fs-1 opacity-25"></i>
                    </div>
                    <div class="mt-3 small border-top border-white border-opacity-25 pt-2">
                        <i class="bi bi-clock-history me-1"></i> Update: {{ date('H:i') }} WIB
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="small fw-bold opacity-75 mb-1">HARI TERSIBUK</p>
                            <h4 class="fw-bold mb-0">{{ $hariTersibuk }}</h4>
                        </div>
                        <i class="bi bi-graph-up-arrow fs-1 opacity-25"></i>
                    </div>
                    <div class="mt-3 small border-top border-white border-opacity-25 pt-2">
                        <i class="bi bi-fire me-1"></i> Loncakan {{ $maxCount }} Berkas
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Area Grafik Modern -->
    <div class="card border-0 shadow-sm p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>
                Visualisasi Komparasi Harian
            </h5>
            <div class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                Auto-Update Realtime
            </div>
        </div>
        
        <div style="height: 400px; position: relative;">
            <canvas id="chartDetail"></canvas>
        </div>

        <div class="alert alert-primary border-0 shadow-sm mt-4 rounded-4 p-3 d-flex align-items-center">
            <div class="bg-primary text-white p-2 rounded-circle me-3">
                <i class="bi bi-info-lg"></i>
            </div>
            <p class="mb-0 text-dark fw-medium">
                Berdasarkan data sistem, beban kerja tertinggi terjadi pada hari <strong>{{ $hariTersibuk }}</strong>. Disarankan penambahan petugas pada hari tersebut di masa mendatang.
            </p>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('chartDetail').getContext('2d');
        
        // Buat Gradasi Warna untuk Bar
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, '#3b82f6');
        gradient.addColorStop(1, '#93c5fd');

        // Highlighting hari tersibuk dengan warna berbeda
        const dataValues = {!! json_encode($grafikData) !!};
        const maxVal = Math.max(...dataValues);
        const backgroundColors = dataValues.map(v => v === maxVal && v > 0 ? '#f59e0b' : gradient);

        new Chart(ctx, {
            type: 'bar', 
            data: {
                labels: {!! json_encode($grafikLabels) !!},
                datasets: [{
                    label: 'Jumlah Berkas',
                    data: dataValues,
                    backgroundColor: backgroundColors,
                    borderRadius: 12,
                    barThickness: 55,
                    hoverBackgroundColor: '#2563eb',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 15,
                        titleFont: { size: 14 },
                        bodyFont: { size: 13 },
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1, color: '#64748b', font: { weight: 'bold' } },
                        grid: { borderDash: [8, 4], color: '#e2e8f0', drawBorder: false }
                    },
                    x: {
                        ticks: { color: '#64748b', font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    });

    // FUNGSI SIMPAN GAMBAR GRAFIK
    function downloadChart() {
        const canvas = document.getElementById('chartDetail');
        const link = document.createElement('a');
        link.download = 'Tren-Arsip-Kanim-Wonosobo.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
</script>
@endsection
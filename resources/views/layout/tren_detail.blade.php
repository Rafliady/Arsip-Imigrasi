@extends('layout.admin')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <h4 class="fw-bold mb-0">Detail Analisa Tren Mingguan</h4>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-primary text-white text-center">
            <small class="opacity-75 fw-bold">TOTAL SELURUH ARSIP</small>
            <h1 class="fw-bold mb-0">{{ $totalArsip }}</h1>
            <small>Berkas Tersimpan</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-success text-white text-center">
            <small class="opacity-75 fw-bold">MASUK HARI INI</small>
            <h1 class="fw-bold mb-0">{{ $arsipHariIni }}</h1>
            <small>Berkas Baru</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 rounded-4 bg-warning text-dark text-center">
            <small class="fw-bold text-dark opacity-75">HARI TERSIBUK (7 HARI TERAKHIR)</small>
            <h3 class="fw-bold mb-0">{{ $hariTersibuk }}</h3>
            <small class="fw-bold">({{ $maxCount }} Berkas Masuk)</small>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4 rounded-4">
    <h5 class="fw-bold mb-4 text-center">Visualisasi Grafik Tren Masuk</h5>
    <div style="height: 400px;">
        <canvas id="chartDetail"></canvas>
    </div>
    <div class="mt-4 p-3 bg-light rounded-3 text-center">
        <p class="mb-0 text-secondary">
            <i class="bi bi-info-circle me-2"></i>
            Berdasarkan data di atas, jumlah pemasukan berkas terbanyak terjadi pada hari <strong>{{ $hariTersibuk }}</strong>.
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartDetail').getContext('2d');
    new Chart(ctx, {
        type: 'bar', // Kita pakai Bar Chart biar terlihat jelas perbandingannya
        data: {
            labels: {!! json_encode($grafikLabels) !!},
            datasets: [{
                label: 'Jumlah Berkas',
                data: {!! json_encode($grafikData) !!},
                backgroundColor: '#3b82f6',
                borderRadius: 10,
                barThickness: 40,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>
@endsection
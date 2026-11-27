@extends('layouts.app')

@section('content')
<div class="container-fluid py-2">
    
    <!-- BANNER UTAMA DASHBOARD -->
    <div class="dashboard-banner mb-4 p-4 text-white rounded-4 shadow-sm d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Admin</h2>
            <p class="mb-0 text-white-50 small">Ringkasan data dan statistik penggajian karyawan</p>
        </div>
        <div>
            <span class="badge bg-white text-dark px-3 py-2 rounded-pill shadow-sm fw-semibold">📅 {{ date('F Y') }}</span>
        </div>
    </div>

    <!-- KARTU STATISTIK (DINAMIS DARI DATABASE) -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Total Karyawan Aktif -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 rounded-4 border-bottom border-primary border-4">
                <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Karyawan Aktif</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">{{ $totalPegawai ?? 0 }}</h3>
                <small class="text-success fw-semibold" style="font-size: 11px;">↑ Terdaftar di sistem</small>
            </div>
        </div>

        <!-- Card 2: Total Gaji Pokok / Penggajian -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 rounded-4 border-bottom border-success border-4">
                <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Total Penggajian</span>
                <h3 class="fw-bold text-dark mt-1 mb-0">Rp {{ number_format($totalGaji ?? 0, 0, ',', '.') }}</h3>
                <small class="text-muted" style="font-size: 11px;">Akumulasi total</small>
            </div>
        </div>

        <!-- Card 3: Informasi Tambahan -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 rounded-4 border-bottom border-warning border-4">
                <span class="text-muted text-uppercase fw-bold" style="font-size: 11px;">Status Sistem</span>
                <h3 class="fw-bold text-dark mt-1 mb-0" style="font-size: 22px; padding-top: 4px;">Normal / Aktif</h3>
                <small class="text-muted" style="font-size: 11px;">Sistem Penggajian</small>
            </div>
        </div>
    </div>

    <!-- BAGIAN GRAFIK -->
    <div class="row g-4">
        <!-- Grafik Garis -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                <h5 class="fw-bold text-dark mb-3 fs-6">Grafik Pengeluaran Gaji</h5>
                <div style="height: 280px;">
                    <canvas id="salaryChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik Lingkaran -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
                <h5 class="fw-bold text-dark mb-3 fs-6">Komposisi Gaji</h5>
                <div style="height: 280px;" class="d-flex justify-content-center align-items-center">
                    <canvas id="compositionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxLine = document.getElementById('salaryChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: ['Bulan Lalu', 'Bulan Ini'],
            datasets: [{
                label: 'Total Gaji (Rp)',
                data: [0, {{ $totalGaji ?? 0 }}], 
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true } // Memastikan grafik mulai dari angka 0 dengan rapi
            }
        }
    });

    const ctxDoughnut = document.getElementById('compositionChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['Gaji Pokok', 'Tunjangan', 'Lainnya'],
            datasets: [{
                data: [80, 15, 5],
                backgroundColor: ['#3b82f6', '#22c55e', '#eab308'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } } }
    });
</script>
@endsection
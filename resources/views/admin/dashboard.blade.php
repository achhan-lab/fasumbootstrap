<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Dashboard'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>

        {{-- Welcome --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h5 fw-bold text-dark mb-1">Selamat datang, {{ auth('admin')->user()->nama }} 👋</h1>
                <p class="small text-secondary mb-0">Pantau dan kelola laporan kerusakan fasum</p>
            </div>
            <a href="{{ route('admin.laporan.index', ['status'=>'menunggu']) }}" class="btn btn-primary-adm rounded-pill px-3 py-2 small d-none d-sm-inline-flex align-items-center gap-1">
                <i class="fas fa-bell"></i>{{ $menunggu }} Menunggu
            </a>
        </div>

        {{-- Stats Row --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-4 col-lg">
                <div class="stat-card p-4 fade-in" style="animation-delay:0.05s">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(230,98,57,0.1);">
                            <i class="fas fa-file-alt" style="color:var(--adm-primary);"></i>
                        </div>
                        <span class="badge rounded-pill px-2 py-1 small" style="background:rgba(230,98,57,0.1);color:var(--adm-primary);">Total</span>
                    </div>
                    <h2 class="fs-2 fw-bold mb-0" style="color:var(--adm-dark);">{{ $total }}</h2>
                    <p class="small text-secondary mt-1 mb-0">Semua laporan</p>
                </div>
            </div>
            <div class="col-sm-4 col-lg">
                <div class="stat-card p-4 fade-in" style="animation-delay:0.1s">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(240,177,0,0.1);">
                            <i class="fas fa-hourglass-end" style="color:var(--adm-yellow);"></i>
                        </div>
                        <span class="badge rounded-pill px-2 py-1 small bg-warning bg-opacity-10 text-warning">Perlu aksi</span>
                    </div>
                    <h2 class="fs-2 fw-bold mb-0" style="color:var(--adm-yellow);">{{ $menunggu }}</h2>
                    <p class="small text-secondary mt-1 mb-0">Menunggu ditinjau</p>
                </div>
            </div>
            <div class="col-sm-4 col-lg">
                <div class="stat-card p-4 fade-in" style="animation-delay:0.15s">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(0,184,219,0.1);">
                            <i class="fas fa-spinner" style="color:var(--adm-blue);"></i>
                        </div>
                        <span class="badge rounded-pill px-2 py-1 small bg-info bg-opacity-10 text-info">Aktif</span>
                    </div>
                    <h2 class="fs-2 fw-bold mb-0" style="color:var(--adm-blue);">{{ $diproses }}</h2>
                    <p class="small text-secondary mt-1 mb-0">Sedang ditangani</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg">
                <div class="stat-card p-4 fade-in" style="animation-delay:0.2s">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(0,201,81,0.1);">
                            <i class="fas fa-check-circle" style="color:var(--adm-green);"></i>
                        </div>
                        <span class="badge rounded-pill px-2 py-1 small bg-success bg-opacity-10 text-success">Selesai</span>
                    </div>
                    <h2 class="fs-2 fw-bold mb-0" style="color:var(--adm-green);">{{ $selesai }}</h2>
                    <p class="small text-secondary mt-1 mb-0">Telah ditangani</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg">
                <div class="stat-card p-4 fade-in" style="animation-delay:0.25s">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:rgba(251,44,54,0.1);">
                            <i class="fas fa-times-circle" style="color:var(--adm-red);"></i>
                        </div>
                        <span class="badge rounded-pill px-2 py-1 small bg-danger bg-opacity-10 text-danger">Ditolak</span>
                    </div>
                    <h2 class="fs-2 fw-bold mb-0" style="color:var(--adm-red);">{{ $ditolak }}</h2>
                    <p class="small text-secondary mt-1 mb-0">Tidak valid</p>
                </div>
            </div>
        </div>

        {{-- Chart + Quick Actions --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card-panel p-4 fade-in" style="animation-delay:0.3s">
                    <h2 class="fs-5 fw-bold mb-3" style="color:var(--adm-dark);">Distribusi Status Laporan</h2>
                    <div style="height:260px;"><canvas id="report-status-chart"></canvas></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-panel p-4 fade-in h-100" style="animation-delay:0.35s">
                    <h2 class="fs-5 fw-bold mb-3" style="color:var(--adm-dark);">Aksi Cepat</h2>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('admin.laporan.index', ['status'=>'menunggu']) }}" class="quick-action-item">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(240,177,0,0.1);"><i class="fas fa-hourglass-end" style="color:var(--adm-yellow);"></i></div>
                            <div><p class="small fw-semibold mb-0" style="color:var(--adm-dark);">Laporan Menunggu</p><p class="mb-0" style="font-size:0.7rem;color:#94A3B8;">Perlu ditinjau segera</p></div>
                        </a>
                        <a href="{{ route('admin.laporan.maps') }}" class="quick-action-item">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(230,98,57,0.1);"><i class="fas fa-map-marked-alt" style="color:var(--adm-primary);"></i></div>
                            <div><p class="small fw-semibold mb-0" style="color:var(--adm-dark);">Lihat Peta</p><p class="mb-0" style="font-size:0.7rem;color:#94A3B8;">Lokasi laporan di peta</p></div>
                        </a>
                        <a href="{{ route('admin.charts') }}" class="quick-action-item">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(0,184,219,0.1);"><i class="fas fa-chart-pie" style="color:var(--adm-blue);"></i></div>
                            <div><p class="small fw-semibold mb-0" style="color:var(--adm-dark);">Grafik Laporan</p><p class="mb-0" style="font-size:0.7rem;color:#94A3B8;">Analisis tren bulanan</p></div>
                        </a>
                        <a href="{{ route('admin.users.create') }}" class="quick-action-item">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(0,201,81,0.1);"><i class="fas fa-user-plus" style="color:var(--adm-green);"></i></div>
                            <div><p class="small fw-semibold mb-0" style="color:var(--adm-dark);">Tambah Pengguna</p><p class="mb-0" style="font-size:0.7rem;color:#94A3B8;">Buat akun baru</p></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Reports --}}
        <div class="card-panel p-4 fade-in" style="animation-delay:0.4s">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h2 class="fs-5 fw-bold mb-0" style="color:var(--adm-dark);">Laporan Terbaru</h2>
                <a href="{{ route('admin.laporan.index') }}" class="small fw-semibold text-decoration-none" style="color:var(--adm-primary);">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="d-flex flex-column gap-2">
                @forelse($recentLaporans as $laporan)
                    <a href="{{ route('admin.laporan.show', $laporan) }}" class="recent-report-row">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(230,98,57,0.1);">
                            <i class="fas fa-file-alt" style="color:var(--adm-primary);font-size:0.85rem;"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="small fw-bold mb-0" style="color:var(--adm-dark);">{{ $laporan->kategori->nama }}</p>
                            <p class="mb-0 text-truncate" style="font-size:0.75rem;color:#94A3B8;">{{ $laporan->deskripsi }}</p>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <span class="badge rounded-pill px-2 py-1 small fw-semibold
                                @if($laporan->status==='menunggu') bg-warning bg-opacity-10 text-warning border border-warning
                                @elseif($laporan->status==='diproses') bg-info bg-opacity-10 text-info border border-info
                                @elseif($laporan->status==='selesai') bg-success bg-opacity-10 text-success border border-success
                                @else bg-danger bg-opacity-10 text-danger border border-danger @endif">
                                {{ ucfirst($laporan->status) }}
                            </span>
                            <span class="small text-secondary text-nowrap d-none d-sm-inline">{{ $laporan->created_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-5 text-secondary">
                        <i class="fas fa-inbox fs-3 mb-2 d-block" style="color:#CBD5E1;"></i>
                        <p class="small mb-0">Belum ada laporan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        var ctx = document.getElementById('report-status-chart');
        if (ctx && window.Chart) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu','Diproses','Selesai','Ditolak'],
                    datasets: [{
                        data: [{{ $menunggu }},{{ $diproses }},{{ $selesai }},{{ $ditolak }}],
                        backgroundColor: ['#F0B100','#00B8DB','#00C951','#FB2C36'],
                        borderColor: '#fff', borderWidth: 4, hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '68%',
                    plugins: {
                        legend: { position:'bottom', labels:{ usePointStyle:true, pointStyle:'circle', padding:20, color:'#475569', font:{ family:'Poppins', size:12, weight:'600' } } },
                        tooltip: { callbacks: { label: function(c){ return ' '+c.label+': '+c.raw+' laporan'; } } }
                    }
                }
            });
        }
    </script>
</body>
</html>

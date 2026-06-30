<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pengaturan - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Pengaturan'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengaturan</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in flash-dismiss">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-3 p-3 rounded-3 border border-danger bg-danger bg-opacity-10 text-danger small fade-in flash-dismiss">
                <i class="fas fa-exclamation-circle me-1"></i>{{ session('error') }}
            </div>
        @endif

        {{-- Stats Overview --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card-panel p-3 fade-in">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(230,98,57,0.1);">
                            <i class="fas fa-file-alt" style="color:var(--adm-primary);font-size:0.8rem;"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-secondary" style="font-size:0.7rem;">Total Laporan</p>
                            <p class="fw-bold text-dark mb-0">{{ $stats['laporan'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-panel p-3 fade-in">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(0,201,81,0.1);">
                            <i class="fas fa-users" style="color:var(--adm-green);font-size:0.8rem;"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-secondary" style="font-size:0.7rem;">Pengguna</p>
                            <p class="fw-bold text-dark mb-0">{{ $stats['pengguna'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-panel p-3 fade-in">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(0,184,219,0.1);">
                            <i class="fas fa-comments" style="color:var(--adm-blue);font-size:0.8rem;"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-secondary" style="font-size:0.7rem;">Komentar</p>
                            <p class="fw-bold text-dark mb-0">{{ $stats['komentar'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-panel p-3 fade-in">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(240,177,0,0.1);">
                            <i class="fas fa-images" style="color:var(--adm-yellow);font-size:0.8rem;"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-secondary" style="font-size:0.7rem;">Foto</p>
                            <p class="fw-bold text-dark mb-0">{{ $stats['foto'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- System Info --}}
            <div class="col-md-6">
                <div class="card-panel p-4 fade-in h-100" style="animation-delay:0.05s;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:48px;height:48px;background:rgba(230,98,57,0.1);color:var(--adm-primary);">
                            <i class="fas fa-info-circle fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold mb-1" style="color:var(--adm-dark);">Informasi Sistem</h3>
                            <p class="small text-secondary mb-3">Detail dan versi sistem</p>
                            <div class="d-flex flex-column gap-1" style="font-size:0.8rem;">
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">Aplikasi</span> <span class="fw-semibold text-dark">SIFASUM</span></p>
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">Versi</span> <span class="fw-semibold text-dark">1.0.0</span></p>
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">PHP</span> <span class="fw-semibold text-dark">{{ PHP_VERSION }}</span></p>
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">Laravel</span> <span class="fw-semibold text-dark">{{ app()->version() }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Database --}}
            <div class="col-md-6">
                <div class="card-panel p-4 fade-in h-100" style="animation-delay:0.1s;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:48px;height:48px;background:rgba(0,184,219,0.1);color:var(--adm-blue);">
                            <i class="fas fa-database fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold mb-1" style="color:var(--adm-dark);">Database</h3>
                            <p class="small text-secondary mb-3">Status dan informasi database</p>
                            <div class="d-flex flex-column gap-1" style="font-size:0.8rem;">
                                <p class="mb-0 d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-block" style="width:7px;height:7px;background:{{ $dbInfo['status'] === 'Terhubung' ? 'var(--adm-green)' : 'var(--adm-red)' }};"></span>
                                    <span class="text-secondary">{{ $dbInfo['status'] }}</span>
                                </p>
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">Driver</span> <span class="fw-semibold text-dark">{{ ucfirst($dbInfo['driver']) }}</span></p>
                                <p class="mb-0 d-flex justify-content-between"><span class="text-secondary">Database</span> <span class="fw-semibold text-dark">{{ $dbInfo['database'] }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- User Management --}}
            <div class="col-md-6">
                <div class="card-panel p-4 fade-in h-100" style="animation-delay:0.15s;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:48px;height:48px;background:rgba(0,201,81,0.1);color:var(--adm-green);">
                            <i class="fas fa-users fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold mb-1" style="color:var(--adm-dark);">Manajemen Pengguna</h3>
                            <p class="small text-secondary mb-3">
                                <span class="fw-semibold text-dark">{{ $stats['admin'] }}</span> admin &bull;
                                <span class="fw-semibold text-dark">{{ $stats['pelapor'] }}</span> pelapor
                            </p>
                            <a href="{{ route('admin.users.index') }}" class="small fw-semibold d-inline-flex align-items-center gap-1 text-decoration-none" style="color:var(--adm-primary);">Kelola Pengguna <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Backup Data --}}
            <div class="col-md-6">
                <div class="card-panel p-4 fade-in h-100" style="animation-delay:0.2s;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:48px;height:48px;background:rgba(147,51,234,0.1);color:#9333ea;">
                            <i class="fas fa-download fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold mb-1" style="color:var(--adm-dark);">Backup Data</h3>
                            @if($lastBackup)
                                <p class="small text-secondary mb-2">Terakhir: <span class="fw-semibold text-dark">{{ $lastBackup['date'] }}</span> ({{ $lastBackup['size'] }})</p>
                            @else
                                <p class="small text-secondary mb-2">Belum ada backup</p>
                            @endif
                            <form method="POST" action="{{ route('admin.settings.backup') }}">
                                @csrf
                                <button type="submit" class="small fw-semibold d-inline-flex align-items-center gap-1 border-0 bg-transparent p-0" style="color:var(--adm-primary);cursor:pointer;">
                                    <i class="fas fa-download"></i> Download Backup SQL
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Admin Profile --}}
            <div class="col-12">
                <a href="{{ route('admin.profile') }}" class="card-panel p-4 fade-in d-block link-card" style="animation-delay:0.25s;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0" style="width:48px;height:48px;background:var(--adm-primary);">
                            <i class="fas fa-user-shield fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold mb-0" style="color:var(--adm-dark);">Profil Admin</h3>
                            <p class="small text-secondary mb-0">Ubah nama, username, atau password admin</p>
                        </div>
                        <i class="fas fa-chevron-right text-secondary"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>

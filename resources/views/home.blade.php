<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @include('partials.pelapor-variables')

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F1F5F9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        .toast-enter { animation: toastEnter .28s ease-out both; }
        .toast-exit { animation: toastExit .24s ease-in both; }
        .toast-shell { animation: toastShell .22s ease-out both; }

        @keyframes toastShell { from { opacity:0; transform:translateY(8px) scale(.98); } to { opacity:1; transform:translateY(0) scale(1); } }
        @keyframes toastEnter { from { opacity:0; transform:translateY(-10px) scale(.98); } to { opacity:1; transform:translateY(0) scale(1); } }
        @keyframes toastExit { from { opacity:1; transform:translateY(0) scale(1); } to { opacity:0; transform:translateY(-10px) scale(.98); } }

        .fade-in { animation: fadeIn 0.4s ease-out forwards; }
        @keyframes fadeIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }

        .stat-card { background:#fff; border:1px solid #E2E8F0; border-radius:16px; transition:all 0.3s ease; }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,0,0,0.06); }

        .action-card { border-radius:16px; transition:all 0.3s ease; overflow:hidden; }
        .action-card:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(0,0,0,0.1); }

        .report-row { transition:all 0.2s ease; cursor:pointer; border-left:3px solid transparent; }
        .report-row:hover { background:#F8FAFC; border-left-color:var(--primary); }
    </style>
</head>
<body>

    @include('partials.pelapor-navbar')

    <main class="flex-grow-1" style="padding-top:80px; padding-bottom:48px;">
        <div class="container">

            {{-- Success Toast --}}
            @if(session('success'))
                <div id="success-toast" class="position-fixed top-0 end-0 p-3" style="z-index:1055; width:auto; max-width:calc(100% - 1rem);" role="status" aria-live="polite" aria-atomic="true">
                    <div class="toast-shell card rounded-4 border-success border-opacity-25 p-4 shadow-lg" style="min-width:20rem; width:auto; background:#fff;">
                        <div class="d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success flex-shrink-0" style="width:48px;height:48px;">
                                <i class="fas fa-check-circle fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="fs-6 fw-bold text-dark mb-1">Berhasil!</p>
                                <p class="small text-secondary lh-base mb-1">{{ session('success') }}</p>
                                <p class="small text-success mb-0" style="opacity:0.8;">Popup akan hilang otomatis.</p>
                            </div>
                            <button type="button" id="success-toast-close" class="btn-close" aria-label="Tutup"></button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Welcome Header --}}
            <div class="mb-4 fade-in">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-2">
                    <div>
                        <h1 class="h4 fw-bold text-dark mb-1">
                            Selamat datang, {{ auth('pelapor')->user()->nama }}!
                            <span style="font-size:1.2rem;">👋</span>
                        </h1>
                        <p class="text-secondary small mb-0">Pantau dan kelola laporan kerusakan fasum Anda</p>
                    </div>
                </div>
            </div>

            {{-- Stats Cards (5 items) --}}
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg fade-in" style="animation-delay:0.05s">
                    <div class="stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(var(--primary-rgb),0.1);">
                                <i class="fas fa-file-alt" style="color:var(--primary);"></i>
                            </div>
                            <div>
                                <p class="small text-secondary mb-0">Total</p>
                                <p class="h4 fw-bold text-dark mb-0">{{ $stats['total'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg fade-in" style="animation-delay:0.1s">
                    <div class="stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(240,177,0,0.1);">
                                <i class="fas fa-hourglass-end" style="color:#F0B100;"></i>
                            </div>
                            <div>
                                <p class="small text-secondary mb-0">Menunggu</p>
                                <p class="h4 fw-bold mb-0" style="color:#F0B100;">{{ $stats['menunggu'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg fade-in" style="animation-delay:0.15s">
                    <div class="stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(0,184,219,0.1);">
                                <i class="fas fa-spinner" style="color:#00B8DB;"></i>
                            </div>
                            <div>
                                <p class="small text-secondary mb-0">Diproses</p>
                                <p class="h4 fw-bold mb-0" style="color:#00B8DB;">{{ $stats['diproses'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg fade-in" style="animation-delay:0.2s">
                    <div class="stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(0,201,81,0.1);">
                                <i class="fas fa-check-circle" style="color:#00C951;"></i>
                            </div>
                            <div>
                                <p class="small text-secondary mb-0">Selesai</p>
                                <p class="h4 fw-bold mb-0" style="color:#00C951;">{{ $stats['selesai'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg fade-in" style="animation-delay:0.25s">
                    <div class="stat-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(251,44,54,0.1);">
                                <i class="fas fa-times-circle" style="color:#FB2C36;"></i>
                            </div>
                            <div>
                                <p class="small text-secondary mb-0">Ditolak</p>
                                <p class="h4 fw-bold mb-0" style="color:#FB2C36;">{{ $stats['ditolak'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Cards --}}
            <div class="row g-3 mb-4 fade-in" style="animation-delay:0.3s">
                <div class="col-md-6">
                    <a href="{{ route('lapor.create') }}" class="action-card d-block text-white text-decoration-none p-4 shadow" style="background:linear-gradient(135deg, var(--primary), var(--primary-hover));">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3" style="width:56px;height:56px;background:rgba(255,255,255,0.15);">
                                <i class="fas fa-plus-circle fs-3"></i>
                            </div>
                            <div>
                                <p class="fs-5 fw-bold mb-0">Buat Laporan Baru</p>
                                <p class="small mb-0" style="opacity:0.8;">Laporkan kerusakan fasilitas umum</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('lapor.maps') }}" class="action-card d-block text-decoration-none p-4 shadow-sm border" style="background:#fff;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3" style="width:56px;height:56px;background:rgba(0,184,219,0.1);">
                                <i class="fas fa-map-marked-alt fs-3" style="color:#00B8DB;"></i>
                            </div>
                            <div>
                                <p class="fs-5 fw-bold text-dark mb-0">Lihat Peta Laporan</p>
                                <p class="small text-secondary mb-0">Temukan laporan di sekitar Anda</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Recent Reports --}}
            <div class="bg-white rounded-4 shadow-sm border overflow-hidden fade-in" style="animation-delay:0.35s">
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <h2 class="h6 fw-bold text-dark mb-0">Laporan Terbaru Anda</h2>
                    @if($stats['total'] > 5)
                        <a href="{{ route('lapor.maps') }}" class="small fw-semibold text-decoration-none" style="color:var(--primary);">Lihat Semua <i class="fas fa-arrow-right ms-1"></i></a>
                    @endif
                </div>

                @if($recentLaporans->isNotEmpty())
                    <div class="d-flex flex-column">
                        @foreach($recentLaporans as $laporan)
                            <a href="{{ route('lapor.show', $laporan) }}" class="report-row d-flex align-items-center gap-3 px-4 py-3 text-decoration-none border-bottom" style="border-bottom-color:#F1F5F9!important;">
                                {{-- Icon --}}
                                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:40px;height:40px;background:rgba(var(--primary-rgb),0.08);">
                                    <i class="fas fa-file-alt" style="color:var(--primary);font-size:0.85rem;"></i>
                                </div>

                                {{-- Content --}}
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="small fw-bold text-dark text-truncate">{{ $laporan->kategori->nama }}</span>
                                        <span class="badge rounded-pill px-2 py-0 small fw-semibold flex-shrink-0
                                            @if($laporan->status==='menunggu') bg-warning bg-opacity-10 text-warning border border-warning
                                            @elseif($laporan->status==='diproses') bg-info bg-opacity-10 text-info border border-info
                                            @elseif($laporan->status==='selesai') bg-success bg-opacity-10 text-success border border-success
                                            @else bg-danger bg-opacity-10 text-danger border border-danger @endif" style="font-size:0.6rem;">
                                            {{ ucfirst($laporan->status) }}
                                        </span>
                                    </div>
                                    <p class="small text-secondary text-truncate mb-0">{{ $laporan->deskripsi }}</p>
                                </div>

                                {{-- Meta --}}
                                <div class="d-none d-sm-flex flex-column align-items-end flex-shrink-0 gap-1">
                                    <span class="small text-secondary">{{ $laporan->created_at->diffForHumans() }}</span>
                                    @if($laporan->komentar->count() > 0)
                                        <span class="small text-secondary"><i class="fas fa-comment me-1"></i>{{ $laporan->komentar->count() }}</span>
                                    @endif
                                </div>

                                {{-- Arrow --}}
                                <i class="fas fa-chevron-right text-secondary flex-shrink-0" style="font-size:0.7rem;opacity:0.4;"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    {{-- Empty State for New Users --}}
                    <div class="px-4 py-5 text-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" style="width:64px;height:64px;background:rgba(var(--primary-rgb),0.1);">
                            <i class="fas fa-file-plus fs-4" style="color:var(--primary);"></i>
                        </div>
                        <h3 class="h6 fw-bold text-dark mb-1">Belum ada laporan</h3>
                        <p class="small text-secondary mb-3">Mulai laporkan kerusakan fasilitas umum di sekitar Anda</p>
                        <a href="{{ route('lapor.create') }}" class="btn rounded-pill px-4 py-2 small fw-semibold text-white" style="background:var(--primary);border:none;">
                            <i class="fas fa-plus me-1"></i>Buat Laporan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>


    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script>
        var successToast = document.getElementById('success-toast');
        var successToastClose = document.getElementById('success-toast-close');
        if (successToast) {
            var hideToast = function() {
                var shell = successToast.querySelector('.toast-shell');
                if(shell) shell.classList.add('toast-exit');
                successToast.classList.add('toast-exit');
                setTimeout(function() { successToast.remove(); }, 250);
            };
            var hideTimer = setTimeout(hideToast, 3500);
            if(successToastClose) {
                successToastClose.addEventListener('click', function() {
                    clearTimeout(hideTimer);
                    hideToast();
                });
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id" style="scroll-behavior:smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @include('partials.pelapor-variables')

        :root {
            --sifasum-primary: var(--primary);
            --sifasum-dark: #0F172A;
            --sifasum-green: #00C951;
            --sifasum-blue: #00B8DB;
            --sifasum-yellow: #F0B100;
            --sifasum-red: #FB2C36;
            --sifasum-surface: #F8FAFC;
            --sifasum-border: #E2E8F0;
        }
        body {
            background-color: var(--sifasum-surface);
            color: var(--sifasum-dark);
            overflow-x: hidden;
            font-family: 'Poppins', system-ui, sans-serif;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }

        .nav-blur {
            background: rgba(248, 250, 252, 0.88);
            backdrop-filter: blur(16px) saturate(180%);
            border-bottom: 1px solid rgba(203, 213, 225, 0.5);
        }

        .hero-grid {
            background-image:
                linear-gradient(rgba(203, 213, 225, 0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(203, 213, 225, 0.15) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        .dash-shadow {
            box-shadow:
                0 0 0 1px rgba(0,0,0,0.03),
                0 2px 4px rgba(0,0,0,0.03),
                0 12px 24px rgba(0,0,0,0.06),
                0 32px 64px rgba(0,0,0,0.06);
        }

        .card-shadow {
            box-shadow: 0 0 0 1px rgba(0,0,0,0.03), 0 1px 3px rgba(0,0,0,0.04), 0 8px 16px rgba(0,0,0,0.04);
        }

        .card-shadow-hover:hover {
            box-shadow: 0 0 0 1px rgba(0,0,0,0.03), 0 4px 8px rgba(0,0,0,0.04), 0 16px 32px rgba(0,0,0,0.06);
        }

        .mini-bar {
            animation: barGrow 1.2s ease-out forwards;
            transform-origin: bottom;
        }
        @keyframes barGrow {
            from { transform: scaleY(0); }
            to { transform: scaleY(1); }
        }

        .fade-up {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .pin-drop {
            animation: pinDrop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }
        @keyframes pinDrop {
            0% { transform: translate(-50%, -100%) scale(0.5); opacity: 0; }
            100% { transform: translate(-50%, -100%) scale(1); opacity: 1; }
        }

        .status-pulse {
            animation: statusPulse 2s ease-in-out infinite;
        }
        @keyframes statusPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .line-draw {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: drawLine 3s ease-out forwards;
        }
        @keyframes drawLine {
            to { stroke-dashoffset: 0; }
        }

        @keyframes subtleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .subtle-float {
            animation: subtleFloat 6s ease-in-out infinite;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1), padding 0.35s ease;
        }
        .faq-answer.open {
            max-height: 200px;
        }

        .faq-icon {
            transition: transform 0.3s ease;
        }
        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        @keyframes ping {
            75%, 100% { transform: scale(2); opacity: 0; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="fixed-top w-100 nav-blur transition-all" id="navbar" style="z-index:1050;">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center" style="height:72px;">
                <a href="#" onclick="window.scrollTo(0,0);return false;" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="{{ asset('brand/icon.jpeg') }}" alt="Sifasum" class="rounded object-fit-cover" style="width:36px;height:36px;">
                    <span class="fw-bold text-dark" style="font-size:1.15rem;letter-spacing:-0.02em;">SIFASUM</span>
                </a>

                <div class="d-none d-md-flex align-items-center gap-1">
                    <a href="#home" class="px-3 py-2 small fw-medium text-secondary text-decoration-none rounded:hover-bg-light">Beranda</a>
                    <a href="#categories" class="px-3 py-2 small fw-medium text-secondary text-decoration-none rounded:hover-bg-light">Kategori</a>
                    <a href="#features" class="px-3 py-2 small fw-medium text-secondary text-decoration-none rounded:hover-bg-light">Fitur</a>
                    <a href="#tracking" class="px-3 py-2 small fw-medium text-secondary text-decoration-none rounded:hover-bg-light">Peta Live</a>
                </div>

                @auth
                    <a href="{{ route('home') }}" class="d-none d-md-inline-flex align-items-center gap-2 px-4 py-2 bg-dark text-white small fw-semibold rounded text-decoration-none" style="background:var(--sifasum-dark)!important;">
                        <i class="fa-solid fa-chart-line" style="font-size:0.75rem;"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('pelapor.login.show') }}" class="d-none d-md-inline-flex align-items-center gap-2 px-4 py-2 text-dark small fw-semibold rounded text-decoration-none" style="background:var(--sifasum-primary);">
                        <i class="fa-solid fa-paper-plane" style="font-size:0.75rem;"></i> Laporkan Kerusakan
                    </a>
                @endauth

                <button class="d-md-none border-0 bg-transparent text-dark" onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars fs-5"></i>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="d-none d-md-none border-top bg-white" style="border-color:var(--sifasum-border)!important;">
            <div class="px-4 py-3">
                <a href="#home" class="d-block px-3 py-2 small fw-medium text-secondary text-decoration-none rounded" onclick="closeMobileMenu()">Beranda</a>
                <a href="#features" class="d-block px-3 py-2 small fw-medium text-secondary text-decoration-none rounded" onclick="closeMobileMenu()">Fitur</a>
                <a href="#categories" class="d-block px-3 py-2 small fw-medium text-secondary text-decoration-none rounded" onclick="closeMobileMenu()">Kategori</a>
                <a href="#tracking" class="d-block px-3 py-2 small fw-medium text-secondary text-decoration-none rounded" onclick="closeMobileMenu()">Peta Live</a>
                <div class="pt-2">
                    @auth
                        <a href="{{ route('home') }}" class="d-block w-100 text-center px-4 py-2 bg-dark text-white small fw-semibold rounded text-decoration-none" style="background:var(--sifasum-dark)!important;">Dashboard</a>
                    @else
                        <a href="{{ route('pelapor.login.show') }}" class="d-block w-100 text-center px-4 py-2 text-dark small fw-semibold rounded text-decoration-none" style="background:var(--sifasum-primary);">Laporkan Kerusakan</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ========== HERO ========== -->
    <section id="home" class="position-relative" style="padding-top:72px;overflow:hidden;">
        <div class="position-relative" style="background:var(--sifasum-dark);">
            <div class="position-absolute top-0 start-0 w-100 h-100 hero-grid"></div>
            <div class="position-absolute top-0 end-0" style="width:800px;height:800px;background:linear-gradient(to bottom left, rgba(var(--primary-rgb),0.04), transparent);pointer-events:none;"></div>
            <div class="position-absolute bottom-0 start-0" style="width:600px;height:600px;background:linear-gradient(to top right, rgba(0,184,219,0.1), transparent);pointer-events:none;"></div>

            <div class="container position-relative" style="z-index:10;">
                <div class="row py-5 align-items-center" style="padding-top:5rem;padding-bottom:5rem;">
                    <div class="col-lg-6 mb-5 mb-lg-0">

                        <h1 class="fw-extrabold text-white mb-4" style="font-size:2.75rem;line-height:1.1;letter-spacing:-0.04em;">
                            Laporkan Kerusakan Fasilitas Umum Secara
                            <span style="color:var(--sifasum-primary);">Cepat</span> dan
                            <span style="color:var(--sifasum-primary);">Transparan</span>
                        </h1>

                        <div class="d-flex flex-column flex-sm-row gap-2 pt-2">
                            @auth
                                <a href="{{ route('home') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 bg-dark text-white fw-semibold rounded text-decoration-none small" style="background:var(--sifasum-dark)!important;">
                                    Dashboard <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                                </a>
                            @else
                                <a href="{{ route('pelapor.login.show') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 text-dark fw-semibold rounded text-decoration-none small" style="background:var(--sifasum-primary);">
                                    Buat Laporan <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                                </a>
                            @endauth
                            <a href="#features" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 text-white fw-medium rounded text-decoration-none small" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                                <i class="fa-regular fa-circle-play" style="font-size:0.75rem;color:var(--sifasum-primary);"></i> Cara Kerja
                            </a>
                        </div>

                        <div class="row g-0 mt-4 rounded-3 overflow-hidden" style="border:1px solid rgba(255,255,255,0.06);">
                            <div class="col-4 text-center p-4" style="background:var(--sifasum-dark);border-right:1px solid rgba(255,255,255,0.06);">
                                <div class="fs-4 fw-bold text-white">24k<span style="color:var(--sifasum-primary);">+</span></div>
                                <div class="small text-secondary mt-1 fw-medium" style="font-size:0.7rem;">Laporan Masuk</div>
                            </div>
                            <div class="col-4 text-center p-4" style="background:var(--sifasum-dark);border-right:1px solid rgba(255,255,255,0.06);">
                                <div class="fs-4 fw-bold text-white">98<span style="color:var(--sifasum-primary);">%</span></div>
                                <div class="small text-secondary mt-1 fw-medium" style="font-size:0.7rem;">Respon Cepat</div>
                            </div>
                            <div class="col-4 text-center p-4" style="background:var(--sifasum-dark);">
                                <div class="fs-4 fw-bold text-white">5<span style="color:var(--sifasum-primary);">j</span></div>
                                <div class="small text-secondary mt-1 fw-medium" style="font-size:0.7rem;">Rata-rata Selesai</div>
                            </div>
                        </div>
                    </div>

                    <!-- Dashboard Mockup -->
                    <div class="col-lg-6 d-none d-lg-block position-relative">
                        <div class="subtle-float">
                            <div class="rounded-4 p-3 dash-shadow" style="background:rgba(255,255,255,0.03);backdrop-filter:blur(4px);border:1px solid rgba(255,255,255,0.08);">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle" style="width:10px;height:10px;background:rgba(251,44,54,0.7);"></div>
                                        <div class="rounded-circle" style="width:10px;height:10px;background:rgba(var(--primary-rgb),0.7);"></div>
                                        <div class="rounded-circle" style="width:10px;height:10px;background:rgba(0,201,81,0.7);"></div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 px-2 py-1 rounded" style="background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.06);">
                                        <i class="fa-solid fa-magnifying-glass text-secondary" style="font-size:10px;"></i>
                                        <span class="text-secondary fw-monospace" style="font-size:11px;">sifasum/dashboard</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-secondary fw-monospace" style="font-size:10px;">LIVE</span>
                                        <span class="rounded-circle status-pulse" style="width:8px;height:8px;background:var(--sifasum-green);"></span>
                                    </div>
                                </div>

                                <div class="row g-2">
                                    <div class="col-8">
                                        <div class="rounded-3 border position-relative overflow-hidden" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;height:260px;">
                                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: linear-gradient(rgba(203,213,225,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(203,213,225,0.2) 1px, transparent 1px); background-size: 24px 24px;"></div>
                                            <svg class="position-absolute top-0 start-0 w-100 h-100" viewBox="0 0 400 260" fill="none">
                                                <path d="M0 130 Q100 100 200 140 T400 120" stroke="#CBD5E1" stroke-width="2" stroke-dasharray="6 4" class="line-draw"/>
                                                <path d="M50 0 Q80 80 120 130 T200 260" stroke="#CBD5E1" stroke-width="1.5" stroke-dasharray="4 4" class="line-draw" style="animation-delay:0.5s"/>
                                                <path d="M300 0 Q280 80 260 130 T200 260" stroke="#CBD5E1" stroke-width="1.5" stroke-dasharray="4 4" class="line-draw" style="animation-delay:0.8s"/>
                                            </svg>
                                            <div class="position-absolute pin-drop" style="left:28%;top:42%;animation-delay:0.3s"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:18px;height:18px;background:var(--sifasum-red);"><div class="rounded-circle bg-white" style="width:5px;height:5px;"></div></div></div>
                                            <div class="position-absolute pin-drop" style="left:58%;top:30%;animation-delay:0.6s"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:18px;height:18px;background:var(--sifasum-primary);"><div class="rounded-circle bg-white" style="width:5px;height:5px;"></div></div></div>
                                            <div class="position-absolute pin-drop" style="left:75%;top:55%;animation-delay:0.9s"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:18px;height:18px;background:var(--sifasum-red);"><div class="rounded-circle bg-white" style="width:5px;height:5px;"></div></div></div>
                                            <div class="position-absolute pin-drop" style="left:42%;top:68%;animation-delay:1.2s"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:18px;height:18px;background:var(--sifasum-blue);"><div class="rounded-circle bg-white" style="width:5px;height:5px;"></div></div></div>
                                            <div class="position-absolute pin-drop" style="left:15%;top:70%;animation-delay:1.5s"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:18px;height:18px;background:var(--sifasum-green);"><div class="rounded-circle bg-white" style="width:5px;height:5px;"></div></div></div>
                                            <div class="position-absolute top-50 start-50 translate-middle" style="z-index:10;">
                                                <div class="rounded-circle border border-2 border-white shadow" style="width:10px;height:10px;background:var(--sifasum-dark);"></div>
                                            </div>
                                            <div class="position-absolute bottom-0 start-0 m-2 bg-white rounded-2 p-2 border shadow-sm" style="background:rgba(255,255,255,0.95)!important;">
                                                <div class="d-flex align-items-center gap-2" style="font-size:10px;">
                                                    <span class="d-flex align-items-center gap-1"><span class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-red);"></span><span class="fw-medium text-secondary">Kritis</span></span>
                                                    <span class="d-flex align-items-center gap-1"><span class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-primary);"></span><span class="fw-medium text-secondary">Proses</span></span>
                                                    <span class="d-flex align-items-center gap-1"><span class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-blue);"></span><span class="fw-medium text-secondary">Verifikasi</span></span>
                                                    <span class="d-flex align-items-center gap-1"><span class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-green);"></span><span class="fw-medium text-secondary">Selesai</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="d-flex flex-column gap-2">
                                            <div class="bg-white rounded-3 border p-2" style="border-color:var(--sifasum-border)!important;">
                                                <div class="fw-semibold text-secondary text-uppercase mb-2" style="font-size:10px;letter-spacing:0.05em;">Status Hari Ini</div>
                                                <div class="d-flex flex-column gap-2">
                                                    <div class="d-flex align-items-center justify-content-between"><div class="d-flex align-items-center gap-1"><div class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-red);"></div><span class="fw-medium text-secondary" style="font-size:11px;">Kritis</span></div><span class="fw-bold" style="font-size:11px;color:var(--sifasum-dark);">12</span></div>
                                                    <div class="d-flex align-items-center justify-content-between"><div class="d-flex align-items-center gap-1"><div class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-primary);"></div><span class="fw-medium text-secondary" style="font-size:11px;">Proses</span></div><span class="fw-bold" style="font-size:11px;color:var(--sifasum-dark);">38</span></div>
                                                    <div class="d-flex align-items-center justify-content-between"><div class="d-flex align-items-center gap-1"><div class="rounded-circle" style="width:6px;height:6px;background:var(--sifasum-green);"></div><span class="fw-medium text-secondary" style="font-size:11px;">Selesai</span></div><span class="fw-bold" style="font-size:11px;color:var(--sifasum-dark);">156</span></div>
                                                </div>
                                            </div>
                                            <div class="bg-white rounded-3 border p-2" style="border-color:var(--sifasum-border)!important;">
                                                <div class="fw-semibold text-secondary text-uppercase mb-1" style="font-size:10px;letter-spacing:0.05em;">Laporan 7 Hari</div>
                                                <div class="fw-bold" style="font-size:1.1rem;color:var(--sifasum-dark);">847</div>
                                                <div class="d-flex align-items-center gap-1 mb-2">
                                                    <i class="fa-solid fa-arrow-trend-up" style="font-size:10px;color:var(--sifasum-green);"></i>
                                                    <span class="fw-semibold" style="font-size:10px;color:var(--sifasum-green);">+12.3%</span>
                                                    <span class="text-secondary" style="font-size:10px;">vs minggu lalu</span>
                                                </div>
                                                <div class="d-flex align-items-end gap-1" style="height:50px;">
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:45%;background:#f1f5f9;animation-delay:0.1s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:65%;background:#f1f5f9;animation-delay:0.2s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:40%;background:#f1f5f9;animation-delay:0.3s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:80%;background:#f1f5f9;animation-delay:0.4s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:55%;background:#f1f5f9;animation-delay:0.5s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:90%;background:rgba(var(--primary-rgb),0.2);animation-delay:0.6s"></div>
                                                    <div class="flex-fill rounded-1 mini-bar" style="height:70%;background:var(--sifasum-primary);animation-delay:0.7s"></div>
                                                </div>
                                            </div>
                                            <div class="rounded-3 border p-2" style="background:rgba(var(--primary-rgb),0.08);border-color:rgba(var(--primary-rgb),0.2)!important;">
                                                <div class="d-flex align-items-start gap-2">
                                                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:22px;height:22px;background:rgba(var(--primary-rgb),0.2);">
                                                        <i class="fa-solid fa-triangle-exclamation" style="font-size:10px;color:var(--sifasum-primary);"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold" style="font-size:11px;color:var(--sifasum-dark);">Jalan Berlubang</div>
                                                        <div class="text-secondary" style="font-size:10px;">Jl. Merdeka No. 12</div>
                                                        <div class="fw-semibold" style="font-size:10px;color:var(--sifasum-primary);">2 menit lalu</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 bg-white rounded-3 border p-2 d-flex align-items-center justify-content-between" style="border-color:var(--sifasum-border)!important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="d-flex">
                                            <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center border border-2 border-white" style="width:26px;height:26px;font-size:10px;font-weight:700;margin-right:-6px;">A</div>
                                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center border border-2 border-white" style="width:26px;height:26px;font-size:10px;font-weight:700;background:#64748B;margin-right:-6px;">B</div>
                                            <div class="rounded-circle text-dark d-flex align-items-center justify-content-center border border-2 border-white" style="width:26px;height:26px;font-size:10px;font-weight:700;background:var(--sifasum-primary);margin-right:-6px;">C</div>
                                            <div class="rounded-circle text-secondary d-flex align-items-center justify-content-center border border-2 border-white" style="width:26px;height:26px;font-size:10px;font-weight:700;background:#fff;">+9</div>
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:11px;color:var(--sifasum-dark);">12 Petugas Aktif</div>
                                            <div class="text-secondary" style="font-size:10px;">Di 4 kecamatan</div>
                                        </div>
                                    </div>
                                    <span class="d-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size:10px;color:var(--sifasum-green);background:rgba(0,201,81,0.08);">
                                        <span class="rounded-circle" style="width:5px;height:5px;background:var(--sifasum-green);"></span> Semua Online
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="position-absolute bottom-0 start-0 end-0" style="height:80px;background:linear-gradient(to top, var(--sifasum-surface), transparent);pointer-events:none;"></div>
        </div>
    </section>

    <!-- ========== KATEGORI ========== -->
    <section id="categories" class="py-5 position-relative" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="text-center mb-5 fade-up">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                    <i class="fa-solid fa-layer-group" style="font-size:10px;color:var(--sifasum-primary);"></i>
                    <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">Kategori Laporan</span>
                </div>
                <h2 class="fw-bold" style="color:var(--sifasum-dark);">Jenis Kerusakan yang Bisa Dilaporkan</h2>
                <p class="text-secondary mt-3" style="max-width:500px;margin-left:auto;margin-right:auto;">Pilih kategori yang sesuai dengan masalah yang Anda temukan di fasilitas publik.</p>
            </div>

            <div class="row g-3 fade-up" style="transition-delay:0.1s">
                <div class="col-sm-6 col-lg-3">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100 cursor-pointer" style="border-color:var(--sifasum-border)!important;cursor:pointer;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-4" style="width:48px;height:48px;background:rgba(251,44,54,0.08);border:1px solid rgba(251,44,54,0.15);"><i class="fa-solid fa-road text-lg" style="color:var(--sifasum-red);"></i></div>
                        <h3 class="fs-6 fw-bold mb-2" style="color:var(--sifasum-dark);">Jalan Rusak</h3>
                        <p class="small text-secondary mb-3">Berlubang, retak, amblas, atau permukaan jalan yang tidak layak dilalui.</p>
                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between" style="border-color:var(--sifasum-border)!important;">
                            <span class="small fw-semibold text-secondary">8.4k laporan</span>
                            <i class="fa-solid fa-arrow-right small text-secondary"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100" style="border-color:var(--sifasum-border)!important;cursor:pointer;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-4" style="width:48px;height:48px;background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);"><i class="fa-solid fa-lightbulb text-lg" style="color:var(--sifasum-primary);"></i></div>
                        <h3 class="fs-6 fw-bold mb-2" style="color:var(--sifasum-dark);">Lampu Jalan Mati</h3>
                        <p class="small text-secondary mb-3">Lampu penerangan jalan yang tidak berfungsi atau kondisi rusak.</p>
                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between" style="border-color:var(--sifasum-border)!important;">
                            <span class="small fw-semibold text-secondary">6.2k laporan</span>
                            <i class="fa-solid fa-arrow-right small text-secondary"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100" style="border-color:var(--sifasum-border)!important;cursor:pointer;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-4" style="width:48px;height:48px;background:rgba(0,184,219,0.08);border:1px solid rgba(0,184,219,0.15);"><i class="fa-solid fa-water text-lg" style="color:var(--sifasum-blue);"></i></div>
                        <h3 class="fs-6 fw-bold mb-2" style="color:var(--sifasum-dark);">Drainase Tersumbat</h3>
                        <p class="small text-secondary mb-3">Selokan, gorong-gorong, atau saluran air yang tersumbat dan menyebabkan banjir.</p>
                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between" style="border-color:var(--sifasum-border)!important;">
                            <span class="small fw-semibold text-secondary">5.1k laporan</span>
                            <i class="fa-solid fa-arrow-right small text-secondary"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100" style="border-color:var(--sifasum-border)!important;cursor:pointer;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-4" style="width:48px;height:48px;background:rgba(0,201,81,0.08);border:1px solid rgba(0,201,81,0.15);"><i class="fa-solid fa-trash-can text-lg" style="color:var(--sifasum-green);"></i></div>
                        <h3 class="fs-6 fw-bold mb-2" style="color:var(--sifasum-dark);">Sampah Menumpuk</h3>
                        <p class="small text-secondary mb-3">Tumpukan sampah di area publik yang belum terangkut atau menimbulkan polusi.</p>
                        <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between" style="border-color:var(--sifasum-border)!important;">
                            <span class="small fw-semibold text-secondary">4.3k laporan</span>
                            <i class="fa-solid fa-arrow-right small text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FITUR / CARA KERJA ========== -->
    <section id="features" class="py-5 bg-white position-relative" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="row align-items-center" style="gap:3rem;">
                <div class="col-lg-5 fade-up">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                        <i class="fa-solid fa-gear" style="font-size:10px;color:var(--sifasum-primary);"></i>
                        <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">Cara Kerja</span>
                    </div>
                    <h2 class="fw-bold mb-4" style="color:var(--sifasum-dark);">Dari Laporan Hingga Perbaikan, Semua Terlacak</h2>
                    <p class="text-secondary mb-4">Sistem kami memastikan setiap laporan tidak hanya diterima, tapi diproses hingga tuntas dengan transparansi penuh.</p>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0 rounded-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;background:var(--sifasum-dark);font-size:0.875rem;">1</div>
                            <div><h4 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Lapor via Aplikasi</h4><p class="small text-secondary mb-0">Ambil foto, tentukan lokasi GPS, pilih kategori, dan kirim laporan dalam hitungan detik.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0 rounded-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;background:var(--sifasum-dark);font-size:0.875rem;">2</div>
                            <div><h4 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Verifikasi Otomatis</h4><p class="small text-secondary mb-0">Sistem menganalisis laporan dan meneruskannya ke petugas lapangan terdekat secara otomatis.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0 rounded-3 d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;background:var(--sifasum-dark);font-size:0.875rem;">3</div>
                            <div><h4 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Pantau Perbaikan</h4><p class="small text-secondary mb-0">Pelapor menerima notifikasi real-time saat laporan diproses hingga perbaikan selesai.</p></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 fade-up" style="transition-delay:0.15s">
                    <div class="d-flex flex-column gap-3">
                        <div class="rounded-4 border p-4 card-shadow" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);"><i class="fa-solid fa-bolt" style="color:var(--sifasum-primary);"></i></div>
                                <div><h3 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Respon Real-Time</h3><p class="small text-secondary mb-0">Rata-rata waktu respon petugas kurang dari 15 menit setelah laporan terverifikasi.</p></div>
                            </div>
                        </div>
                        <div class="rounded-4 border p-4 card-shadow" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);"><i class="fa-solid fa-map-pin" style="color:var(--sifasum-primary);"></i></div>
                                <div><h3 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">GPS Presisi Tinggi</h3><p class="small text-secondary mb-0">Lokasi kerusakan terdeteksi otomatis dengan akurasi hingga 3 meter radius.</p></div>
                            </div>
                        </div>
                        <div class="rounded-4 border p-4 card-shadow" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);"><i class="fa-solid fa-eye" style="color:var(--sifasum-primary);"></i></div>
                                <div><h3 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Transparansi Penuh</h3><p class="small text-secondary mb-0">Track setiap tahapan dari laporan masuk, dikonfirmasi, diperbaiki, hingga selesai.</p></div>
                            </div>
                        </div>
                        <div class="rounded-4 border p-4 card-shadow" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);"><i class="fa-solid fa-chart-pie" style="color:var(--sifasum-primary);"></i></div>
                                <div><h3 class="small fw-bold mb-1" style="color:var(--sifasum-dark);">Analitik Kota</h3><p class="small text-secondary mb-0">Data terstruktur untuk membantu pemerintah mengalokasikan anggaran perbaikan secara tepat.</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ========== PETA LIVE ========== -->
    <section id="tracking" class="py-5 position-relative overflow-hidden" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5 gap-4 fade-up">
                <div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                        <span class="rounded-circle status-pulse" style="width:6px;height:6px;background:var(--sifasum-green);"></span>
                        <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">Live Monitoring</span>
                    </div>
                    <h2 class="fw-bold" style="color:var(--sifasum-dark);">Peta Laporan Real-Time</h2>
                    <p class="text-secondary mt-2" style="max-width:400px;">Pantau seluruh laporan yang masuk dan sedang diproses oleh petugas di lapangan.</p>
                </div>
                <button onclick="simulateReport()" class="d-inline-flex align-items-center gap-2 px-4 py-2 text-white small fw-semibold rounded card-shadow border-0 flex-shrink-0" style="background:var(--sifasum-dark);">
                    <i class="fa-solid fa-satellite-dish" style="font-size:0.75rem;color:var(--sifasum-primary);"></i> Simulasi Laporan Masuk
                </button>
            </div>

            <div class="w-100 bg-white border rounded-4 position-relative overflow-hidden dash-shadow fade-up" style="border-color:var(--sifasum-border)!important;transition-delay:0.1s" id="radar-map">
                <div class="position-relative" style="height:480px;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: linear-gradient(rgba(203,213,225,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(203,213,225,0.18) 1px, transparent 1px); background-size: 32px 32px;"></div>
                    <svg class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events:none;" viewBox="0 0 1200 480" fill="none">
                        <path d="M0 240 Q200 200 400 250 T800 230 T1200 240" stroke="#E2E8F0" stroke-width="3" class="line-draw"/>
                        <path d="M0 120 Q300 100 600 140 T1200 120" stroke="#E2E8F0" stroke-width="2" class="line-draw" style="animation-delay:0.3s"/>
                        <path d="M0 360 Q300 380 600 350 T1200 360" stroke="#E2E8F0" stroke-width="2" class="line-draw" style="animation-delay:0.5s"/>
                        <text x="120" y="200" fill="#CBD5E1" font-size="11" font-family="Poppins" font-weight="600" letter-spacing="0.1em">KEC. A</text>
                        <text x="420" y="100" fill="#CBD5E1" font-size="11" font-family="Poppins" font-weight="600" letter-spacing="0.1em">KEC. B</text>
                        <text x="720" y="320" fill="#CBD5E1" font-size="11" font-family="Poppins" font-weight="600" letter-spacing="0.1em">KEC. C</text>
                        <text x="950" y="180" fill="#CBD5E1" font-size="11" font-family="Poppins" font-weight="600" letter-spacing="0.1em">KEC. D</text>
                    </svg>

                    <div class="position-absolute pin-drop" style="left:18%;top:42%;animation-delay:0.5s"><div class="cursor-pointer" style="cursor:pointer;"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:22px;height:22px;background:var(--sifasum-red);"><div class="rounded-circle bg-white" style="width:7px;height:7px;"></div></div></div></div>
                    <div class="position-absolute pin-drop" style="left:38%;top:28%;animation-delay:0.8s"><div class="cursor-pointer" style="cursor:pointer;"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:22px;height:22px;background:var(--sifasum-primary);"><div class="rounded-circle bg-white" style="width:7px;height:7px;"></div></div></div></div>
                    <div class="position-absolute pin-drop" style="left:62%;top:52%;animation-delay:1.1s"><div class="cursor-pointer" style="cursor:pointer;"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:22px;height:22px;background:var(--sifasum-blue);"><div class="rounded-circle bg-white" style="width:7px;height:7px;"></div></div></div></div>
                    <div class="position-absolute pin-drop" style="left:82%;top:38%;animation-delay:1.4s"><div class="cursor-pointer" style="cursor:pointer;"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:22px;height:22px;background:var(--sifasum-green);"><div class="rounded-circle bg-white" style="width:7px;height:7px;"></div></div></div></div>
                    <div class="position-absolute pin-drop" style="left:50%;top:72%;animation-delay:1.7s"><div class="cursor-pointer" style="cursor:pointer;"><div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:22px;height:22px;background:var(--sifasum-green);"><div class="rounded-circle bg-white" style="width:7px;height:7px;"></div></div></div></div>

                    <div id="pins-container" class="position-absolute top-0 start-0 w-100 h-100" style="z-index:20;"></div>

                    <div class="position-absolute top-0 start-0 m-3 bg-white rounded-2 border shadow-sm p-2 d-flex align-items-center gap-2" style="z-index:20;background:rgba(255,255,255,0.95)!important;border-color:var(--sifasum-border)!important;">
                        <span class="rounded-circle status-pulse" style="width:7px;height:7px;background:var(--sifasum-green);"></span>
                        <span class="fw-semibold fw-monospace" style="font-size:11px;color:var(--sifasum-dark);">LIVE</span>
                    </div>
                    <div class="position-absolute top-0 end-0 m-3 bg-white rounded-2 border shadow-sm p-2" style="z-index:20;background:rgba(255,255,255,0.95)!important;border-color:var(--sifasum-border)!important;">
                        <div class="d-flex align-items-center gap-3" style="font-size:10px;">
                            <span class="d-flex align-items-center gap-1"><span class="rounded-circle border border-white shadow-sm" style="width:8px;height:8px;background:var(--sifasum-red);"></span><span class="fw-medium text-secondary">Kritis</span></span>
                            <span class="d-flex align-items-center gap-1"><span class="rounded-circle border border-white shadow-sm" style="width:8px;height:8px;background:var(--sifasum-primary);"></span><span class="fw-medium text-secondary">Proses</span></span>
                            <span class="d-flex align-items-center gap-1"><span class="rounded-circle border border-white shadow-sm" style="width:8px;height:8px;background:var(--sifasum-blue);"></span><span class="fw-medium text-secondary">Verifikasi</span></span>
                            <span class="d-flex align-items-center gap-1"><span class="rounded-circle border border-white shadow-sm" style="width:8px;height:8px;background:var(--sifasum-green);"></span><span class="fw-medium text-secondary">Selesai</span></span>
                        </div>
                    </div>

                    <div class="position-absolute bottom-0 start-0 end-0 m-3" style="z-index:20;">
                        <div class="bg-white rounded-3 border shadow-sm p-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background:rgba(255,255,255,0.95)!important;border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-center gap-4">
                                <div class="d-flex align-items-center gap-2"><div class="rounded-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:rgba(251,44,54,0.08);"><span class="small fw-bold" style="color:var(--sifasum-red);">12</span></div><div><div class="text-secondary" style="font-size:10px;">Kritis</div><div class="small fw-bold" style="color:var(--sifasum-dark);">Perlu Tindakan</div></div></div>
                                <div class="vr" style="height:32px;"></div>
                                <div class="d-flex align-items-center gap-2"><div class="rounded-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:rgba(var(--primary-rgb),0.08);"><span class="small fw-bold" style="color:var(--sifasum-primary);">38</span></div><div><div class="text-secondary" style="font-size:10px;">Diproses</div><div class="small fw-bold" style="color:var(--sifasum-dark);">Sedang Diperbaiki</div></div></div>
                                <div class="vr" style="height:32px;"></div>
                                <div class="d-flex align-items-center gap-2"><div class="rounded-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:rgba(0,201,81,0.08);"><span class="small fw-bold" style="color:var(--sifasum-green);">156</span></div><div><div class="text-secondary" style="font-size:10px;">Selesai</div><div class="small fw-bold" style="color:var(--sifasum-dark);">Hari Ini</div></div></div>
                            </div>
                            <div class="text-secondary fw-monospace" style="font-size:11px;" id="map-time"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== DIPERCAYA PEMERINTAH ========== -->
    <section class="py-5 bg-white" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="text-center mb-5 fade-up">
                <h2 class="fw-bold" style="color:var(--sifasum-dark);">Dipercaya Pemerintah Daerah</h2>
                <p class="text-secondary mt-3">Telah bermitra dengan berbagai instansi pemerintah untuk meningkatkan kualitas layanan publik.</p>
            </div>
            <div class="row g-3 fade-up" style="transition-delay:0.1s">
                <div class="col-6 col-md-3">
                    <div class="rounded-4 border p-4 d-flex flex-column align-items-center justify-content-center card-shadow text-center h-100" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(15,23,42,0.05);"><i class="fa-solid fa-building-columns text-xl" style="color:rgba(15,23,42,0.4);"></i></div>
                        <div class="fs-4 fw-bold" style="color:var(--sifasum-dark);">14</div>
                        <div class="small text-secondary fw-medium mt-1">Pemerintah Daerah</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="rounded-4 border p-4 d-flex flex-column align-items-center justify-content-center card-shadow text-center h-100" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(15,23,42,0.05);"><i class="fa-solid fa-users text-xl" style="color:rgba(15,23,42,0.4);"></i></div>
                        <div class="fs-4 fw-bold" style="color:var(--sifasum-dark);">180k</div>
                        <div class="small text-secondary fw-medium mt-1">Warga Terdaftar</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="rounded-4 border p-4 d-flex flex-column align-items-center justify-content-center card-shadow text-center h-100" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(15,23,42,0.05);"><i class="fa-solid fa-hard-hat text-xl" style="color:rgba(15,23,42,0.4);"></i></div>
                        <div class="fs-4 fw-bold" style="color:var(--sifasum-dark);">340</div>
                        <div class="small text-secondary fw-medium mt-1">Petugas Lapangan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="rounded-4 border p-4 d-flex flex-column align-items-center justify-content-center card-shadow text-center h-100" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                        <div class="rounded-3 d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(var(--primary-rgb),0.1);"><i class="fa-solid fa-award text-xl" style="color:rgba(var(--primary-rgb),0.6);"></i></div>
                        <div class="fs-4 fw-bold" style="color:var(--sifasum-dark);">4.8<span style="color:var(--sifasum-primary);">/5</span></div>
                        <div class="small text-secondary fw-medium mt-1">Kepuasan Publik</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TESTIMONI WARGA ========== -->
    <section id="testimonials" class="py-5 position-relative" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="text-center mb-5 fade-up">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                    <i class="fa-solid fa-quote-left" style="font-size:10px;color:var(--sifasum-primary);"></i>
                    <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">Testimoni Warga</span>
                </div>
                <h2 class="fw-bold" style="color:var(--sifasum-dark);">Apa Kata Mereka</h2>
                <p class="text-secondary mt-3" style="max-width:500px;margin-left:auto;margin-right:auto;">Pengalaman nyata dari warga yang telah menggunakan Sifasum untuk melaporkan kerusakan di lingkungannya.</p>
            </div>

            <div class="row g-4 fade-up" style="transition-delay:0.1s">
                <div class="col-md-4">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100 d-flex flex-column" style="border-color:var(--sifasum-border)!important;">
                        <div class="d-flex gap-1 mb-3">
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                        </div>
                        <p class="small text-secondary flex-fill">"Dulu lapor jalan berlubang harus ke kelurahan, sekarang cukup foto dan kirim lewat Sifasum. Besoknya petugas sudah datang. Mantap!"</p>
                        <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2" style="border-color:var(--sifasum-border)!important;">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:40px;height:40px;background:var(--sifasum-dark);font-size:0.875rem;">R</div>
                            <div><div class="small fw-bold" style="color:var(--sifasum-dark);">Rizki Pratama</div><div class="text-secondary" style="font-size:0.75rem;">Warga Kec. Coblong, Bandung</div></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100 d-flex flex-column" style="border-color:var(--sifasum-border)!important;">
                        <div class="d-flex gap-1 mb-3">
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                        </div>
                        <p class="small text-secondary flex-fill">"Lampu jalan di depan rumah mati hampir 2 minggu. Setelah lapor di Sifasum, dalam 3 hari sudah diperbaiki. Bisa lihat statusnya langsung di aplikasi."</p>
                        <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2" style="border-color:var(--sifasum-border)!important;">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:40px;height:40px;background:var(--sifasum-primary);font-size:0.875rem;">S</div>
                            <div><div class="small fw-bold" style="color:var(--sifasum-dark);">Sari Dewi</div><div class="text-secondary" style="font-size:0.75rem;">Warga Kec. Menteng, Jakarta</div></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white rounded-4 border p-4 card-shadow card-shadow-hover h-100 d-flex flex-column" style="border-color:var(--sifasum-border)!important;">
                        <div class="d-flex gap-1 mb-3">
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-solid fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                            <i class="fa-regular fa-star" style="color:var(--sifasum-primary);font-size:0.75rem;"></i>
                        </div>
                        <p class="small text-secondary flex-fill">"Sebagai ketua RT, saya sering melaporkan drainase tersumbat lewat Sifasum. Jauh lebih efisien dibanding urus surat ke dinas. Responsif dan transparan."</p>
                        <div class="mt-4 pt-3 border-top d-flex align-items-center gap-2" style="border-color:var(--sifasum-border)!important;">
                            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width:40px;height:40px;background:#64748B;font-size:0.875rem;">B</div>
                            <div><div class="small fw-bold" style="color:var(--sifasum-dark);">Bambang Hermanto</div><div class="text-secondary" style="font-size:0.75rem;">Ketua RT 05, Surabaya</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== PROSES TRACKING DETAIL ========== -->
    <section class="py-5 bg-white" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="row" style="gap:3rem;">
                <div class="col-lg-5 fade-up">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                        <i class="fa-solid fa-timeline" style="font-size:10px;color:var(--sifasum-primary);"></i>
                        <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">Transparansi Proses</span>
                    </div>
                    <h2 class="fw-bold mb-4" style="color:var(--sifasum-dark);">Setiap Tahapan Bisa Anda Pantau</h2>
                    <p class="text-secondary mb-4">Tidak ada laporan yang menghilang tanpa jejak. Setiap laporan melewati 5 tahap yang tercatat dan bisa dilacak oleh pelapor.</p>

                    <div class="d-flex flex-column">
                        <div class="d-flex gap-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:var(--sifasum-green);font-size:0.8rem;"><i class="fa-solid fa-check"></i></div>
                                <div style="width:2px;height:40px;background:rgba(0,201,81,0.3);"></div>
                            </div>
                            <div class="pt-1 pb-4"><h4 class="small fw-bold" style="color:var(--sifasum-dark);">Laporan Dikirim</h4><p class="small text-secondary mb-0">Warga mengirim laporan dengan foto dan lokasi GPS.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:var(--sifasum-green);font-size:0.8rem;"><i class="fa-solid fa-check"></i></div>
                                <div style="width:2px;height:40px;background:rgba(0,201,81,0.3);"></div>
                            </div>
                            <div class="pt-1 pb-4"><h4 class="small fw-bold" style="color:var(--sifasum-dark);">Verifikasi Sistem</h4><p class="small text-secondary mb-0">AI memverifikasi keabsahan laporan secara otomatis.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:var(--sifasum-primary);font-size:0.8rem;">3</div>
                                <div style="width:2px;height:40px;background:var(--sifasum-border);"></div>
                            </div>
                            <div class="pt-1 pb-4"><h4 class="small fw-bold" style="color:var(--sifasum-dark);">Ditugaskan ke Petugas</h4><p class="small text-secondary mb-0">Laporan diteruskan ke petugas terdekat berdasarkan lokasi.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#e2e8f0;color:#94a3b8;font-size:0.8rem;">4</div>
                                <div style="width:2px;height:40px;background:var(--sifasum-border);"></div>
                            </div>
                            <div class="pt-1 pb-4"><h4 class="small fw-bold" style="color:#94a3b8;">Perbaikan Dilakukan</h4><p class="small mb-0" style="color:#94a3b8;">Petugas melaksanakan perbaikan di lokasi terkait.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#e2e8f0;color:#94a3b8;font-size:0.8rem;">5</div>
                            </div>
                            <div class="pt-1"><h4 class="small fw-bold" style="color:#94a3b8;">Diselesaikan</h4><p class="small mb-0" style="color:#94a3b8;">Laporan ditutup setelah verifikasi perbaikan oleh pelapor.</p></div>
                        </div>
                    </div>
                </div>

                <!-- Tracking Card Mockup -->
                <div class="col-lg-6 fade-up" style="transition-delay:0.15s">
                    <div class="rounded-4 border p-4 card-shadow" style="background:var(--sifasum-surface);border-color:var(--sifasum-border)!important;">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <div class="text-secondary fw-monospace mb-1" style="font-size:0.75rem;">LAP-2026-0847</div>
                                <div class="fw-bold" style="color:var(--sifasum-dark);">Jalan Berlubang</div>
                            </div>
                            <span class="px-3 py-1 rounded-pill small fw-semibold" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);color:var(--sifasum-primary);">Sedang Diproses</span>
                        </div>

                        <div class="bg-white rounded-3 border p-3 mb-4" style="border-color:var(--sifasum-border)!important;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:30px;height:30px;background:rgba(15,23,42,0.05);"><i class="fa-solid fa-location-dot" style="color:var(--sifasum-dark);font-size:0.75rem;"></i></div>
                                <div><div class="small fw-semibold" style="color:var(--sifasum-dark);">Jl. Merdeka No. 45</div><div class="text-secondary" style="font-size:0.7rem;">Kec. Coblong, Bandung</div></div>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:30px;height:30px;background:rgba(15,23,42,0.05);"><i class="fa-solid fa-user" style="color:var(--sifasum-dark);font-size:0.75rem;"></i></div>
                                <div><div class="small fw-semibold" style="color:var(--sifasum-dark);">Rizki Pratama</div><div class="text-secondary" style="font-size:0.7rem;">Pelapor</div></div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center" style="width:30px;height:30px;background:rgba(var(--primary-rgb),0.1);"><i class="fa-solid fa-hard-hat" style="color:var(--sifasum-primary);font-size:0.75rem;"></i></div>
                                <div><div class="small fw-semibold" style="color:var(--sifasum-dark);">Petugas Ahmad Fauzi</div><div class="text-secondary" style="font-size:0.7rem;">Dinas PU Kec. Coblong</div></div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold" style="color:var(--sifasum-dark);">Progress</span>
                                <span class="small fw-bold" style="color:var(--sifasum-primary);">60%</span>
                            </div>
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar" role="progressbar" style="width:60%;background:var(--sifasum-primary);" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <!-- Timeline -->
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex gap-2"><div class="d-flex flex-column align-items-center"><div class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:var(--sifasum-green);margin-top:4px;"></div><div class="flex-fill" style="width:2px;background:rgba(0,201,81,0.3);"></div></div><div class="pb-3"><div class="small fw-semibold" style="color:var(--sifasum-dark);">Laporan terkirim</div><div class="text-secondary" style="font-size:0.7rem;">Hari ini, 08:23</div></div></div>
                            <div class="d-flex gap-2"><div class="d-flex flex-column align-items-center"><div class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:var(--sifasum-green);margin-top:4px;"></div><div class="flex-fill" style="width:2px;background:rgba(0,201,81,0.3);"></div></div><div class="pb-3"><div class="small fw-semibold" style="color:var(--sifasum-dark);">Terverifikasi</div><div class="text-secondary" style="font-size:0.7rem;">Hari ini, 08:24</div></div></div>
                            <div class="d-flex gap-2"><div class="d-flex flex-column align-items-center"><div class="rounded-circle flex-shrink-0 status-pulse" style="width:8px;height:8px;background:var(--sifasum-primary);margin-top:4px;"></div><div class="flex-fill" style="width:2px;background:var(--sifasum-border);"></div></div><div class="pb-3"><div class="small fw-semibold" style="color:var(--sifasum-dark);">Petugas menuju lokasi</div><div class="text-secondary" style="font-size:0.7rem;">Hari ini, 08:38</div></div></div>
                            <div class="d-flex gap-2"><div class="d-flex flex-column align-items-center"><div class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#e2e8f0;margin-top:4px;"></div><div class="flex-fill" style="width:2px;background:var(--sifasum-border);"></div></div><div class="pb-3"><div class="small fw-semibold" style="color:#94a3b8;">Perbaikan selesai</div><div style="font-size:0.7rem;color:#cbd5e1;">Menunggu</div></div></div>
                            <div class="d-flex gap-2"><div class="d-flex flex-column align-items-center"><div class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#e2e8f0;margin-top:4px;"></div></div><div><div class="small fw-semibold" style="color:#94a3b8;">Laporan ditutup</div><div style="font-size:0.7rem;color:#cbd5e1;">Menunggu</div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FAQ ========== -->
    <section id="faq" class="py-5 position-relative" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container" style="max-width:720px;">
            <div class="text-center mb-5 fade-up">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4" style="background:rgba(var(--primary-rgb),0.08);border:1px solid rgba(var(--primary-rgb),0.15);">
                    <i class="fa-solid fa-circle-question" style="font-size:10px;color:var(--sifasum-primary);"></i>
                    <span class="small fw-semibold text-uppercase" style="font-size:0.7rem;color:var(--sifasum-primary);letter-spacing:0.05em;">FAQ</span>
                </div>
                <h2 class="fw-bold" style="color:var(--sifasum-dark);">Pertanyaan yang Sering Diajukan</h2>
            </div>

            <div class="d-flex flex-column gap-2 fade-up" style="transition-delay:0.1s">
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Apakah Sifasum gratis untuk warga?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Ya, sepenuhnya gratis. Warga cukup mendaftar akun dan bisa langsung mengirim laporan kerusakan fasilitas umum tanpa biaya apapun.</p>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Bagaimana cara melacak status laporan saya?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Setiap laporan memiliki nomor tiket unik. Anda bisa melacak status real-time melalui dashboard pribadi, mulai dari verifikasi hingga perbaikan selesai.</p>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Berapa lama waktu respon dari petugas?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Rata-rata waktu respon adalah 15 menit setelah laporan terverifikasi. Untuk kasus kritis respon bisa lebih cepat lagi karena prioritas otomatis.</p>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Apakah laporan saya bisa anonim?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Saat ini laporan memerlukan akun terdaftar untuk memastikan validitas. Namun identitas pelapor dilindungi dan tidak ditampilkan secara publik di peta.</p>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Instansi mana saja yang bisa bergabung?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Semua pemerintah daerah, dinas terkait (PU, Perhubungan, Lingkungan Hidup, BPBD), dan BUMN yang mengelola fasilitas publik bisa bermitra.</p>
                    </div>
                </div>
                <div class="faq-item bg-white rounded-3 border card-shadow overflow-hidden" style="border-color:var(--sifasum-border)!important;">
                    <button class="w-100 d-flex align-items-center justify-content-between p-3 border-0 bg-transparent text-start" onclick="toggleFaq(this)">
                        <span class="small fw-bold pe-3" style="color:var(--sifasum-dark);">Bagaimana jika laporan saya tidak ditindaklanjuti?</span>
                        <i class="fa-solid fa-plus text-secondary faq-icon flex-shrink-0" style="font-size:0.75rem;"></i>
                    </button>
                    <div class="faq-answer px-3">
                        <p class="small text-secondary pb-3 mb-0">Setiap laporan memiliki SLA yang dipantau secara otomatis. Jika melewati batas waktu, laporan akan otomatis naik ke level eskalasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="py-5 position-relative overflow-hidden" style="padding-top:6rem;padding-bottom:6rem;">
        <div class="container">
            <div class="rounded-5 position-relative overflow-hidden p-5 fade-up" style="background:var(--sifasum-dark);padding:4rem!important;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 40px 40px;"></div>
                <div class="position-absolute top-0 end-0 rounded-circle" style="width:350px;height:350px;background:rgba(230,98,57,0.06);filter:blur(60px);"></div>
                <div class="position-absolute bottom-0 start-0 rounded-circle" style="width:250px;height:250px;background:rgba(0,184,219,0.2);filter:blur(60px);"></div>

                <div class="position-relative text-center" style="z-index:10;max-width:600px;margin:0 auto;">
                    <h2 class="fw-bold text-white mb-4">Bergabung Membangun Kota Lebih Baik</h2>
                    <p class="text-secondary mb-4">Satu laporan Anda bisa membuat perubahan nyata. Jangan biarkan kerusakan fasilitas publik terabaikan.</p>

                    <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                        @auth
                            <a href="{{ route('home') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 bg-dark text-white fw-semibold rounded text-decoration-none small">
                                Dashboard <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                            </a>
                        @else
                            <a href="{{ route('pelapor.register.show') }}" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 text-dark fw-semibold rounded text-decoration-none small" style="background:var(--sifasum-primary);">
                                Daftar Sekarang <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
                            </a>
                        @endauth
                        <a href="#features" class="d-inline-flex align-items-center justify-content-center gap-2 px-4 py-3 text-white fw-medium rounded text-decoration-none small" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script>
        // Scroll fade-in
        var fadeEls = document.querySelectorAll('.fade-up');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        fadeEls.forEach(function(el) { observer.observe(el); });

        // Mobile Menu
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('d-none');
        }
        function closeMobileMenu() {
            document.getElementById('mobile-menu').classList.add('d-none');
        }
        document.querySelectorAll('#mobile-menu a').forEach(function(link) {
            link.addEventListener('click', closeMobileMenu);
        });

        // Map Clock
        function updateMapTime() {
            var now = new Date();
            var timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            var dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            var el = document.getElementById('map-time');
            if (el) el.textContent = dateStr + ' \u2022 ' + timeStr;
        }
        updateMapTime();
        setInterval(updateMapTime, 1000);

        // Simulate Report
        var reportTypes = [
            { label: 'Jalan Berlubang', color: '#FB2C36', icon: 'fa-road' },
            { label: 'Lampu Jalan Mati', color: 'var(--primary)', icon: 'fa-lightbulb' },
            { label: 'Drainase Tersumbat', color: '#00B8DB', icon: 'fa-water' },
            { label: 'Sampah Menumpuk', color: '#00C951', icon: 'fa-trash-can' },
        ];
        var streets = [
            'Jl. Sudirman', 'Jl. Thamrin', 'Jl. Gatot Subroto', 'Jl. Ahmad Yani',
            'Jl. Diponegoro', 'Jl. Pahlawan', 'Jl. Merdeka', 'Jl. Kartini',
            'Jl. Imam Bonjol', 'Jl. Hayam Wuruk', 'Jl. Gajah Mada', 'Jl. Veteran'
        ];

        function simulateReport() {
            var pinContainer = document.getElementById('pins-container');
            var report = reportTypes[Math.floor(Math.random() * reportTypes.length)];
            var street = streets[Math.floor(Math.random() * streets.length)];
            var randomX = Math.random() * 80 + 10;
            var randomY = Math.random() * 70 + 10;

            var pin = document.createElement('div');
            pin.style.cssText = 'position:absolute; left:' + randomX + '%; top:' + randomY + '%; transform:translate(-50%,-100%);';

            pin.innerHTML =
                '<div class="pin-drop" style="cursor:pointer;">' +
                    '<div class="rounded-circle border border-2 border-white shadow-sm d-flex align-items-center justify-content-center" style="width:26px;height:26px;background:' + report.color + ';">' +
                        '<i class="fa-solid ' + report.icon + ' text-white" style="font-size:10px;"></i>' +
                    '</div>' +
                    '<div class="position-absolute start-50 translate-middle-x bg-white px-2 py-1 rounded-2 border shadow-sm opacity-0" style="top:100%;margin-top:6px;white-space:nowrap;pointer-events:none;z-index:30;transition:opacity 0.2s;" onmouseover="this.style.opacity=1">' +
                        '<div class="fw-bold" style="font-size:11px;color:var(--sifasum-dark);">' + report.label + '</div>' +
                        '<div class="text-secondary" style="font-size:10px;">' + street + ' \u2014 Baru saja</div>' +
                    '</div>' +
                '</div>';

            pinContainer.appendChild(pin);

            setTimeout(function() {
                pin.style.transition = 'opacity 0.5s ease';
                pin.style.opacity = '0';
                setTimeout(function() { pin.remove(); }, 500);
            }, 8000);
        }

        // FAQ Toggle
        function toggleFaq(btn) {
            var item = btn.closest('.faq-item');
            var answer = item.querySelector('.faq-answer');
            var isActive = item.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(function(el) {
                el.classList.remove('active');
                el.querySelector('.faq-answer').classList.remove('open');
            });

            if (!isActive) {
                item.classList.add('active');
                answer.classList.add('open');
            }
        }

        // Navbar shadow on scroll
        window.addEventListener('scroll', function() {
            var navbar = document.getElementById('navbar');
            navbar.style.boxShadow = window.scrollY > 50 ? '0 1px 3px rgba(0,0,0,0.05)' : 'none';
        });

    </script>
</body>
</html>

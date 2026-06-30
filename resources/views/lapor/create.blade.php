<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />

    <style>
        @include('partials.pelapor-variables')

        :root {
            --navbar-h: 64px;          /* sesuaikan dengan tinggi navbar asli */
            --content-offset: calc(var(--navbar-h) + 24px);
        }

        html {
            scroll-padding-top: var(--content-offset);
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #F8FAFC;
            min-height: 100vh;
            padding-bottom: 6rem;       /* ruang untuk wizard footer */
            color: #0F172A;
        }

        /* Override padding-top pakai variabel, BUKAN tebakan */
        .main-content {
            padding-top: var(--content-offset);
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 3px; }

        /* === Tombol Aksi === */
        .btn-primary-action {
            background: var(--primary);
            color: #fff;
            border: none;
            transition: all .2s;
        }
        .btn-primary-action:hover:not(:disabled) {
            background: var(--primary-hover);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), .3);
            transform: translateY(-1px);
        }
        .btn-primary-action:active:not(:disabled) { transform: translateY(0); box-shadow: none; }
        .btn-primary-action:disabled { opacity: .55; cursor: not-allowed; }

        /* === Animasi === */
        .fade-in { animation: fadeIn .35s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* === Step Indicator (versi simpel) === */
        .steps {
            display: flex;
            align-items: flex-start;
            gap: 4px;
            margin-bottom: 1.25rem;
        }
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            flex: 1;
            min-width: 0;
        }
        .step-badge {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: .8rem;
            background: #E2E8F0;
            color: #94A3B8;
            transition: all .25s;
            flex-shrink: 0;
        }
        .step-badge.active {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .15);
        }
        .step-badge.done {
            background: #10B981;
            color: #fff;
        }
        .step-label {
            font-size: .7rem;
            font-weight: 600;
            color: #94A3B8;
            transition: color .25s;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        .step-label.active { color: #1E293B; }
        .step-label.done   { color: #10B981; }

        /* Garis penghubung pakai pseudo element biar nggak pake margin hack */
        .step-item:not(:last-child) .step-badge::after {
            content: '';
            position: absolute;
            /* ... pakai pendekatan lain di bawah */
        }
        /* Lebih simpel: pakai flex line terpisah */
        .steps-line-row {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .step-line {
            height: 2px;
            flex: 1;
            background: #E2E8F0;
            transition: background .25s;
            min-width: 12px;
        }
        .step-line.done { background: #10B981; }

        @media (max-width: 575.98px) {
            .step-label { display: none; }
        }

        /* === Form Card === */
        .card-form {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,.02);
        }
        .card-form-header {
            padding: 14px 20px;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .card-form-header i { color: var(--primary); }

        .wizard-step { display: none; }
        .wizard-step.active { display: block; animation: fadeIn .25s ease-out; }

        /* === Chip Kategori === */
        .chip-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .chip-btn {
            background: #fff;
            cursor: pointer;
            transition: all .2s;
            border: 1px solid #CBD5E1;
            padding: .5rem 1rem;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 600;
            color: #475569;
        }
        .chip-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(var(--primary-rgb), .03);
        }
        .chip-btn.selected {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            box-shadow: 0 2px 8px rgba(var(--primary-rgb), .25);
        }

        .info-box {
            background: #F1F5F9;
            border-left: 3px solid var(--primary);
            padding: 10px 14px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: .8rem;
            color: #475569;
            display: none;
        }
        .info-box.show { display: block; animation: fadeIn .2s; }

        /* === Error === */
        .field-error {
            color: #EF4444;
            font-size: .75rem;
            font-weight: 500;
            margin-top: .35rem;
            display: none;
        }
        .field-error.show { display: block; }
        .input-error {
            border-color: #EF4444 !important;
            box-shadow: 0 0 0 3px rgba(239,68,68,.1) !important;
        }

        /* === Dropzone === */
        .dropzone {
            border: 2px dashed #CBD5E1;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            background: #F8FAFC;
        }
        .dropzone:hover, .dropzone.dragover {
            border-color: var(--primary);
            background: rgba(var(--primary-rgb), .03);
        }
        .dropzone-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            margin: 0 auto 12px;
            background: rgba(var(--primary-rgb), .1);
            color: var(--primary);
            font-size: 1.2rem;
        }

        /* === Lokasi === */
        .address-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .address-box.has-location {
            border-color: rgba(var(--primary-rgb), .5);
            background: rgba(var(--primary-rgb), .03);
        }

        /* === Review === */
        .review-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .review-item:last-child { border-bottom: none; padding-bottom: 0; }
        .review-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: rgba(var(--primary-rgb), .08);
            color: var(--primary);
            flex-shrink: 0;
        }
        .review-edit-btn {
            margin-left: auto;
            background: transparent;
            border: 1px solid #E2E8F0;
            color: #64748B;
            font-size: .7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            cursor: pointer;
            transition: all .2s;
        }
        .review-edit-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* === Sticky Footer === */
        .wizard-footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(8px);
            border-top: 1px solid #E2E8F0;
            padding: 12px 16px;
            box-shadow: 0 -4px 20px rgba(0,0,0,.03);
            transition: transform .25s, opacity .25s;
        }
        /* Auto hide saat keyboard mobile muncul */
        .wizard-footer.keyboard-hidden {
            transform: translateY(100%);
            opacity: 0;
            pointer-events: none;
        }
        .wizard-footer-inner {
            max-width: 42rem;
            margin: 0 auto;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .wizard-footer button { min-height: 48px; }
        #btn-back { min-width: 5.5rem; }
        #btn-next, #btn-submit { min-width: 14rem; flex: 1; }

        .optional-badge {
            font-size: .65rem;
            font-weight: 600;
            color: #64748B;
            background: #F1F5F9;
            border-radius: 999px;
            padding: 2px 8px;
        }

        .draft-banner {
            background: rgba(var(--primary-rgb), .08);
            border: 1px solid rgba(var(--primary-rgb), .2);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: .8rem;
            color: #475569;
            display: none;
        }
        .draft-banner.show {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* Header offset fix - kalau navbar fixed, pakai ini */
        .page-anchor { scroll-margin-top: var(--content-offset); }
    </style>
</head>
<body>

    @include('partials.pelapor-navbar')

    <main class="main-content py-4">
        <div class="container" style="max-width: 42rem;">

            {{-- Header --}}
            <div class="mb-4 fade-in page-anchor" id="page-top">
                <a href="{{ route('home') }}" class="small text-decoration-none d-inline-flex align-items-center gap-1 mb-2 text-secondary">
                    <i class="fas fa-arrow-left" style="font-size:.7rem;"></i> Kembali ke Beranda
                </a>
                <h1 class="h4 fw-bold mb-1">Buat Laporan Fasum</h1>
                <p class="small text-secondary mb-0" id="step-subtitle">Langkah 1 dari 4 — Informasi laporan</p>
            </div>

            {{-- Draft Banner --}}
            <div id="draft-banner" class="draft-banner mb-3">
                <span>
                    <i class="fas fa-clock me-1" style="color:var(--primary);"></i>
                    Ada draft laporan tersimpan. Lanjutkan?
                </span>
                <div class="d-flex gap-2 flex-shrink-0">
                    <button type="button" id="draft-restore" class="btn btn-sm rounded-pill fw-semibold px-3 text-white" style="background:var(--primary);border:none;font-size:.75rem;">Pulihkan</button>
                    <button type="button" id="draft-discard" class="btn btn-sm rounded-pill fw-semibold px-3 btn-light border" style="font-size:.75rem;">Buang</button>
                </div>
            </div>

            {{-- Step Indicator (versi lebih simpel) --}}
            <div class="fade-in mb-4" id="step-indicator" role="navigation" aria-label="Langkah formulir">
                <div class="steps-line-row">
                    @foreach(['Info', 'Lokasi', 'Foto', 'Review'] as $i => $label)
                        @if($i > 0)
                            <div class="step-line" id="line-{{ $i }}"></div>
                        @endif
                        <div class="step-item">
                            <div class="step-badge {{ $i === 0 ? 'active' : '' }}" id="step-{{ $i + 1 }}-badge">{{ $i + 1 }}</div>
                            <span class="step-label {{ $i === 0 ? 'active' : '' }}" id="step-{{ $i + 1 }}-label">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($errors->any())
                <div id="server-error-source" class="d-none" data-message="{{ $errors->first() }}"></div>
            @endif

            <form method="POST" action="{{ route('lapor.store') }}" enctype="multipart/form-data" id="laporanForm" autocomplete="off" novalidate>
                @csrf

                {{-- Step 1: Info --}}
                <div class="wizard-step active" id="wizard-step-1" data-step="1">
                    <div class="card-form mb-3 fade-in">
                        <div class="card-form-header">
                            <i class="fas fa-file-alt"></i>
                            <h3 class="small fw-bold mb-0">Informasi Laporan</h3>
                        </div>
                        <div class="p-4">
                            <div class="mb-4">
                                <label class="form-label small fw-semibold mb-2">Kategori Kerusakan <span class="text-danger">*</span></label>
                                <input type="hidden" id="id_kategori" name="id_kategori" value="{{ old('id_kategori', '') }}">
                                
                                <div class="chip-group" id="kategori-chips">
                                    @foreach($kategoris as $kategori)
                                        <button type="button" class="chip-btn" data-id="{{ $kategori->id }}" data-nama="{{ $kategori->nama }}" data-deskripsi="{{ $kategori->deskripsi }}">
                                            {{ $kategori->nama }}
                                        </button>
                                    @endforeach
                                </div>
                                
                                <div class="info-box" id="kategori-info-box">
                                    <i class="fas fa-info-circle me-1"></i><span id="kategori-info-text"></span>
                                </div>
                                
                                <p class="field-error" id="error-kategori">
                                    <i class="fas fa-circle-exclamation me-1"></i>Silakan pilih satu kategori
                                </p>
                            </div>
                            
                            <div>
                                <label for="deskripsi" class="form-label small fw-semibold mb-2">Deskripsi <span class="text-danger">*</span></label>
                                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
                                    placeholder="Jelaskan kondisi kerusakan secara detail (ukuran, lokasi spesifik, bahaya yang ditimbulkan, dll)"
                                    class="form-control rounded-3" style="resize:none;">{{ old('deskripsi') }}</textarea>
                                <div class="d-flex justify-content-between align-items-start mt-1 gap-2">
                                    <p class="field-error mb-0" id="error-deskripsi">
                                        <i class="fas fa-circle-exclamation me-1"></i>Deskripsi minimal 10 karakter
                                    </p>
                                    <span class="small text-secondary flex-shrink-0" id="char-count">0/1000</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Lokasi --}}
                <div class="wizard-step" id="wizard-step-2" data-step="2">
                    <div class="card-form mb-3">
                        <div class="card-form-header">
                            <i class="fas fa-map-marker-alt"></i>
                            <h3 class="small fw-bold mb-0">Lokasi Kerusakan</h3>
                            <button type="button" id="geoloc-btn" class="btn btn-sm rounded-pill ms-auto fw-semibold px-3 py-1 text-white" style="background:var(--primary);border:none;font-size:.75rem;">
                                <i class="fas fa-location-arrow me-1"></i>Deteksi
                            </button>
                        </div>
                        <div class="p-4">
                            <p class="small text-secondary mb-3">Klik peta untuk menandai lokasi, atau gunakan tombol deteksi otomatis.</p>
                            <div class="position-relative mb-3">
                                <div id="map" class="rounded-3 border overflow-hidden" style="height:20rem;z-index:1;touch-action:none;"></div>
                                <div class="position-absolute start-0 top-0 m-2 rounded-pill px-3 py-1 shadow-sm border" id="map-hint"
                                    style="font-size:.7rem;font-weight:600;color:#495057;background:rgba(255,255,255,.92);pointer-events:none;">
                                    <i class="fas fa-hand-pointer me-1"></i>Klik peta untuk menandai
                                </div>
                            </div>
                            <div class="address-box mb-2" id="address-box">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-map-pin mt-1" style="color:var(--primary);font-size:.85rem;"></i>
                                    <div class="flex-grow-1 min-w-0">
                                        <p class="small fw-semibold mb-0" id="address-text">Belum ada lokasi dipilih</p>
                                        <p class="mb-0 text-secondary" style="font-size:.72rem;" id="coords-text">—</p>
                                    </div>
                                </div>
                            </div>
                            <p class="field-error" id="error-lokasi">
                                <i class="fas fa-circle-exclamation me-1"></i>Tandai lokasi kerusakan pada peta
                            </p>
                            <input type="hidden" id="lokasi_lat" name="lokasi_lat" value="{{ old('lokasi_lat', '') }}">
                            <input type="hidden" id="lokasi_lng" name="lokasi_lng" value="{{ old('lokasi_lng', '') }}">
                        </div>
                    </div>
                </div>

                {{-- Step 3: Foto --}}
                <div class="wizard-step" id="wizard-step-3" data-step="3">
                    <div class="card-form mb-3">
                        <div class="card-form-header">
                            <i class="fas fa-camera"></i>
                            <h3 class="small fw-bold mb-0">Foto Bukti</h3>
                            <span class="optional-badge ms-1">Opsional</span>
                            <span class="small text-secondary ms-auto" id="photo-count">0/5</span>
                        </div>
                        <div class="p-4">
                            <p class="small text-secondary mb-3">Foto membantu tim verifikasi laporan lebih cepat. (Maks 5 foto, 1MB/foto).</p>
                            
                            <div id="photo-dropzone" class="dropzone mb-3">
                                <input type="file" id="foto" name="foto[]" accept="image/jpeg,image/png" multiple class="d-none">
                                <div class="dropzone-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                                <p class="small fw-semibold mb-1">Klik atau drag & drop foto di sini</p>
                                <p class="mb-0 text-secondary" style="font-size:.72rem;">Format JPG atau PNG</p>
                            </div>
                            
                            <div id="photo-preview" class="row g-2 mt-2"></div>
                        </div>
                    </div>
                </div>

                {{-- Step 4: Review --}}
                <div class="wizard-step" id="wizard-step-4" data-step="4">
                    <div class="card-form mb-3">
                        <div class="card-form-header">
                            <i class="fas fa-clipboard-check"></i>
                            <h3 class="small fw-bold mb-0">Tinjau Laporan</h3>
                        </div>
                        <div class="p-4">
                            <p class="small text-secondary mb-3">Pastikan semua informasi sudah benar sebelum dikirim ke Dinas terkait.</p>
                            
                            <div id="review-content">
                                <div class="review-item">
                                    <div class="review-icon"><i class="fas fa-tag"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="small text-secondary mb-0">Kategori</p>
                                        <p class="small fw-bold mb-0" id="review-kategori">—</p>
                                    </div>
                                    <button type="button" class="review-edit-btn" data-goto="1">Edit</button>
                                </div>
                                <div class="review-item">
                                    <div class="review-icon"><i class="fas fa-align-left"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="small text-secondary mb-0">Deskripsi</p>
                                        <p class="small fw-semibold mb-0" id="review-deskripsi" style="white-space:pre-wrap;">—</p>
                                    </div>
                                    <button type="button" class="review-edit-btn" data-goto="1">Edit</button>
                                </div>
                                <div class="review-item">
                                    <div class="review-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="small text-secondary mb-0">Lokasi</p>
                                        <p class="small fw-bold mb-0" id="review-lokasi">—</p>
                                        <p class="small text-secondary mb-0" id="review-koordinat">—</p>
                                    </div>
                                    <button type="button" class="review-edit-btn" data-goto="2">Edit</button>
                                </div>
                                <div class="review-item">
                                    <div class="review-icon"><i class="fas fa-camera"></i></div>
                                    <div class="flex-grow-1">
                                        <p class="small text-secondary mb-1">Foto Bukti</p>
                                        <div id="review-photos" class="row g-2"></div>
                                        <p class="small text-secondary mb-0" id="review-no-photo">Tidak ada foto dilampirkan</p>
                                    </div>
                                    <button type="button" class="review-edit-btn" data-goto="3">Edit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    {{-- Sticky Footer --}}
    <div class="wizard-footer" id="wizard-footer">
        <div class="wizard-footer-inner">
            <button type="button" id="btn-back" class="btn btn-light rounded-3 py-2 px-3 fw-semibold text-secondary border d-none" style="border-color:#E2E8F0!important;">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </button>
            <button type="button" id="btn-next" class="btn btn-primary-action rounded-3 py-2 fw-bold">
                Lanjut<i class="fas fa-arrow-right ms-2"></i>
            </button>
            <button type="submit" form="laporanForm" id="btn-submit" class="btn btn-primary-action rounded-3 py-2 fw-bold d-none">
                <i class="fas fa-paper-plane me-2"></i>Kirim Laporan
            </button>
        </div>
    </div>

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // === Konstanta ===
        const DRAFT_KEY = 'sifasum_laporan_draft';
        const MIN_DESKRIPSI = 10;
        const TOTAL_STEPS = 4;
        const SUBTITLES = [
            'Langkah 1 dari 4 — Informasi laporan',
            'Langkah 2 dari 4 — Tentukan lokasi kerusakan',
            'Langkah 3 dari 4 — Foto bukti (opsional)',
            'Langkah 4 dari 4 — Tinjau sebelum kirim',
        ];

        // === State ===
        let currentStep = 1;
        let mapInited = false, map, marker;
        let selectedFiles = [];
        let currentAddress = '';
        let geocodeTimer = null;
        let suppressDraftSave = false;

        // === Element refs ===
        const $ = (id) => document.getElementById(id);
        const form = $('laporanForm');
        const kategoriInput = $('id_kategori');
        const deskripsi = $('deskripsi');
        const charCount = $('char-count');
        const latInput = $('lokasi_lat');
        const lngInput = $('lokasi_lng');
        const addressText = $('address-text');
        const coordsText = $('coords-text');
        const addressBox = $('address-box');
        const geolocBtn = $('geoloc-btn');
        const btnBack = $('btn-back');
        const btnNext = $('btn-next');
        const btnSubmit = $('btn-submit');
        const stepSubtitle = $('step-subtitle');
        const draftBanner = $('draft-banner');
        const serverErrorSource = $('server-error-source');
        const kategoriInfoBox = $('kategori-info-box');
        const kategoriInfoText = $('kategori-info-text');
        const wizardFooter = $('wizard-footer');

        // === Helpers ===
        function showPopup(message, title = 'Perhatian') {
            const overlay = document.createElement('div');
            overlay.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center px-3';
            overlay.style.cssText = 'z-index:2000;background-color:rgba(0,0,0,.35);backdrop-filter:blur(4px);';
            overlay.innerHTML = `
                <div class="bg-white rounded-4 p-4 shadow-lg mx-3" style="max-width:28rem;width:100%;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                             style="width:44px;height:44px;background:rgba(239,68,68,.1);color:#EF4444;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fs-6 fw-bold">${title}</h3>
                            <p class="mt-2 small text-secondary lh-base">${message}</p>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end">
                        <button type="button" class="btn rounded-3 px-4 py-2 small fw-semibold text-white"
                            style="background:var(--primary);border:none;">Tutup</button>
                    </div>
                </div>`;
            overlay.querySelector('button').addEventListener('click', () => overlay.remove());
            overlay.addEventListener('click', (e) => { if (e.target === overlay) overlay.remove(); });
            document.body.appendChild(overlay);
        }

        const showFieldError = (id, show) => $(id)?.classList.toggle('show', show);
        const getSelectedKategoriBtn = () =>
            kategoriInput.value ? document.querySelector(`.chip-btn[data-id="${kategoriInput.value}"]`) : null;

        // === Step Navigation ===
        function updateStepIndicator() {
            for (let i = 1; i <= TOTAL_STEPS; i++) {
                const badge = $(`step-${i}-badge`);
                const label = $(`step-${i}-label`);
                const line = $(`line-${i}`);

                if (i < currentStep) {
                    badge.className = 'step-badge done';
                    badge.innerHTML = '<i class="fas fa-check" style="font-size:.65rem;"></i>';
                    label.className = 'step-label done';
                    if (line) line.classList.add('done');
                } else if (i === currentStep) {
                    badge.className = 'step-badge active';
                    badge.textContent = i;
                    label.className = 'step-label active';
                    if (line) line.classList.remove('done');
                } else {
                    badge.className = 'step-badge';
                    badge.textContent = i;
                    label.className = 'step-label';
                    if (line) line.classList.remove('done');
                }
            }
        }

        function showStep(step) {
            currentStep = step;
            document.querySelectorAll('.wizard-step').forEach(el => el.classList.remove('active'));
            $(`wizard-step-${step}`).classList.add('active');
            stepSubtitle.textContent = SUBTITLES[step - 1];

            btnBack.classList.toggle('d-none', step === 1);
            btnNext.classList.toggle('d-none', step === TOTAL_STEPS);
            btnSubmit.classList.toggle('d-none', step !== TOTAL_STEPS);

            updateStepIndicator();

            // Scroll ke atas TANPA nutupin header — pakai anchor + scroll-margin
            document.getElementById('page-top').scrollIntoView({ behavior: 'smooth', block: 'start' });

            if (step === 2) {
                initMap();
                if (!latInput.value) setTimeout(() => detectLocation(false), 300);
            }
            if (step === 4) buildReview();
            saveDraft();
        }

        function validateStep(step) {
            let valid = true;

            if (step === 1) {
                const hasKategori = !!kategoriInput.value;
                const hasDeskripsi = deskripsi.value.trim().length >= MIN_DESKRIPSI;

                showFieldError('error-kategori', !hasKategori);
                showFieldError('error-deskripsi', !hasDeskripsi);
                deskripsi.classList.toggle('input-error', !hasDeskripsi);

                valid = hasKategori && hasDeskripsi;
            }

            if (step === 2) {
                const hasCoords = latInput.value && lngInput.value;
                showFieldError('error-lokasi', !hasCoords);
                valid = hasCoords;
            }

            if (!valid) {
                const firstError = document.querySelector('.field-error.show');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return valid;
        }

        btnNext.addEventListener('click', () => { if (validateStep(currentStep)) showStep(currentStep + 1); });
        btnBack.addEventListener('click', () => { if (currentStep > 1) showStep(currentStep - 1); });

        // Edit cepat dari review
        document.querySelectorAll('.review-edit-btn').forEach(btn => {
            btn.addEventListener('click', () => showStep(parseInt(btn.dataset.goto)));
        });

        // === Character Counter ===
        function updateCharCount() {
            const len = deskripsi.value.length;
            charCount.textContent = `${len}/1000`;
            charCount.style.color = len > 900 ? '#EF4444' : len > 700 ? '#F59E0B' : '#94A3B8';
        }
        deskripsi.addEventListener('input', () => { updateCharCount(); saveDraft(); });
        updateCharCount();

        // === Kategori Picker ===
        function selectKategori(btn) {
            document.querySelectorAll('.chip-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            kategoriInput.value = btn.dataset.id;
            kategoriInfoText.textContent = btn.dataset.deskripsi;
            kategoriInfoBox.classList.add('show');
            showFieldError('error-kategori', false);
            saveDraft();
        }
        document.querySelectorAll('.chip-btn').forEach(btn => btn.addEventListener('click', () => selectKategori(btn)));
        if (kategoriInput.value) {
            const selected = getSelectedKategoriBtn();
            if (selected) selectKategori(selected);
        }

        // === Lokasi / Map ===
        function setLocation(lat, lng) {
            latInput.value = lat.toFixed(8);
            lngInput.value = lng.toFixed(8);
            coordsText.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            addressBox.classList.add('has-location');
            showFieldError('error-lokasi', false);

            if (map) {
                if (marker) map.removeLayer(marker);
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                map.setView([lat, lng], map.getZoom() < 15 ? 16 : map.getZoom());
                marker.on('dragend', e => {
                    const p = e.target.getLatLng();
                    setLocation(p.lat, p.lng);
                });
            }
            reverseGeocode(lat, lng);
            saveDraft();
        }

        function reverseGeocode(lat, lng) {
            addressText.textContent = 'Mencari alamat...';
            clearTimeout(geocodeTimer);
            geocodeTimer = setTimeout(() => {
                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&accept-language=id`, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    currentAddress = data.display_name || 'Alamat tidak ditemukan';
                    addressText.textContent = currentAddress;
                    saveDraft();
                })
                .catch(() => {
                    currentAddress = 'Alamat tidak dapat dimuat';
                    addressText.textContent = currentAddress;
                });
            }, 400);
        }

        function initMap() {
            if (mapInited) {
                setTimeout(() => map.invalidateSize(), 100);
                return;
            }
            mapInited = true;
            const startLat = parseFloat(latInput.value) || -6.2088;
            const startLng = parseFloat(lngInput.value) || 106.8456;
            const hasExisting = !!(latInput.value && lngInput.value);

            map = L.map('map', { scrollWheelZoom: false, tap: true, dragging: true, tapTolerance: 20 })
                .setView([startLat, startLng], hasExisting ? 16 : 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap', maxZoom: 19
            }).addTo(map);

            if (hasExisting) {
                marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);
                coordsText.textContent = `${startLat.toFixed(6)}, ${startLng.toFixed(6)}`;
                reverseGeocode(startLat, startLng);
                addressBox.classList.add('has-location');
                marker.on('dragend', e => {
                    const p = e.target.getLatLng();
                    setLocation(p.lat, p.lng);
                });
            }

            setTimeout(() => map.invalidateSize(), 200);
            map.on('click', e => setLocation(e.latlng.lat, e.latlng.lng));
            map.on('dragstart', () => {
                const hint = $('map-hint');
                if (hint) hint.style.opacity = '0';
            });
        }

        function detectLocation(showErrors = true) {
            if (!navigator.geolocation) {
                if (showErrors) showPopup('Browser tidak mendukung geolocation.');
                return;
            }
            geolocBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>...';
            geolocBtn.disabled = true;
            navigator.geolocation.getCurrentPosition(
                pos => {
                    setLocation(pos.coords.latitude, pos.coords.longitude);
                    geolocBtn.innerHTML = '<i class="fas fa-check me-1"></i>Pusatkan';
                    geolocBtn.disabled = false;
                },
                err => {
                    if (showErrors) {
                        let msg = 'Gagal mendeteksi lokasi';
                        if (err.code === 1) msg = 'Akses lokasi ditolak. Izinkan di pengaturan browser, atau pilih manual di peta.';
                        else if (err.code === 2) msg = 'Lokasi tidak tersedia.';
                        else if (err.code === 3) msg = 'Timeout. Coba lagi.';
                        showPopup(msg);
                    }
                    geolocBtn.innerHTML = '<i class="fas fa-location-arrow me-1"></i>Deteksi';
                    geolocBtn.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
        geolocBtn.addEventListener('click', () => detectLocation(true));

        // === Photo Upload ===
        const dropzone = $('photo-dropzone');
        const fileInput = $('foto');
        const preview = $('photo-preview');
        const photoCount = $('photo-count');

        function renderPreviews() {
            preview.innerHTML = '';
            photoCount.textContent = `${selectedFiles.length}/5`;
            selectedFiles.forEach((file, i) => {
                const col = document.createElement('div');
                col.className = 'col-4 col-sm-3';
                const url = URL.createObjectURL(file);
                col.innerHTML = `
                    <div class="rounded-3 border overflow-hidden shadow-sm position-relative">
                        <div class="ratio ratio-1x1 bg-light">
                            <img src="${url}" alt="Preview ${i+1}" class="w-100 h-100 object-fit-cover">
                        </div>
                        <button type="button" class="btn btn-sm position-absolute top-0 end-0 m-1 rounded-circle d-flex align-items-center justify-content-center"
                            data-index="${i}" aria-label="Hapus foto"
                            style="width:24px;height:24px;background:rgba(0,0,0,.55);color:#fff;border:none;font-size:.6rem;padding:0;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>`;
                col.querySelector('button').addEventListener('click', () => removePhoto(i));
                preview.appendChild(col);
            });
            syncFileInput();
        }

        function syncFileInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
        }

        function removePhoto(index) {
            selectedFiles.splice(index, 1);
            renderPreviews();
        }

        function addFiles(fileList) {
            const incoming = Array.from(fileList || []);
            const combined = [...selectedFiles, ...incoming];

            if (combined.length > 5) {
                showPopup('Maksimal 5 foto. Hapus foto lama atau pilih lebih sedikit.');
                return;
            }
            for (const f of incoming) {
                if (f.size > 1024 * 1024) { showPopup(`File ${f.name} lebih dari 1 MB.`); return; }
                if (!['image/jpeg', 'image/png'].includes(f.type)) { showPopup(`File ${f.name} harus JPG atau PNG.`); return; }
            }
            selectedFiles = combined;
            renderPreviews();
        }

        dropzone.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', () => addFiles(fileInput.files));
        dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('dragover'); });
        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
        dropzone.addEventListener('drop', e => { e.preventDefault(); dropzone.classList.remove('dragover'); addFiles(e.dataTransfer.files); });

        // === Review ===
        function buildReview() {
            const kBtn = getSelectedKategoriBtn();
            $('review-kategori').textContent = kBtn ? kBtn.dataset.nama : '—';
            $('review-deskripsi').textContent = deskripsi.value.trim() || '—';
            $('review-lokasi').textContent = currentAddress || addressText.textContent || '—';
            $('review-koordinat').textContent = latInput.value
                ? `${parseFloat(latInput.value).toFixed(6)}, ${parseFloat(lngInput.value).toFixed(6)}` : '—';

            const reviewPhotos = $('review-photos');
            const noPhoto = $('review-no-photo');
            reviewPhotos.innerHTML = '';
            if (selectedFiles.length === 0) {
                noPhoto.style.display = 'block';
            } else {
                noPhoto.style.display = 'none';
                selectedFiles.forEach((file, i) => {
                    const col = document.createElement('div');
                    col.className = 'col-4';
                    const url = URL.createObjectURL(file);
                    col.innerHTML = `<div class="ratio ratio-1x1 rounded-3 overflow-hidden border">
                        <img src="${url}" alt="Foto ${i+1}" class="w-100 h-100 object-fit-cover"></div>`;
                    reviewPhotos.appendChild(col);
                });
            }
        }

        // === Draft localStorage ===
        function saveDraft() {
            if (suppressDraftSave) return;
            const draft = {
                id_kategori: kategoriInput.value,
                deskripsi: deskripsi.value,
                lokasi_lat: latInput.value,
                lokasi_lng: lngInput.value,
                currentAddress,
                step: currentStep,
                savedAt: Date.now(),
            };
            if (draft.id_kategori || draft.deskripsi || draft.lokasi_lat) {
                localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
            }
        }

        function loadDraft() {
            try {
                const raw = localStorage.getItem(DRAFT_KEY);
                if (!raw) return null;
                const draft = JSON.parse(raw);
                if (Date.now() - draft.savedAt > 7 * 24 * 60 * 60 * 1000) {
                    localStorage.removeItem(DRAFT_KEY);
                    return null;
                }
                return draft;
            } catch { return null; }
        }

        function applyDraft(draft) {
            suppressDraftSave = true;
            if (draft.id_kategori) {
                kategoriInput.value = draft.id_kategori;
                const btn = getSelectedKategoriBtn();
                if (btn) selectKategori(btn);
            }
            if (draft.deskripsi) { deskripsi.value = draft.deskripsi; updateCharCount(); }
            if (draft.lokasi_lat && draft.lokasi_lng) {
                latInput.value = draft.lokasi_lat;
                lngInput.value = draft.lokasi_lng;
                currentAddress = draft.currentAddress || '';
                if (currentAddress) addressText.textContent = currentAddress;
                coordsText.textContent = `${parseFloat(draft.lokasi_lat).toFixed(6)}, ${parseFloat(draft.lokasi_lng).toFixed(6)}`;
                addressBox.classList.add('has-location');
            }
            suppressDraftSave = false;
            if (draft.step && draft.step >= 1 && draft.step <= TOTAL_STEPS) showStep(draft.step);
        }

        function clearDraft() {
            localStorage.removeItem(DRAFT_KEY);
            draftBanner.classList.remove('show');
        }

        const existingDraft = loadDraft();
        const hasOldInput = kategoriInput.value || deskripsi.value.trim() || latInput.value;
        if (existingDraft && !hasOldInput) {
            draftBanner.classList.add('show');
            $('draft-restore').addEventListener('click', () => {
                applyDraft(existingDraft);
                draftBanner.classList.remove('show');
            });
            $('draft-discard').addEventListener('click', clearDraft);
        }

        // === Form Submit ===
        form.addEventListener('submit', e => {
            if (!validateStep(1) || !validateStep(2)) {
                e.preventDefault();
                if (!kategoriInput.value || deskripsi.value.trim().length < MIN_DESKRIPSI) showStep(1);
                else showStep(2);
                return;
            }
            clearDraft();
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengirim...';
        });

        if (serverErrorSource) {
            showPopup(serverErrorSource.dataset.message || 'Ada data yang belum sesuai.');
        }

        // Restore from validation error
        if (hasOldInput) {
            if (latInput.value && lngInput.value) {
                coordsText.textContent = `${parseFloat(latInput.value).toFixed(6)}, ${parseFloat(lngInput.value).toFixed(6)}`;
                addressText.textContent = 'Memuat alamat...';
                reverseGeocode(parseFloat(latInput.value), parseFloat(lngInput.value));
                addressBox.classList.add('has-location');
                showStep(4);
            } else {
                showStep(1);
            }
        }

        // === Mobile Keyboard: sembunyikan footer saat input fokus ===
        if (window.matchMedia('(max-width: 575.98px)').matches) {
            ['deskripsi'].forEach(id => {
                const el = $(id);
                if (!el) return;
                el.addEventListener('focus', () => wizardFooter.classList.add('keyboard-hidden'));
                el.addEventListener('blur',  () => wizardFooter.classList.remove('keyboard-hidden'));
            });
        }

        updateStepIndicator();
    });
    </script>
</body>
</html>
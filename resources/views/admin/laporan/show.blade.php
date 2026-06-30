<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Laporan - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Detail Laporan'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.laporan.index') }}">Daftar Laporan</a></li>
                <li class="breadcrumb-item active">#{{ $laporan->id }}</li>
            </ol>
        </nav>

        @if(session('success'))
            <div id="success-alert" class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in flash-dismiss">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif

        {{-- Back button --}}
        <a href="{{ route('admin.laporan.index') }}" class="small text-secondary text-decoration-none d-inline-flex align-items-center gap-1 mb-3" style="color:#94A3B8!important;">
            <i class="fas fa-arrow-left" style="font-size:0.7rem;"></i> Kembali ke Daftar Laporan
        </a>

        {{-- Hero Card --}}
        <div class="card-panel p-4 mb-4 fade-in" style="background:linear-gradient(135deg,#0F172A 0%,#1E293B 100%);border:none;">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 text-white">
                <div>
                    <p class="small fw-bold text-uppercase mb-1" style="color:var(--adm-primary);letter-spacing:0.05em;">Laporan #{{ $laporan->id }}</p>
                    <h1 class="fw-bold mt-1 fs-3">{{ $laporan->kategori->nama }}</h1>
                    <div class="d-flex gap-3 mt-2 flex-wrap" style="opacity:0.8;">
                        <span class="small"><i class="fas fa-user me-1"></i>{{ $laporan->pengguna->nama }}</span>
                        <span class="small"><i class="fas fa-calendar me-1"></i>{{ $laporan->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @if($laporan->lokasi_lat && $laporan->lokasi_lng)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $laporan->lokasi_lat }},{{ $laporan->lokasi_lng }}" target="_blank" class="rounded-pill px-3 py-2 small fw-semibold text-decoration-none" style="background:var(--adm-yellow);color:var(--adm-dark);">
                            <i class="fas fa-location-dot me-1"></i>Maps
                        </a>
                    @endif
                    @php
                        $sb = match($laporan->status) {
                            'menunggu' => ['bg'=>'bg-warning bg-opacity-10','text'=>'text-warning','border'=>'border-warning','icon'=>'fa-hourglass-end'],
                            'diproses' => ['bg'=>'bg-info bg-opacity-10','text'=>'text-info','border'=>'border-info','icon'=>'fa-spinner'],
                            'selesai' => ['bg'=>'bg-success bg-opacity-10','text'=>'text-success','border'=>'border-success','icon'=>'fa-check-circle'],
                            'ditolak' => ['bg'=>'bg-danger bg-opacity-10','text'=>'text-danger','border'=>'border-danger','icon'=>'fa-times-circle'],
                            default => ['bg'=>'bg-light','text'=>'text-dark','border'=>'border','icon'=>'fa-question-circle']
                        };
                    @endphp
                    <span class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill {{ $sb['bg'] }} {{ $sb['text'] }} border {{ $sb['border'] }} small fw-bold">
                        <i class="fas {{ $sb['icon'] }}"></i>{{ ucfirst($laporan->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Main Grid --}}
        <div class="row g-4">
            <div class="col-lg-8 d-flex flex-column gap-4">
                {{-- Detail --}}
                <div class="card-panel p-4 fade-in" style="animation-delay:0.1s">
                    <h2 class="fs-5 fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--adm-dark);">
                        <i class="fas fa-file-alt" style="color:var(--adm-primary);"></i>Detail Laporan
                    </h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="small fw-bold text-uppercase text-secondary mb-1">Kontak Pelapor</p>
                            <p class="fs-5 fw-semibold mb-0" style="color:var(--adm-dark);">{{ $laporan->pengguna->kontak ?? '-' }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="small fw-bold text-uppercase text-secondary mb-1">Latitude</p>
                            <p class="fs-6 fw-semibold mb-0 fw-monospace" style="color:var(--adm-dark);">{{ $laporan->lokasi_lat ?? '-' }}</p>
                        </div>
                        <div class="col-md-3">
                            <p class="small fw-bold text-uppercase text-secondary mb-1">Longitude</p>
                            <p class="fs-6 fw-semibold mb-0 fw-monospace" style="color:var(--adm-dark);">{{ $laporan->lokasi_lng ?? '-' }}</p>
                        </div>
                    </div>
                    <hr class="my-4">
                    <p class="small fw-bold text-uppercase text-secondary mb-2">Deskripsi</p>
                    <p class="text-secondary" style="line-height:1.7;">{{ $laporan->deskripsi }}</p>
                </div>

                {{-- Photos --}}
                <div class="card-panel p-4 fade-in" style="animation-delay:0.2s">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="fs-5 fw-bold d-flex align-items-center gap-2 mb-0" style="color:var(--adm-dark);">
                            <i class="fas fa-images" style="color:var(--adm-primary);"></i>Dokumentasi Foto
                        </h2>
                        <span class="badge rounded-pill px-3 py-2 text-white fw-bold btn-primary-adm">{{ $laporan->fotos->count() }} foto</span>
                    </div>
                    @if($laporan->fotos->isNotEmpty())
                        <div class="row g-3">
                            @foreach($laporan->fotos as $foto)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <a href="{{ Storage::url($foto->path) }}" target="_blank" class="d-block overflow-hidden rounded-3 border" style="aspect-ratio:1;transition:all 0.3s;" onmouseover="this.querySelector('img').style.transform='scale(1.1)'" onmouseout="this.querySelector('img').style.transform='scale(1)'">
                                        <img src="{{ Storage::url($foto->path) }}" alt="Foto" class="w-100 h-100 object-fit-cover" style="transition:transform 0.3s;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 bg-light rounded-3 border">
                            <i class="fas fa-image fs-2 mb-2 d-block" style="color:#CBD5E1;"></i>
                            <p class="text-secondary fw-medium mb-0">Belum ada foto</p>
                        </div>
                    @endif
                </div>

                {{-- Comments --}}
                <div class="card-panel p-4 fade-in" style="animation-delay:0.25s">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="fs-5 fw-bold d-flex align-items-center gap-2 mb-0" style="color:var(--adm-dark);">
                            <i class="fas fa-comments" style="color:var(--adm-primary);"></i>Komentar
                        </h2>
                        <span class="badge rounded-pill px-3 py-2 btn-primary-adm">{{ $laporan->komentar->count() }}</span>
                    </div>

                    <div class="d-flex flex-column gap-3 mb-3" id="comment-scroll" style="max-height:400px;overflow-y:auto;">
                        @if($laporan->komentar->isNotEmpty())
                            @foreach($laporan->komentar as $komen)
                                @php
                                    $isAdminComment = $komen->pengguna && $komen->pengguna->role === 'admin';
                                    $isCurrentAdmin = auth('admin')->id() === $komen->id_pengguna;
                                @endphp
                                <div class="d-flex gap-2 align-items-start {{ $isCurrentAdmin ? 'flex-row-reverse' : '' }}">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm fw-bold overflow-hidden flex-shrink-0 {{ $isAdminComment ? 'text-white border-0' : 'bg-white border text-secondary' }}" style="width:32px;height:32px;font-size:0.75rem;{{ $isAdminComment ? 'background:var(--adm-primary);' : '' }}">
                                        {{ strtoupper(substr($komen->pengguna?->nama ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="d-flex flex-column gap-1 {{ $isCurrentAdmin ? 'align-items-end' : 'align-items-start' }}" style="max-width:85%;">
                                        <div class="d-flex align-items-center gap-1" style="margin-left:0.25rem;">
                                            <span class="text-uppercase fw-bold text-secondary" style="font-size:0.6rem;letter-spacing:0.05em;">{{ $komen->pengguna?->nama ?? 'Anonim' }}</span>
                                            @if($isAdminComment)
                                                <span class="badge rounded-pill px-2 py-0 text-white" style="font-size:0.5rem;background:var(--adm-primary);">ADMIN</span>
                                            @endif
                                        </div>
                                        <div class="px-3 py-2 shadow-sm small lh-base rounded-3 {{ $isAdminComment ? 'text-white' : 'bg-white text-secondary border' }}" style="word-break:break-word;{{ $isAdminComment ? 'background:linear-gradient(135deg,var(--adm-primary),var(--adm-primary-hover));' : '' }}">
                                            {{ $komen->komentar }}
                                        </div>
                                        <span class="text-secondary" style="font-size:0.6rem;padding:0 0.25rem;">{{ $komen->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4 text-secondary" style="opacity:0.6;">
                                <i class="far fa-comments fs-3 mb-2 d-block" style="color:#CBD5E1;"></i>
                                <p class="small mb-0">Belum ada komentar.</p>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.laporan.komentar.store', $laporan) }}" class="position-relative">
                        @csrf
                        <textarea name="komentar" required rows="1" class="form-control form-control-sm rounded-3 bg-light border pe-5 py-2" style="font-size:0.875rem;resize:none;height:44px;overflow:hidden;" placeholder="Tulis komentar sebagai admin..."></textarea>
                        <button type="submit" class="btn btn-sm rounded-3 d-flex align-items-center justify-content-center position-absolute shadow-sm text-white" style="right:8px;bottom:8px;width:32px;height:32px;background-color:var(--adm-primary);border:none;">
                            <i class="fas fa-paper-plane" style="font-size:0.75rem;"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right: Status Update --}}
            <div class="col-lg-4">
                <div class="card-panel p-4 sticky-top fade-in" style="top:5rem;animation-delay:0.3s">
                    <h2 class="fs-5 fw-bold mb-3 d-flex align-items-center gap-2" style="color:var(--adm-dark);">
                        <i class="fas fa-toggle-on" style="color:var(--adm-primary);"></i>Ubah Status
                    </h2>
                    <form method="POST" action="{{ route('admin.laporan.update', $laporan) }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="small fw-bold text-uppercase text-secondary mb-2 d-block">Status</label>
                            <div class="d-flex flex-column gap-2" id="status-radios">
                                @foreach(['menunggu'=>'Menunggu','diproses'=>'Diproses','selesai'=>'Selesai','ditolak'=>'Ditolak'] as $val => $label)
                                    <label class="status-radio-label {{ $laporan->status===$val ? 'selected' : '' }}">
                                        <input type="radio" name="status" value="{{ $val }}" @checked($laporan->status===$val) class="form-check-input">
                                        <span class="ms-2 fw-medium text-dark">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="w-100 btn btn-primary-adm rounded-pill py-2">
                                <i class="fas fa-save me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Status radio visual toggle
        document.querySelectorAll('#status-radios input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('#status-radios .status-radio-label').forEach(function(lbl) {
                    lbl.classList.remove('selected');
                });
                this.closest('.status-radio-label').classList.add('selected');
            });
        });

        // Auto-scroll comments to bottom
        var cs = document.getElementById('comment-scroll');
        if(cs) cs.scrollTop = cs.scrollHeight;
    </script>
</body>
</html>

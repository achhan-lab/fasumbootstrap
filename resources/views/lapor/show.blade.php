<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Laporan - SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @include('partials.pelapor-variables')

        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        .fade-in { animation: fadeIn .35s ease-out both; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-slide-up { animation: fadeIn .35s ease-out both; }
        .ping-dot { animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite; }
        @keyframes ping { 75%, 100% { transform: scale(2); opacity: 0; } }
    </style>
</head>
<body>

    @include('partials.pelapor-navbar')

    <main class="flex-grow-1 px-3 px-sm-0" style="padding-top: 80px; padding-bottom: 48px;">
        <div class="container d-flex flex-column gap-4" style="max-width: 48rem;">
            @php
                $toastMsg = session('success') ?? session('error');
                $toastType = session('success') ? 'success' : (session('error') ? 'error' : null);
            @endphp

            @if($toastType)
                <div id="global-toast" class="position-fixed end-0 z-3 fade-in" style="top: 96px; right: 1rem; max-width: 24rem;">
                    <div class="d-flex align-items-start gap-3 rounded-4 p-3 shadow-lg border {{ $toastType === 'success' ? 'bg-white border-success border-opacity-25' : 'bg-white border-danger border-opacity-25' }}">
                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 {{ $toastType === 'success' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}" style="width:24px;height:24px;">
                            <i class="fas fa-{{ $toastType === 'success' ? 'check' : 'exclamation' }}" style="font-size: 0.7rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="small fw-semibold text-dark mb-0">{{ $toastMsg }}</p>
                        </div>
                        <button onclick="this.closest('#global-toast').remove()" class="btn-close btn-close-sm"></button>
                    </div>
                </div>
                <script>
                    setTimeout(() => {
                        const toast = document.getElementById('global-toast');
                        if (toast) {
                            toast.style.opacity = '0';
                            toast.style.transform = 'translateY(-10px)';
                            toast.style.transition = 'all 0.3s ease';
                            setTimeout(() => toast.remove(), 300);
                        }
                    }, 3500);
                </script>
            @endif

            <section class="card rounded-4 shadow-sm border p-4 p-sm-5 fade-in position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 6px; background: linear-gradient(90deg, var(--primary), #F0B100);"></div>

                <div class="d-flex flex-column flex-sm-row align-items-sm-start justify-content-sm-between gap-3 mb-4">
                    <div class="min-w-0">
                        <span class="badge bg-light text-secondary border px-3 py-2 fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                            {{ $laporan->kategori->nama }}
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="badge d-inline-flex align-items-center gap-2 px-3 py-2 border rounded-pill
                            @if($laporan->status === 'menunggu') bg-warning bg-opacity-10 text-warning border-warning
                            @elseif($laporan->status === 'diproses') bg-info bg-opacity-10 text-info border-info
                            @elseif($laporan->status === 'selesai') bg-success bg-opacity-10 text-success border-success
                            @elseif($laporan->status === 'ditolak') bg-danger bg-opacity-10 text-danger border-danger
                            @else bg-light text-secondary border @endif" style="font-size: 0.75rem;">
                            <span class="position-relative d-inline-flex" style="width:8px;height:8px;">
                                <span class="ping-dot position-absolute w-100 h-100 rounded-circle opacity-75
                                    @if($laporan->status === 'menunggu') bg-warning
                                    @elseif($laporan->status === 'diproses') bg-info
                                    @elseif($laporan->status === 'selesai') bg-success
                                    @elseif($laporan->status === 'ditolak') bg-danger
                                    @else bg-secondary @endif"></span>
                                <span class="position-relative d-inline-flex rounded-circle w-100 h-100
                                    @if($laporan->status === 'menunggu') bg-warning
                                    @elseif($laporan->status === 'diproses') bg-info
                                    @elseif($laporan->status === 'selesai') bg-success
                                    @elseif($laporan->status === 'ditolak') bg-danger
                                    @else bg-secondary @endif"></span>
                            </span>
                            {{ ucfirst($laporan->status) }}
                        </span>

                        @if(auth()->guard('pelapor')->id() === $laporan->id_pengguna)
                            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1" id="btn-delete-laporan" style="font-size:0.7rem;background:rgba(251,44,54,0.08);color:#FB2C36;border:1px solid rgba(251,44,54,0.2);">
                                <i class="fas fa-trash" style="font-size:0.6rem;"></i> Hapus
                            </button>
                            <form id="delete-laporan-form" method="POST" action="{{ route('lapor.destroy', $laporan) }}" class="d-none">
                                @csrf @method('DELETE')
                            </form>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-light border text-secondary fw-bold" style="width:40px;height:40px;">
                        {{ strtoupper(substr($laporan->pengguna->nama ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <p class="small fw-bold text-dark mb-0">{{ $laporan->pengguna->nama }}</p>
                        <p class="mb-0 text-secondary d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="far fa-clock" style="font-size: 0.6rem;"></i> {{ $laporan->created_at->format('d M Y, H.i') }} WIB
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-uppercase fw-semibold text-secondary mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Deskripsi</p>
                    <p class="text-secondary lh-base" style="white-space: pre-wrap; word-break: break-word;">{{ $laporan->deskripsi }}</p>
                </div>
            </section>

            <section class="card rounded-4 shadow-sm border p-4 animate-slide-up" style="animation-delay: 0.1s;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3 class="fw-bold text-dark d-flex align-items-center gap-2 mb-0 fs-6">
                        <i class="fas fa-images text-warning"></i> Bukti Foto
                        <span class="small fw-normal text-secondary ms-1">({{ $laporan->fotos->count() }}/5)</span>
                    </h3>

                    @if(auth()->guard('pelapor')->id() === $laporan->id_pengguna)
                        @if($laporan->fotos->count() < 5)
                            <button type="button" id="btn-edit-foto" class="btn btn-sm rounded-3 d-flex align-items-center gap-1 shadow-sm text-white" style="font-size: 0.75rem; background-color:var(--primary); border:none;">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        @else
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2 d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                <i class="fas fa-check"></i> Lengkap
                            </span>
                        @endif
                    @endif
                </div>

                @if ($laporan->fotos->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($laporan->fotos as $foto)
                            <div class="col-6 col-sm-3">
                                <div class="ratio ratio-1x1 rounded-4 border overflow-hidden bg-light position-relative" style="cursor:pointer;transition:all 0.3s;">
                                    <img src="{{ Storage::url($foto->path) }}" loading="lazy" alt="Bukti" class="photo-trigger w-100 h-100 object-fit-cover" style="transition:transform 0.5s;cursor:pointer;" data-full-src="{{ Storage::url($foto->path) }}" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <div class="d-none position-absolute top-0 start-0 w-100 h-100 flex-column align-items-center justify-content-center bg-light text-secondary" style="display:none;">
                                        <i class="fas fa-image-slash fs-4 mb-1"></i>
                                        <span class="text-uppercase fw-bold" style="font-size:0.6rem;">Error</span>
                                    </div>

                                    @if(auth()->guard('pelapor')->id() === $laporan->id_pengguna)
                                        <button type="button" class="btn-delete-foto position-absolute btn btn-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="top:8px;right:8px;width:30px;height:30px;z-index:5;" data-laporan-id="{{ $laporan->id }}" data-foto-id="{{ $foto->id }}">
                                            <i class="fas fa-trash" style="font-size:0.65rem;"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 border border-2 border-dashed rounded-4" style="border-style: dashed !important;">
                        <i class="far fa-image fs-1 text-secondary mb-2 d-block" style="opacity: 0.3;"></i>
                        <p class="small text-secondary mb-0">Belum ada foto bukti.</p>
                    </div>
                @endif
            </section>

            <section class="card rounded-4 shadow-sm border overflow-hidden animate-slide-up d-flex flex-column" style="height: 560px; animation-delay: 0.2s;">
                <div class="px-4 py-3 border-bottom bg-white d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="fw-bold text-dark mb-0 fs-6">Komentar</h3>
                        <p class="small text-secondary mb-0">{{ $laporan->komentar->filter(fn($k) => $k->pengguna !== null)->count() }} komentar</p>
                    </div>
                </div>

                <div class="flex-grow-1 overflow-auto p-3 p-sm-4 d-flex flex-column gap-3" id="comment-scroll" style="background-color: rgba(248,249,250,0.5);">
                    @if ($laporan->komentar->isNotEmpty())
                        @foreach ($laporan->komentar->sortBy('created_at') as $komen)
                            @if(!$komen->pengguna) @continue @endif
                            @php
                                $isOwnComment = auth()->guard('pelapor')->id() === $komen->id_pengguna;
                                $isAdminComment = $komen->pengguna->role === 'admin';
                            @endphp
                            <div class="d-flex gap-2 align-items-start {{ $isOwnComment ? 'flex-row-reverse' : '' }}">
                                <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm fw-bold overflow-hidden flex-shrink-0 {{ $isAdminComment ? 'text-white border-0' : 'bg-white border text-secondary' }}" style="width:32px;height:32px;font-size:0.75rem;{{ $isAdminComment ? 'background:var(--primary);' : '' }}">
                                    {{ strtoupper(substr($komen->pengguna?->nama ?? 'U', 0, 1)) }}
                                </div>

                                <div class="d-flex flex-column gap-1 {{ $isOwnComment ? 'align-items-end' : 'align-items-start' }}" style="max-width: 85%;">
                                    <div class="d-flex align-items-center gap-1" style="margin-left: 0.25rem;">
                                        <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ $komen->pengguna?->nama ?? 'Anonim' }}</span>
                                        @if($isAdminComment)
                                            <span class="badge rounded-pill px-2 py-0 text-white" style="font-size:0.5rem;background:var(--primary);">ADMIN</span>
                                        @endif
                                    </div>
                                    <div class="px-3 py-2 shadow-sm small lh-base rounded-3 {{ $isAdminComment ? 'text-white' : 'bg-white text-secondary border' }}" style="word-break: break-word;{{ $isAdminComment ? 'background:linear-gradient(135deg,var(--primary),var(--primary-hover));' : '' }}">
                                        {{ $komen->komentar }}
                                    </div>
                                    <span class="text-secondary" style="font-size: 0.6rem; padding: 0 0.25rem;">{{ $komen->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="h-100 d-flex flex-column align-items-center justify-content-center text-center" style="opacity: 0.6;">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-secondary mb-3" style="width:48px;height:48px;">
                                <i class="far fa-comments"></i>
                            </div>
                            <p class="small text-secondary mb-0">Belum ada komentar.</p>
                        </div>
                    @endif
                </div>

                <div class="p-3 bg-white border-top">
                    @if(auth()->guard('pelapor')->check() || auth()->guard('admin')->check())
                        <form method="POST" action="{{ route('lapor.komentar.store', $laporan) }}" class="position-relative">
                            @csrf
                            <textarea name="komentar" required rows="1" class="form-control form-control-sm rounded-3 bg-light border pe-5 py-2" style="font-size: 0.875rem; resize: none; height: 44px; overflow: hidden;" placeholder="Tulis komentar..."></textarea>
                            <button type="submit" class="btn btn-sm rounded-3 d-flex align-items-center justify-content-center position-absolute shadow-sm text-white" style="right: 8px; bottom: 8px; width: 32px; height: 32px; background-color:var(--primary); border:none;">
                                <i class="fas fa-paper-plane" style="font-size: 0.75rem;"></i>
                            </button>
                        </form>
                    @else
                        <div class="text-center py-2 bg-light rounded-3 border border-dashed" style="border-style: dashed !important;">
                            <p class="small text-secondary mb-0">
                                <a href="{{ route('pelapor.login.show') }}" class="fw-bold text-dark">Login</a> untuk ikut diskusi
                            </p>
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </main>


    <!-- Photo Modal -->
    <div id="photo-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index: 1050; background-color: rgba(0,0,0,0.8); transition: opacity 0.3s; opacity: 0;">
        <button id="photo-modal-close" class="btn btn-link text-white position-absolute top-0 end-0 m-3 p-2 rounded-circle" style="z-index: 1060; background-color: rgba(255,255,255,0.1);">
            <i class="fas fa-times fs-4"></i>
        </button>
        <div class="position-relative w-100 d-flex align-items-center justify-content-center" style="max-width: 64rem;">
            <img id="photo-modal-image" src="" alt="Preview" class="rounded-3 shadow-lg object-fit-contain" style="max-height: 85vh; width: auto;">
        </div>
    </div>

    <!-- Edit Foto Modal -->
    <div id="edit-foto-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index: 1050; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px); transition: opacity 0.3s; opacity: 0;">
        <div class="bg-white w-100 rounded-4 shadow-2xl p-4 position-relative" style="max-width: 28rem; transform: scale(0.95); transition: transform 0.3s;">
            <button id="edit-foto-close" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center position-absolute top-0 end-0 m-3 text-secondary" style="width:32px;height:32px;">
                <i class="fas fa-times"></i>
            </button>

            <div class="text-center mb-4">
                <div class="d-flex align-items-center justify-content-center rounded-3 bg-warning bg-opacity-10 text-warning mx-auto mb-3" style="width:48px;height:48px;">
                    <i class="fas fa-cloud-upload-alt fs-4"></i>
                </div>
                <h2 class="fs-5 fw-bold text-dark">Unggah Foto</h2>
                <p class="small text-secondary">Max 1MB per foto ({{ 5 - $laporan->fotos->count() }} tersisa)</p>
            </div>

            <form method="POST" action="{{ route('lapor.foto.upload', $laporan) }}" enctype="multipart/form-data" class="d-flex flex-column gap-3">
                @csrf
                <div id="photo-dropzone-edit" class="border border-2 border-dashed rounded-4 bg-light p-4 text-center" style="border-style: dashed !important; cursor: pointer; transition: all 0.2s;">
                    <input type="file" id="foto-input" name="foto[]" accept="image/jpeg,image/png" multiple class="d-none">
                    <i class="fas fa-images fs-4 text-secondary mb-2 d-block"></i>
                    <p class="small fw-semibold text-secondary mb-0">Klik untuk memilih</p>
                    <p class="text-secondary mt-1 mb-0" style="font-size: 0.65rem;">JPG atau PNG</p>
                </div>

                <div id="foto-preview-edit" class="row g-2"></div>

                <div class="d-flex gap-3 pt-2">
                    <button type="button" id="edit-foto-cancel" class="btn btn-light flex-fill py-2 rounded-3 border fw-semibold small text-secondary">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-foto" disabled class="btn btn-dark flex-fill py-2 rounded-3 fw-semibold small shadow-sm" style="opacity: 0.5; cursor: not-allowed;">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm Modal (Photo Delete) -->
    <div id="confirm-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index: 1050; background-color: rgba(0,0,0,0.4); backdrop-filter: blur(4px); transition: opacity 0.3s; opacity: 0;">
        <div class="bg-white w-100 rounded-4 shadow-2xl p-4 text-center" style="max-width: 24rem; transform: scale(0.95); transition: transform 0.3s;">
            <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mx-auto mb-3" style="width:56px;height:56px;">
                <i class="fas fa-trash-alt fs-4"></i>
            </div>
            <h3 class="fs-5 fw-bold text-dark mb-2">Hapus Foto?</h3>
            <p class="small text-secondary mb-4 lh-base">Tindakan ini tidak dapat dibatalkan.</p>

            <div class="d-flex gap-3">
                <button id="confirm-cancel" class="btn btn-light flex-fill py-2 rounded-3 border fw-semibold small text-secondary">
                    Batal
                </button>
                <button id="confirm-delete" class="btn btn-danger flex-fill py-2 rounded-3 fw-semibold small shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Laporan Modal -->
    <div id="delete-laporan-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index:1050;background-color:rgba(0,0,0,0.4);backdrop-filter:blur(4px);transition:opacity 0.3s;opacity:0;">
        <div class="bg-white w-100 rounded-4 shadow-lg p-4 text-center" style="max-width:24rem;transform:scale(0.95);transition:transform 0.3s;">
            <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mx-auto mb-3" style="width:56px;height:56px;">
                <i class="fas fa-exclamation-triangle fs-4"></i>
            </div>
            <h3 class="fs-5 fw-bold text-dark mb-2">Hapus Laporan?</h3>
            <p class="small text-secondary mb-4 lh-base">Laporan beserta semua foto dan komentar akan dihapus permanen.</p>
            <div class="d-flex gap-3">
                <button id="delete-laporan-cancel" class="btn btn-light flex-fill py-2 rounded-3 border fw-semibold small text-secondary">Batal</button>
                <button id="delete-laporan-confirm" class="btn btn-danger flex-fill py-2 rounded-3 fw-semibold small shadow-sm">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script>
        // Auto-scroll comments to bottom (newest visible)
        var commentScroll = document.getElementById('comment-scroll');
        if (commentScroll) {
            commentScroll.scrollTop = commentScroll.scrollHeight;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const photoModal = document.getElementById('photo-modal');
            const photoModalImg = document.getElementById('photo-modal-image');

            function openPhotoModal(src) {
                photoModalImg.src = src;
                photoModal.classList.remove('d-none');
                photoModal.classList.add('d-flex');
                requestAnimationFrame(() => photoModal.style.opacity = '1');
                document.body.style.overflow = 'hidden';
            }

            function closePhotoModal() {
                photoModal.style.opacity = '0';
                setTimeout(() => {
                    photoModal.classList.add('d-none');
                    photoModal.classList.remove('d-flex');
                    photoModalImg.src = '';
                }, 300);
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.photo-trigger').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openPhotoModal(btn.dataset.fullSrc);
                });
            });
            document.getElementById('photo-modal-close').addEventListener('click', closePhotoModal);
            photoModal.addEventListener('click', (e) => { if (e.target === photoModal) closePhotoModal(); });

            const editModal = document.getElementById('edit-foto-modal');
            const editModalBox = editModal.querySelector('div');
            const btnEditFoto = document.getElementById('btn-edit-foto');
            const dropzone = document.getElementById('photo-dropzone-edit');
            const fileInput = document.getElementById('foto-input');
            const previewContainer = document.getElementById('foto-preview-edit');
            const submitBtn = document.getElementById('btn-submit-foto');

            function showToast(message, type = 'error') {
                let container = document.getElementById('float-toast-container');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'float-toast-container';
                    container.className = 'position-fixed top-0 end-0 z-3 d-flex flex-column gap-2 p-3';
                    container.style.top = '1.5rem';
                    container.style.right = '1.5rem';
                    document.body.appendChild(container);
                }

                const toast = document.createElement('div');
                toast.className = 'd-flex align-items-start gap-3 rounded-4 border bg-white px-3 py-2 shadow-lg fade-in';
                toast.style.minWidth = '240px';
                toast.style.maxWidth = '360px';
                toast.style.borderColor = type === 'error' ? '#FECACA' : '#BBF7D0';

                const icon = document.createElement('div');
                icon.className = 'd-flex align-items-center justify-content-center rounded-circle flex-shrink-0 ' + (type === 'error' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success');
                icon.style.width = '24px';
                icon.style.height = '24px';
                icon.innerHTML = type === 'error' ? '<i class="fas fa-exclamation" style="font-size:0.7rem;"></i>' : '<i class="fas fa-check" style="font-size:0.7rem;"></i>';

                const text = document.createElement('p');
                text.className = 'small fw-semibold text-dark mb-0';
                text.textContent = message;

                const close = document.createElement('button');
                close.className = 'btn-close btn-close-sm ms-auto';
                close.addEventListener('click', () => toast.remove());

                toast.appendChild(icon);
                toast.appendChild(text);
                toast.appendChild(close);
                container.appendChild(toast);

                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-6px)';
                    toast.style.transition = 'all 0.25s ease';
                    setTimeout(() => toast.remove(), 250);
                }, 3200);
            }

            function openEditModal() {
                editModal.classList.remove('d-none');
                editModal.classList.add('d-flex');
                requestAnimationFrame(() => {
                    editModal.style.opacity = '1';
                    editModalBox.style.transform = 'scale(1)';
                });
                document.body.style.overflow = 'hidden';
            }

            function closeEditModal() {
                editModal.style.opacity = '0';
                editModalBox.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    editModal.classList.add('d-none');
                    editModal.classList.remove('d-flex');
                    resetUploadForm();
                }, 250);
                document.body.style.overflow = '';
            }

            function resetUploadForm() {
                fileInput.value = '';
                previewContainer.innerHTML = '';
                submitBtn.disabled = true;
                submitBtn.style.opacity = '0.5';
                submitBtn.style.cursor = 'not-allowed';
            }

            btnEditFoto?.addEventListener('click', openEditModal);
            document.getElementById('edit-foto-close').addEventListener('click', closeEditModal);
            document.getElementById('edit-foto-cancel').addEventListener('click', closeEditModal);
            dropzone.addEventListener('click', () => fileInput.click());
            fileInput.addEventListener('change', handleFiles);

            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-dark');
                dropzone.style.backgroundColor = 'rgba(0,0,0,0.03)';
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-dark');
                dropzone.style.backgroundColor = '';
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-dark');
                dropzone.style.backgroundColor = '';
                const files = Array.from(e.dataTransfer.files);
                const dt = new DataTransfer();
                const currentFiles = Array.from(fileInput.files);

                if (!validateFiles([...currentFiles, ...files])) return;

                [...currentFiles, ...files].forEach(f => dt.items.add(f));
                fileInput.files = dt.files;
                handleFiles({ target: fileInput });
            });

            function handleFiles(e) {
                const files = Array.from(e.target.files);
                if (!validateFiles(files)) return;

                previewContainer.innerHTML = '';
                submitBtn.disabled = files.length === 0;
                submitBtn.style.opacity = files.length === 0 ? '0.5' : '1';
                submitBtn.style.cursor = files.length === 0 ? 'not-allowed' : 'pointer';

                files.forEach(file => {
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        const col = document.createElement('div');
                        col.className = 'col-3';
                        col.innerHTML = `<div class="ratio ratio-1x1 rounded-3 overflow-hidden border bg-light"><img src="${ev.target.result}" class="w-100 h-100 object-fit-cover"></div>`;
                        previewContainer.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                });
            }

            function validateFiles(files) {
                const maxSlots = 5 - {{ $laporan->fotos->count() }};
                if (files.length > maxSlots) {
                    showToast(`Hanya tersisa ${maxSlots} slot foto. Pilih maksimal ${maxSlots} foto.`, 'error');
                    return false;
                }

                for (const file of files) {
                    if (file.size > 1024 * 1024) {
                        showToast(`File ${file.name} terlalu besar (maksimal 1MB).`, 'error');
                        return false;
                    }
                    if (!['image/jpeg', 'image/png'].includes(file.type)) {
                        showToast(`File ${file.name} harus JPG atau PNG.`, 'error');
                        return false;
                    }
                }

                return true;
            }

            const confirmModal = document.getElementById('confirm-modal');
            const confirmModalBox = confirmModal.querySelector('div');
            let deleteUrl = null;

            function openConfirmModal(url) {
                deleteUrl = url;
                confirmModal.classList.remove('d-none');
                confirmModal.classList.add('d-flex');
                requestAnimationFrame(() => {
                    confirmModal.style.opacity = '1';
                    confirmModalBox.style.transform = 'scale(1)';
                });
                document.body.style.overflow = 'hidden';
            }

            function closeConfirmModal() {
                confirmModal.style.opacity = '0';
                confirmModalBox.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    confirmModal.classList.add('d-none');
                    confirmModal.classList.remove('d-flex');
                    deleteUrl = null;
                }, 250);
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.btn-delete-foto').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    openConfirmModal(`/lapor/${btn.dataset.laporanId}/foto/${btn.dataset.fotoId}`);
                });
            });

            document.getElementById('confirm-cancel').addEventListener('click', closeConfirmModal);
            document.getElementById('confirm-delete').addEventListener('click', function () {
                if (!deleteUrl) return;
                const token = document.querySelector('meta[name="csrf-token"]').content;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                form.innerHTML = `<input type="hidden" name="_token" value="${token}"><input type="hidden" name="_method" value="DELETE">`;
                document.body.appendChild(form);
                form.submit();
            });

            // Delete Laporan Modal
            const deleteLaporanModal = document.getElementById('delete-laporan-modal');
            const deleteLaporanBox = deleteLaporanModal.querySelector('div');
            const btnDeleteLaporan = document.getElementById('btn-delete-laporan');

            function openDeleteLaporanModal() {
                deleteLaporanModal.classList.remove('d-none');
                deleteLaporanModal.classList.add('d-flex');
                requestAnimationFrame(() => {
                    deleteLaporanModal.style.opacity = '1';
                    deleteLaporanBox.style.transform = 'scale(1)';
                });
                document.body.style.overflow = 'hidden';
            }

            function closeDeleteLaporanModal() {
                deleteLaporanModal.style.opacity = '0';
                deleteLaporanBox.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    deleteLaporanModal.classList.add('d-none');
                    deleteLaporanModal.classList.remove('d-flex');
                }, 250);
                document.body.style.overflow = '';
            }

            if (btnDeleteLaporan) {
                btnDeleteLaporan.addEventListener('click', openDeleteLaporanModal);
            }
            document.getElementById('delete-laporan-cancel').addEventListener('click', closeDeleteLaporanModal);
            document.getElementById('delete-laporan-confirm').addEventListener('click', function() {
                document.getElementById('delete-laporan-form').submit();
            });
            deleteLaporanModal.addEventListener('click', function(e) {
                if (e.target === deleteLaporanModal) closeDeleteLaporanModal();
            });

            [editModal, confirmModal, deleteLaporanModal].forEach(modal => {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        if (modal === editModal) closeEditModal();
                        if (modal === confirmModal) closeConfirmModal();
                    }
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (!photoModal.classList.contains('d-none')) closePhotoModal();
                    if (!editModal.classList.contains('d-none')) closeEditModal();
                    if (!confirmModal.classList.contains('d-none')) closeConfirmModal();
                    if (!deleteLaporanModal.classList.contains('d-none')) closeDeleteLaporanModal();
                    document.getElementById('global-toast')?.remove();
                }
            });
        });
    </script>
</body>
</html>

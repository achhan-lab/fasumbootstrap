<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar Laporan - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Daftar Laporan'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Daftar Laporan</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in flash-dismiss">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <div class="card-panel p-4 mb-4 fade-in">
            <form method="GET" action="{{ route('admin.laporan.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6 col-lg-2">
                        <label class="small fw-semibold text-dark mb-1">Status</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ $statusFilter==='menunggu'?'selected':'' }}>Menunggu</option>
                            <option value="diproses" {{ $statusFilter==='diproses'?'selected':'' }}>Diproses</option>
                            <option value="selesai" {{ $statusFilter==='selesai'?'selected':'' }}>Selesai</option>
                            <option value="ditolak" {{ $statusFilter==='ditolak'?'selected':'' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-lg-2">
                        <label class="small fw-semibold text-dark mb-1">Kategori</label>
                        <select name="kategori" class="form-select rounded-3">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ $kategoriFilter==$kat->id?'selected':'' }}>{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label class="small fw-semibold text-dark mb-1">Dari</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control rounded-3">
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label class="small fw-semibold text-dark mb-1">Sampai</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control rounded-3">
                    </div>
                    <div class="col-sm-4 col-lg-2">
                        <label class="small fw-semibold text-dark mb-1">Urutkan</label>
                        <select name="sort" class="form-select rounded-3">
                            <option value="terbaru" {{ ($sortFilter??'terbaru')==='terbaru'?'selected':'' }}>Terbaru</option>
                            <option value="terlama" {{ ($sortFilter??'')==='terlama'?'selected':'' }}>Terlama</option>
                            <option value="status" {{ ($sortFilter??'')==='status'?'selected':'' }}>Status A-Z</option>
                        </select>
                    </div>
                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-3 py-2 small flex-fill"><i class="fas fa-search me-1"></i>Cari</button>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-light rounded-pill px-3 py-2 small text-secondary"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>
        </div>

        <p class="small text-secondary mb-3">Menampilkan <strong class="text-dark">{{ $laporans->total() }}</strong> laporan</p>

        {{-- Report Cards --}}
        <div class="d-flex flex-column gap-3">
            @forelse($laporans as $index => $laporan)
                <div class="card-panel p-4 fade-in" style="animation-delay:{{ $index*30 }}ms">
                    <div class="d-flex gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0 fw-bold text-white" style="width:40px;height:40px;background:var(--adm-primary);font-size:0.85rem;">
                            {{ $laporans->firstItem() + $index }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-md-between gap-2">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h3 class="fs-6 fw-bold mb-0" style="color:var(--adm-dark);">{{ $laporan->kategori->nama }}</h3>
                                        <span class="badge rounded-pill px-2 py-1 small fw-semibold
                                            @if($laporan->status==='menunggu') bg-warning bg-opacity-10 text-warning border border-warning
                                            @elseif($laporan->status==='diproses') bg-info bg-opacity-10 text-info border border-info
                                            @elseif($laporan->status==='selesai') bg-success bg-opacity-10 text-success border border-success
                                            @else bg-danger bg-opacity-10 text-danger border border-danger @endif">
                                            {{ ucfirst($laporan->status) }}
                                        </span>
                                    </div>
                                    <p class="text-secondary small mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $laporan->deskripsi }}</p>
                                    <div class="d-flex flex-wrap gap-3 small text-secondary">
                                        <span><i class="fas fa-user me-1" style="color:var(--adm-primary);"></i>{{ $laporan->pengguna->nama }}</span>
                                        <span><i class="fas fa-calendar me-1" style="color:var(--adm-primary);"></i>{{ $laporan->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('admin.laporan.show', $laporan) }}" class="btn btn-primary-adm rounded-pill px-3 py-2 small text-nowrap mt-2 mt-md-0">
                                    Detail <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card-panel p-5 text-center fade-in">
                    <i class="fas fa-inbox fs-2 mb-2 d-block" style="color:#CBD5E1;"></i>
                    <p class="fs-5 fw-semibold text-secondary mb-1">Tidak ada laporan</p>
                    <p class="small text-secondary mb-0">Coba ubah filter pencarian Anda</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($laporans->hasPages())
            <div class="mt-4 d-flex justify-content-center gap-1">
                @if($laporans->onFirstPage())
                    <span class="px-3 py-2 rounded-3 bg-light text-secondary small"><i class="fas fa-chevron-left"></i></span>
                @else
                    <a href="{{ $laporans->previousPageUrl() }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small"><i class="fas fa-chevron-left"></i></a>
                @endif
                @foreach($laporans->getUrlRange(1, $laporans->lastPage()) as $page => $url)
                    @if($page == $laporans->currentPage())
                        <span class="px-3 py-2 rounded-3 text-white fw-semibold small btn-primary-adm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small">{{ $page }}</a>
                    @endif
                @endforeach
                @if($laporans->hasMorePages())
                    <a href="{{ $laporans->nextPageUrl() }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small"><i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="px-3 py-2 rounded-3 bg-light text-secondary small"><i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        @endif
    </div>
</body>
</html>

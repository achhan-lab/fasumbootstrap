<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Pengguna - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Pengguna'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main" style="max-width:960px;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengguna</li>
            </ol>
        </nav>

        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3 mb-4">
            <div>
                <h2 class="h5 fw-bold text-dark mb-0">Manajemen Pengguna</h2>
                <p class="small text-secondary mb-0">Kelola akun admin dan pelapor</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary-adm rounded-pill px-3 py-2 small">
                <i class="fas fa-plus me-1"></i>Tambah Pengguna
            </a>
        </div>

        @if(session('success'))
            <div class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in flash-dismiss">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif

        {{-- Search & Filter --}}
        <div class="card-panel p-3 mb-3 fade-in">
            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="row g-2 align-items-end">
                    <div class="col-sm-5">
                        <div class="position-relative">
                            <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary" style="font-size:0.8rem;"></i>
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau username..." class="form-control form-control-sm rounded-pill ps-4 py-2">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <select name="role" class="form-select form-select-sm rounded-pill py-2">
                            <option value="">Semua Role</option>
                            <option value="admin" {{ ($roleFilter??'')==='admin'?'selected':'' }}>Admin</option>
                            <option value="pelapor" {{ ($roleFilter??'')==='pelapor'?'selected':'' }}>Pelapor</option>
                        </select>
                    </div>
                    <div class="col-sm-4 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-3 py-1 small">Cari</button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill px-3 py-1 small text-secondary border">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <p class="small text-secondary mb-2">Menampilkan <strong class="text-dark">{{ $users->total() }}</strong> pengguna</p>

        <div class="card-panel overflow-hidden fade-in">
            <div class="table-responsive">
                <table class="table table-hover mb-0 small">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <th class="py-3 px-4 fw-semibold text-secondary" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.05em;">Pengguna</th>
                            <th class="py-3 px-4 fw-semibold text-secondary" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.05em;">Role</th>
                            <th class="py-3 px-4 fw-semibold text-secondary" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.05em;">Bergabung</th>
                            <th class="py-3 px-4 fw-semibold text-secondary text-end" style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.05em;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr style="transition:background 0.15s;">
                                <td class="py-3 px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 fw-bold text-white" style="width:36px;height:36px;font-size:0.8rem;background:{{ $user->role==='admin' ? 'var(--adm-primary)' : '#00B8DB' }};">
                                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="fw-semibold text-dark mb-0 text-truncate">{{ $user->nama }}</p>
                                            <p class="text-secondary mb-0" style="font-size:0.75rem;">{{ '@' . $user->username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $user->role==='admin' ? 'bg-warning bg-opacity-10 text-warning border border-warning' : 'bg-info bg-opacity-10 text-info border border-info' }}" style="font-size:0.7rem;">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-secondary" style="font-size:0.8rem;">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="py-3 px-4 text-end">
                                    @if(auth('admin')->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="confirm-action-form d-inline" data-confirm-message="Hapus pengguna {{ $user->nama }}?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm rounded-pill px-3 py-1 text-danger fw-semibold border border-danger border-opacity-25" style="font-size:0.75rem;background:rgba(251,44,54,0.05);">
                                                <i class="fas fa-trash me-1"></i>Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-secondary" style="font-size:0.75rem;">Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-5 text-center text-secondary">
                                    <i class="fas fa-search fs-4 mb-2 d-block" style="color:#CBD5E1;"></i>
                                    <p class="small mb-0">Tidak ada pengguna ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="p-3 border-top">
                    <div class="d-flex justify-content-center gap-1">
                        @if($users->onFirstPage())
                            <span class="px-3 py-2 rounded-3 bg-light text-secondary small"><i class="fas fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small"><i class="fas fa-chevron-left"></i></a>
                        @endif
                        @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                            @if($page == $users->currentPage())
                                <span class="px-3 py-2 rounded-3 text-white fw-semibold small btn-primary-adm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}" class="px-3 py-2 rounded-3 bg-white text-dark fw-semibold text-decoration-none border small"><i class="fas fa-chevron-right"></i></a>
                        @else
                            <span class="px-3 py-2 rounded-3 bg-light text-secondary small"><i class="fas fa-chevron-right"></i></span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

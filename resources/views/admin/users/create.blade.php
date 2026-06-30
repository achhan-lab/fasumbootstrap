<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Pengguna - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Tambah Pengguna'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main" style="max-width:640px;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Pengguna</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>

        <a href="{{ route('admin.users.index') }}" class="small text-secondary text-decoration-none d-inline-flex align-items-center gap-1 mb-3" style="color:#94A3B8!important;">
            <i class="fas fa-arrow-left" style="font-size:0.7rem;"></i> Kembali
        </a>

        @if($errors->any())
            <div class="mb-3 p-3 rounded-3 border border-danger bg-danger bg-opacity-10 text-danger small fade-in flash-dismiss">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <div class="card-panel overflow-hidden fade-in">
            {{-- Header --}}
            <div class="p-4 border-bottom" style="background:#F8FAFC;">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:44px;height:44px;background:rgba(230,98,57,0.1);">
                        <i class="fas fa-user-plus" style="color:var(--adm-primary);"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold text-dark mb-0" style="font-size:1rem;">Buat Akun Baru</h3>
                        <p class="small text-secondary mb-0">Tambahkan admin atau pelapor baru</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="p-4" autocomplete="off">
                @csrf
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control rounded-3 py-2" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control rounded-3 py-2" placeholder="Username unik untuk login" required>
                        <p class="small text-secondary mt-1 mb-0" style="font-size:0.7rem;">Username harus unik dan tidak boleh sama dengan pengguna lain</p>
                    </div>
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Role <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-3 rounded-3 border" style="cursor:pointer;transition:all 0.2s;{{ old('role','admin')==='admin' ? 'border-color:var(--adm-primary)!important;background:rgba(var(--adm-primary-rgb),0.05);' : '' }}" onmouseover="this.style.borderColor='var(--adm-primary)'" onmouseout="this.style.borderColor='{{ old('role','admin')==='admin' ? 'var(--adm-primary)' : '#dee2e6' }}'">
                                    <input type="radio" name="role" value="admin" {{ old('role','admin')==='admin'?'checked':'' }} class="form-check-input">
                                    <div>
                                        <p class="small fw-semibold text-dark mb-0">Admin</p>
                                        <p class="mb-0 text-secondary" style="font-size:0.65rem;">Kelola laporan & pengguna</p>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-3 rounded-3 border" style="cursor:pointer;transition:all 0.2s;{{ old('role')==='pelapor' ? 'border-color:var(--adm-primary)!important;background:rgba(var(--adm-primary-rgb),0.05);' : '' }}" onmouseover="this.style.borderColor='var(--adm-primary)'" onmouseout="this.style.borderColor='{{ old('role')==='pelapor' ? 'var(--adm-primary)' : '#dee2e6' }}'">
                                    <input type="radio" name="role" value="pelapor" {{ old('role')==='pelapor'?'checked':'' }} class="form-check-input">
                                    <div>
                                        <p class="small fw-semibold text-dark mb-0">Pelapor</p>
                                        <p class="mb-0 text-secondary" style="font-size:0.65rem;">Buat & pantau laporan</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-1">

                    <div>
                        <label class="small fw-semibold text-dark mb-1">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="Minimal 8 karakter" required>
                        <p class="small text-secondary mt-1 mb-0" style="font-size:0.7rem;">Password minimal 8 karakter. Gunakan kombinasi huruf dan angka.</p>
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light rounded-pill px-4 py-2 small fw-semibold text-secondary border" style="border-color:#E2E8F0!important;">Batal</a>
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-4 py-2 small">
                            <i class="fas fa-check me-1"></i>Buat Pengguna
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Profil - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Edit Profil'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    @php $user = auth('admin')->user(); @endphp

    <div class="admin-main" style="max-width:640px;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Edit Profil</li>
            </ol>
        </nav>

        @if(session('success'))
            <div class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in flash-dismiss">
                <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-3 p-3 rounded-3 border border-danger bg-danger bg-opacity-10 text-danger small fade-in flash-dismiss">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <div class="card-panel p-4 fade-in">
            <div class="d-flex align-items-center gap-3 mb-4 pb-4 border-bottom">
                <div class="d-flex align-items-center justify-content-center rounded-circle text-white" style="width:56px;height:56px;background:var(--adm-primary);flex-shrink:0;">
                    <i class="fas fa-user-shield fs-5"></i>
                </div>
                <div>
                    <h2 class="fs-5 fw-bold mb-0" style="color:var(--adm-dark);">{{ $user->nama }}</h2>
                    <p class="small text-secondary mb-0">{{ '@' . $user->username }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf @method('PUT')
                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="form-control rounded-3 py-2" required>
                    </div>
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control rounded-3 py-2" required>
                    </div>

                    <hr class="my-2">

                    <p class="small fw-semibold text-dark mb-0">
                        <i class="fas fa-lock me-1" style="color:var(--adm-primary);"></i>Ubah Password
                        <span class="text-secondary fw-normal">(kosongkan jika tidak ingin mengubah)</span>
                    </p>

                    <div>
                        <label class="small fw-semibold text-dark mb-1">Password Baru</label>
                        <input type="password" name="password" class="form-control rounded-3 py-2" placeholder="Minimal 8 karakter" autocomplete="new-password">
                    </div>
                    <div>
                        <label class="small fw-semibold text-dark mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3 py-2" placeholder="Ulangi password baru" autocomplete="new-password">
                    </div>

                    <div class="d-flex gap-2 justify-content-end pt-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-pill px-4 py-2 small fw-semibold text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-4 py-2 small">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @include('partials.pelapor-variables')

        body { font-family:'Poppins',sans-serif; background:#F1F5F9; min-height:100vh; display:flex; flex-direction:column; }
        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:3px; }
        .btn-primary-adm { background:var(--primary)!important; color:#fff!important; border:none!important; font-weight:600; transition:all 0.2s; }
        .btn-primary-adm:hover { background:var(--primary-hover)!important; box-shadow:0 4px 12px rgba(var(--primary-rgb),0.25); }
    </style>
</head>
<body>

    @include('partials.pelapor-navbar')

    <main class="flex-grow-1" style="padding-top:80px; padding-bottom:48px;">
        <div class="container" style="max-width:40rem;">

            <div class="bg-white rounded-4 shadow-sm border p-4 p-lg-5">
                <div class="mb-4">
                    <p class="small fw-bold text-uppercase mb-1" style="letter-spacing:0.15em;color:var(--primary);">Profil Pelapor</p>
                    <h1 class="h4 fw-bold text-dark mb-0">Edit Profil</h1>
                </div>

                @if(session('success'))
                    <div class="mb-3 p-3 rounded-3 border border-success bg-success bg-opacity-10 text-success small fade-in">
                        <i class="fas fa-check-circle me-1"></i>{{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-3 p-3 rounded-3 border border-danger bg-danger bg-opacity-10 text-danger small">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('pelapor.profile.update') }}" class="d-flex flex-column gap-3">
                    @csrf @method('PUT')

                    <div>
                        <label class="form-label small fw-semibold text-dark">Nama</label>
                        <input name="nama" value="{{ old('nama', $pelapor->nama) }}" required class="form-control rounded-3 py-2" />
                    </div>

                    <div>
                        <label class="form-label small fw-semibold text-dark">Username</label>
                        <input name="username" value="{{ old('username', $pelapor->username) }}" required class="form-control rounded-3 py-2" />
                    </div>

                    <div>
                        <label class="form-label small fw-semibold text-dark">Kontak</label>
                        <input name="kontak" value="{{ old('kontak', $pelapor->kontak) }}" class="form-control rounded-3 py-2" />
                    </div>

                    <hr class="my-1">

                    <p class="small fw-semibold text-dark mb-0">
                        <i class="fas fa-lock me-1" style="color:var(--primary);"></i>Ubah Password
                        <span class="text-secondary fw-normal">(kosongkan jika tidak ingin mengubah)</span>
                    </p>

                    <div>
                        <label class="form-label small fw-semibold text-dark">Password baru</label>
                        <input name="password" type="password" class="form-control rounded-3 py-2" placeholder="Minimal 8 karakter" autocomplete="new-password" />
                    </div>

                    <div>
                        <label class="form-label small fw-semibold text-dark">Konfirmasi password</label>
                        <input name="password_confirmation" type="password" class="form-control rounded-3 py-2" placeholder="Ulangi password baru" autocomplete="new-password" />
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-4 py-2 small">
                            <i class="fas fa-save me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 py-2 small fw-semibold text-secondary border" style="border-color:#E2E8F0!important;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>

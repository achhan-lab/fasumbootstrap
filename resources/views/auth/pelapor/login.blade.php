<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk / Daftar - Sifasum</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        @include('partials.pelapor-variables')

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        .input-field {
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .input-field:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.12);
        }
        .input-field.input-error {
            border-color: #FB2C36;
            box-shadow: 0 0 0 3px rgba(251, 44, 54, 0.08);
        }

        .btn-submit {
            transition: all 0.2s ease;
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #fff !important;
        }
        .btn-submit:hover {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
            transform: translateY(-1px);
        }
        .btn-submit:active { transform: translateY(0); box-shadow: none; }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; box-shadow: none; }

        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .strength-bar { transition: width 0.3s ease, background-color 0.3s ease; }

        .tab-btn { transition: all 0.25s ease; background-color: transparent !important; color: #6c757d; }
        .tab-btn.active { background-color: var(--primary) !important; color: #fff !important; }
        .tab-btn:not(.active):hover { background-color: #f1f5f9 !important; }

        .form-panel { display: none; }
        .form-panel.active { display: block; animation: fadeIn 0.35s ease-out forwards; }
    </style>
</head>
<body>

    <!-- Top Bar -->
    <header class="w-100 border-bottom bg-white sticky-top" style="backdrop-filter: blur(12px); background-color: rgba(255,255,255,0.88);">
        <div class="container d-flex align-items-center" style="height: 64px;">
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('brand/icon.jpeg') }}" alt="Sifasum" class="rounded-3 object-fit-cover" width="32" height="32">
                <span class="fw-bold text-dark" style="font-size: 1.05rem;">SIFASUM</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow-1 d-flex align-items-center justify-content-center px-3 py-5">
        <div class="w-100 fade-in" style="max-width: 440px;">

            <!-- Tab Switcher -->
            <div class="d-flex bg-light rounded-3 p-1 mb-4 border">
                <button type="button" class="tab-btn active flex-fill py-2 rounded-2 small fw-semibold border-0" onclick="switchTab('login')">
                    Masuk
                </button>
                <button type="button" class="tab-btn flex-fill py-2 rounded-2 small fw-semibold border-0" onclick="switchTab('register')">
                    Buat Akun
                </button>
            </div>

            <!-- ========== LOGIN ========== -->
            <div class="form-panel active" id="panel-login">
            
                <form id="loginForm" method="POST" action="{{ route('pelapor.login') }}" novalidate autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Username</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-user position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Kata Sandi</label>
                        <div class="position-relative">
                            <i class="fa-solid fa-lock position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="password" name="password" placeholder="Masukkan kata sandi" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px; padding-right:44px;" id="loginPassword">
                            <button type="button" onclick="togglePassword('loginPassword', this)" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none pe-3">
                                <i class="fa-solid fa-eye" style="font-size: 0.875rem;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label small text-secondary">Ingat saya di perangkat ini</label>
                        </div>
                    </div>

                    <p class="small text-secondary mb-3" style="font-size: 0.7rem;">
                        Jika lupa kata sandi, hubungi admin di
                        <a href="https://wa.me/6289675788587" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--primary);">
                            <i class="fab fa-whatsapp me-1"></i>089675788587
                        </a>
                    </p>

                    <button type="submit" id="loginBtn" class="btn-submit btn btn-primary w-100 py-3 fw-semibold rounded-3 d-flex align-items-center justify-content-center gap-2" onclick="handleAdminAccess(event)">
                        <span>Masuk</span>
                    </button>
                </form>
            </div>

            <!-- ========== REGISTER ========== -->
            <div class="form-panel" id="panel-register">

                <form id="registerForm" method="POST" action="{{ route('pelapor.register') }}" novalidate autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <i class="fa-solid fa-user position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Username <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <i class="fa-solid fa-id-card position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username" maxlength="50" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; letter-spacing: 0.05em; padding-left:44px;" id="nimInput">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Nomor Telepon <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <span class="position-absolute top-50 start-0 translate-middle-y small fw-semibold text-dark ms-3" style="font-size:0.875rem;">+62</span>
                            <span class="position-absolute top-50 translate-middle-y" style="left:48px;border-left:1px solid #dee2e6;height:24px;"></span>
                            <input type="tel" name="kontak" value="{{ old('kontak') }}" placeholder="81234567890" inputmode="numeric" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; letter-spacing: 0.05em; padding-left:60px;" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-dark">Kata Sandi <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <i class="fa-solid fa-lock position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="password" name="password" placeholder="Minimal 8 karakter" minlength="8" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px; padding-right:44px;" id="regPassword" oninput="checkPasswordStrength(this.value)">
                            <button type="button" onclick="togglePassword('regPassword', this)" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none pe-3">
                                <i class="fa-solid fa-eye" style="font-size: 0.875rem;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex gap-2 mb-1">
                            <div class="flex-fill rounded-pill bg-light overflow-hidden" style="height: 4px;"><div class="strength-bar h-100 rounded-pill w-0" id="str1"></div></div>
                            <div class="flex-fill rounded-pill bg-light overflow-hidden" style="height: 4px;"><div class="strength-bar h-100 rounded-pill w-0" id="str2"></div></div>
                            <div class="flex-fill rounded-pill bg-light overflow-hidden" style="height: 4px;"><div class="strength-bar h-100 rounded-pill w-0" id="str3"></div></div>
                            <div class="flex-fill rounded-pill bg-light overflow-hidden" style="height: 4px;"><div class="strength-bar h-100 rounded-pill w-0" id="str4"></div></div>
                        </div>
                        <p class="text-secondary" style="font-size: 0.7rem;" id="strengthText">Minimal 8 karakter</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-dark">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <i class="fa-solid fa-lock position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px; padding-right:44px;" id="confirmInput">
                            <button type="button" onclick="togglePassword('confirmInput', this)" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none pe-3">
                                <i class="fa-solid fa-eye" style="font-size: 0.875rem;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="terms" class="form-check-input mt-1">
                            <label class="form-check-label small text-secondary">
                                Saya menyetujui <a href="#" class="fw-semibold text-dark">Syarat & Ketentuan</a> dan <a href="#" class="fw-semibold text-dark">Kebijakan Privasi</a> Sifasum
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit btn btn-primary w-100 py-3 fw-semibold rounded-3 d-flex align-items-center justify-content-center gap-2">
                        <span>Daftar Akun</span>
                    </button>
                </form>
            </div>

        </div>
    </main>

    <!-- Footer -->

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script>
        function switchTab(tab) {
            clearAllErrors();

            var tabs = document.querySelectorAll('.tab-btn');
            tabs[0].classList.toggle('active', tab === 'login');
            tabs[1].classList.toggle('active', tab === 'register');

            document.getElementById('panel-login').classList.toggle('active', tab === 'login');
            document.getElementById('panel-register').classList.toggle('active', tab === 'register');
        }

        function togglePassword(inputId, btn) {
            var input = document.getElementById(inputId);
            var icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength(val) {
            var bars = [
                document.getElementById('str1'),
                document.getElementById('str2'),
                document.getElementById('str3'),
                document.getElementById('str4')
            ];
            var text = document.getElementById('strengthText');

            var score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            var colors = ['#FB2C36', '#F0B100', '#00B8DB', '#00C951'];
            var labels = ['Lemah', 'Cukup', 'Kuat', 'Sangat kuat'];

            for (var i = 0; i < 4; i++) {
                if (i < score) {
                    bars[i].style.width = '100%';
                    bars[i].style.backgroundColor = colors[score - 1];
                } else {
                    bars[i].style.width = '0%';
                }
            }

            if (val.length === 0) {
                text.textContent = 'Minimal 8 karakter';
                text.className = 'text-secondary';
                text.style.fontSize = '0.7rem';
            } else {
                text.textContent = labels[score - 1] || 'Terlalu pendek';
                text.style.fontSize = '0.7rem';
                text.style.color = colors[score - 1] || '#6c757d';
            }
        }

        function clearAllErrors() {
            document.querySelectorAll('.input-field').forEach(function(el) {
                el.classList.remove('input-error');
            });
        }

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            clearAllErrors();
            var hasError = false;
            var username = this.querySelector('[name="username"]');
            var password = this.querySelector('[name="password"]');

            if (!username.value.trim()) {
                username.classList.add('input-error');
                hasError = true;
            }
            if (!password.value) {
                password.classList.add('input-error');
                hasError = true;
            }
            if (hasError) e.preventDefault();
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            clearAllErrors();
            var hasError = false;
            var nama = this.querySelector('[name="nama"]');
            var username = this.querySelector('[name="username"]');
            var kontak = this.querySelector('[name="kontak"]');
            var pw = this.querySelector('[name="password"]');
            var pwc = this.querySelector('[name="password_confirmation"]');
            var terms = this.querySelector('[name="terms"]');

            if (!nama.value.trim()) { nama.classList.add('input-error'); hasError = true; }
            if (!username.value.trim()) { username.classList.add('input-error'); hasError = true; }
            if (!kontak.value.trim()) { kontak.classList.add('input-error'); hasError = true; }
            if (!pw.value) { pw.classList.add('input-error'); hasError = true; }
            if (pw.value && pw.value.length < 8) { pw.classList.add('input-error'); hasError = true; }
            if (!pwc.value) { pwc.classList.add('input-error'); hasError = true; }
            if (pw.value && pwc.value !== pw.value) { pwc.classList.add('input-error'); hasError = true; }
            if (!terms.checked) hasError = true;

            if (hasError) e.preventDefault();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const hasRegisterErrors = {!! json_encode($errors->hasAny(['nama','kontak','password','password_confirmation'])) !!};
            const hasLoginError = {!! json_encode($errors->has('username')) !!};

            if (hasRegisterErrors) {
                switchTab('register');
            } else {
                switchTab('login');
            }

            if (hasLoginError && !hasRegisterErrors) {
                showServerAlert({!! json_encode($errors->first('username')) !!});
            }
        });

        function showServerAlert(message) {
            let modal = document.getElementById('server-alert-modal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'server-alert-modal';
                modal.className = 'd-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center';
                modal.style.cssText = 'z-index:1050; background-color:rgba(0,0,0,0.4); backdrop-filter:blur(4px);';
                modal.innerHTML = `
                    <div class="bg-white rounded-4 p-4 shadow-lg mx-3" style="max-width:28rem;">
                        <div class="d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning flex-shrink-0" style="width:48px;height:48px;">
                                <i class="fas fa-exclamation-triangle fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h3 class="fs-6 fw-bold text-dark">Terjadi Kesalahan</h3>
                                <p class="mt-2 small text-secondary lh-base" id="server-alert-message"></p>
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end">
                            <button type="button" id="server-alert-close" class="btn btn-dark rounded-3 px-4 py-2 small fw-semibold">Tutup</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);

                modal.querySelector('#server-alert-close').addEventListener('click', () => {
                    modal.classList.add('d-none');
                    modal.classList.remove('d-flex');
                });

                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('d-none');
                        modal.classList.remove('d-flex');
                    }
                });
            }

            const msgEl = modal.querySelector('#server-alert-message');
            msgEl.textContent = message || 'Terjadi kesalahan saat login.';
            modal.classList.remove('d-none');
            modal.classList.add('d-flex');
        }

        // Easter egg: Admin portal access (5 clicks on login button)
        let adminClickCount = 0;
        function handleAdminAccess(e) {
            if (document.getElementById('loginForm').querySelector('[name="username"]').value.trim() === '' || 
                document.getElementById('loginForm').querySelector('[name="password"]').value === '') {
                adminClickCount++;
                if (adminClickCount === 5) {
                    adminClickCount = 0;
                    window.location.href = '{{ route("admin.login.show") }}';
                    return false;
                }
                e.preventDefault();
            }
        }
    </script>
</body>
</html>

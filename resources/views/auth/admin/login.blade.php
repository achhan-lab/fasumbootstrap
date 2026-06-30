<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sifasum</title>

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
        .btn-submit:active {
            transform: translateY(0);
            box-shadow: none;
        }
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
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

            <h1 class="h4 fw-bold text-dark">Login Admin</h1>
            <p class="small text-secondary mt-1 mb-4">Masukkan kredensial untuk mengelola laporan</p>

            <form id="adminLoginForm" method="POST" action="{{ route('admin.login') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Username</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-user position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px;" required autofocus autocomplete="off">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">Kata Sandi</label>
                    <div class="position-relative">
                        <i class="fa-solid fa-lock position-absolute top-50 start-0 translate-middle-y text-secondary ms-3" style="font-size: 0.875rem;"></i>
                        <input type="password" name="password" placeholder="Masukkan kata sandi" class="input-field form-control py-3 rounded-3 border" style="font-size: 0.875rem; padding-left:44px; padding-right:44px;" required id="adminPassword" autocomplete="off">
                        <button type="button" onclick="togglePassword('adminPassword', this)" class="btn btn-link position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none pe-3">
                            <i class="fa-solid fa-eye" style="font-size: 0.875rem;"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit btn btn-primary w-100 py-3 fw-semibold rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <span>Login</span>
                </button>
            </form>

        </div>
    </main>

    <!-- Footer -->

    <!-- Server Alert Modal -->
    <div id="server-alert-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center" style="z-index: 1050; background-color: rgba(0,0,0,0.4); backdrop-filter: blur(4px);">
        <div class="bg-white rounded-4 p-4 shadow-lg mx-3" style="max-width: 28rem;">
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
    </div>

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hasError = {{ $errors->any() ? 'true' : 'false' }};
            
            if (hasError) {
                const errorMessage = {!! json_encode($errors->first()) !!};
                showServerAlert(errorMessage);
            }

            document.getElementById('server-alert-close').addEventListener('click', () => {
                document.getElementById('server-alert-modal').classList.add('d-none');
                document.getElementById('server-alert-modal').classList.remove('d-flex');
            });

            document.getElementById('server-alert-modal').addEventListener('click', (e) => {
                if (e.target === document.getElementById('server-alert-modal')) {
                    document.getElementById('server-alert-modal').classList.add('d-none');
                    document.getElementById('server-alert-modal').classList.remove('d-flex');
                }
            });
        });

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

        function showServerAlert(message) {
            const modal = document.getElementById('server-alert-modal');
            const msgEl = modal.querySelector('#server-alert-message');
            msgEl.textContent = message || 'Terjadi kesalahan saat login.';
            modal.classList.remove('d-none');
            modal.classList.add('d-flex');
        }
    </script>
</body>
</html>

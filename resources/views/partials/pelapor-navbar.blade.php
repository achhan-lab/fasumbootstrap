{{-- Pelapor Shared Navbar --}}
<nav class="navbar fixed-top bg-white border-bottom shadow-sm" style="backdrop-filter: blur(12px); background-color: rgba(255,255,255,0.88); z-index: 1040;">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2">
            <img src="{{ asset('brand/icon.jpeg') }}" alt="SIFASUM" class="rounded-3 object-fit-cover" width="32" height="32">
            <span class="fw-bold text-dark" style="font-size: 1.05rem;">SIFASUM</span>
        </a>

        <div class="position-relative">
            <button type="button" id="profile-menu-button" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:36px;height:36px;font-size:0.875rem;background:var(--primary)!important;border:none;" aria-haspopup="true" aria-expanded="false" aria-controls="profile-menu" title="Profil">
                <i class="fas fa-user"></i>
            </button>

            <div id="profile-menu" class="d-none position-absolute end-0 mt-2 bg-white rounded-4 shadow-lg border overflow-hidden" style="width: 18rem; z-index: 1050;" role="menu">
                <div class="p-3 text-white" style="background: linear-gradient(135deg, var(--primary), var(--primary-hover));">
                    <p class="fs-5 fw-semibold mb-0">{{ auth('pelapor')->user()->nama }}</p>
                    <p class="small mb-0" style="opacity:0.8;">{{ '@' . auth('pelapor')->user()->username }}</p>
                </div>
                <div class="p-2">
                    <a href="{{ route('pelapor.profile.edit') }}" class="d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-semibold text-dark text-decoration-none" style="transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f8f9fa'" onmouseout="this.style.backgroundColor='transparent'">
                        <span class="d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning" style="width:28px;height:28px;"><i class="fas fa-pen" style="font-size:0.75rem;"></i></span>
                        <span>Edit Profil</span>
                    </a>
                </div>
                <hr class="my-0">
                <div class="p-2">
                    <form id="logout-form" method="POST" action="{{ route('pelapor.logout') }}">
                        @csrf
                        <button type="button" onclick="document.getElementById('logout-form').submit()" class="d-flex w-100 align-items-center gap-3 rounded-3 px-3 py-2 small fw-semibold text-danger text-decoration-none border-0 bg-transparent text-start" style="transition: background 0.2s;" onmouseover="this.style.backgroundColor='#fef2f2'" onmouseout="this.style.backgroundColor='transparent'">
                            <span class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger" style="width:28px;height:28px;"><i class="fas fa-right-from-bracket" style="font-size:0.75rem;"></i></span>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('profile-menu-button');
    var menu = document.getElementById('profile-menu');
    if(btn && menu) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            menu.classList.toggle('d-none');
            btn.setAttribute('aria-expanded', menu.classList.contains('d-none') ? 'false' : 'true');
        });
        document.addEventListener('click', function(e) {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.add('d-none');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
</script>

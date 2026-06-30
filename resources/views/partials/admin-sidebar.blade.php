{{-- Admin Sidebar Navigation --}}
@php $cr = request()->route()->getName(); @endphp
<div class="sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('brand/icon.jpeg') }}" alt="SIFASUM">
        <span>SIFASUM</span>
    </div>

    {{-- Toggle Button --}}
    <div style="padding:8px 16px 0;">
        <button type="button" onclick="toggleSidebarCollapse()" class="sidebar-toggle-button d-none d-lg-flex" aria-label="Perkecil sidebar">
            <i class="fas fa-angles-left" id="sidebarToggleIcon" style="font-size:0.75rem;transition:transform 0.3s;"></i>
        </button>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-section-title">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $cr==='admin.dashboard'?'active':'' }}" title="Dashboard">
            <i class="fas fa-th-large"></i><span>Dashboard</span>
        </a>
        <a href="{{ route('admin.laporan.index') }}" class="sidebar-link {{ ($cr==='admin.laporan.index'||$cr==='admin.laporan.show')?'active':'' }}" title="Daftar Laporan">
            <i class="fas fa-file-alt"></i><span>Daftar Laporan</span>
        </a>
        <a href="{{ route('admin.laporan.maps') }}" class="sidebar-link {{ $cr==='admin.laporan.maps'?'active':'' }}" title="Peta Laporan">
            <i class="fas fa-map-marked-alt"></i><span>Peta Laporan</span>
        </a>
        <a href="{{ route('admin.charts') }}" class="sidebar-link {{ $cr==='admin.charts'?'active':'' }}" title="Grafik">
            <i class="fas fa-chart-bar"></i><span>Grafik</span>
        </a>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-section-title">Pengelolaan</div>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ str_starts_with($cr,'admin.users')?'active':'' }}" title="Pengguna">
            <i class="fas fa-users"></i><span>Pengguna</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="sidebar-link {{ $cr==='admin.settings'?'active':'' }}" title="Pengaturan">
            <i class="fas fa-cog"></i><span>Pengaturan</span>
        </a>
    </div>

    <div style="position:absolute;bottom:0;left:0;right:0;padding:16px;border-top:1px solid rgba(255,255,255,0.08);background:var(--adm-dark);">
        <a href="{{ route('admin.profile') }}" class="sidebar-footer-profile d-flex align-items-center gap-3 px-2 mb-2 text-decoration-none" style="border-radius:8px;transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='transparent'" title="Edit Profil">
            <div class="d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0" style="width:36px;height:36px;background:var(--adm-primary);">
                <i class="fas fa-user-shield small"></i>
            </div>
            <div class="overflow-hidden flex-grow-1">
                <p class="small fw-semibold text-white mb-0 text-truncate">{{ auth('admin')->user()->nama }}</p>
                <p class="mb-0" style="font-size:0.7rem;color:rgba(255,255,255,0.5);">Klik untuk edit profil</p>
            </div>
            <i class="sidebar-footer-icon fas fa-pen small" style="color:rgba(255,255,255,0.3);font-size:0.7rem;"></i>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="sidebar-link sidebar-footer-logout w-100 border-0 bg-transparent" style="color:rgba(255,255,255,0.5);" title="Logout">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </button>
        </form>
    </div>
</div>

<div id="confirm-action-modal" class="d-none position-fixed top-0 start-0 w-100 h-100 align-items-center justify-content-center p-3" style="z-index:1070; background-color:rgba(0,0,0,0.35); backdrop-filter:blur(4px); transition:opacity 0.2s; opacity:0;">
    <div class="bg-white rounded-4 shadow-lg p-4 text-center" style="max-width:26rem; width:100%; transform:scale(0.96); transition:transform 0.2s;">
        <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger mx-auto mb-3" style="width:56px;height:56px;">
            <i class="fas fa-exclamation-triangle fs-4"></i>
        </div>
        <h3 class="fs-5 fw-bold text-dark mb-2">Konfirmasi Hapus</h3>
        <p id="confirm-action-message" class="small text-secondary mb-4 lh-base">Tindakan ini tidak dapat dibatalkan.</p>
        <div class="d-flex gap-3">
            <button id="confirm-action-cancel" type="button" class="btn btn-light flex-fill py-2 rounded-3 border fw-semibold small text-secondary">Batal</button>
            <button id="confirm-action-confirm" type="button" class="btn btn-danger flex-fill py-2 rounded-3 fw-semibold small shadow-sm">Ya, Hapus</button>
        </div>
    </div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
function toggleSidebarCollapse() {
    // Don't collapse on mobile
    if (window.innerWidth < 992) return;
    var sidebar = document.getElementById('adminSidebar');
    var icon = document.getElementById('sidebarToggleIcon');
    sidebar.classList.toggle('collapsed');
    document.body.classList.toggle('sidebar-collapsed');
    var isCollapsed = sidebar.classList.contains('collapsed');
    icon.style.transform = isCollapsed ? 'rotate(180deg)' : 'rotate(0deg)';
    localStorage.setItem('sidebar-collapsed', isCollapsed ? '1' : '0');
}
// Restore state on load (desktop only)
(function() {
    if (window.innerWidth >= 992 && localStorage.getItem('sidebar-collapsed') === '1') {
        var sidebar = document.getElementById('adminSidebar');
        var icon = document.getElementById('sidebarToggleIcon');
        if (sidebar && icon) {
            sidebar.classList.add('collapsed');
            document.body.classList.add('sidebar-collapsed');
            icon.style.transform = 'rotate(180deg)';
        }
    }
})();
// Close mobile sidebar when a link is clicked
document.querySelectorAll('.sidebar-link, .sidebar-footer-profile, .sidebar-footer-logout').forEach(function(link) {
    link.addEventListener('click', function() {
        if (window.innerWidth < 992) {
            var sidebar = document.getElementById('adminSidebar');
            var overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
});

var confirmActionModal = document.getElementById('confirm-action-modal');
var confirmActionMessage = document.getElementById('confirm-action-message');
var confirmActionConfirm = document.getElementById('confirm-action-confirm');
var confirmActionCancel = document.getElementById('confirm-action-cancel');
var currentConfirmForm = null;

function openConfirmActionModal(form, message) {
    if (!confirmActionModal || !confirmActionMessage) return;
    currentConfirmForm = form;
    confirmActionMessage.textContent = message || 'Yakin melanjutkan tindakan ini?';
    confirmActionModal.classList.remove('d-none');
    requestAnimationFrame(function() {
        confirmActionModal.style.opacity = '1';
        confirmActionModal.querySelector('.bg-white').style.transform = 'scale(1)';
    });
}

function closeConfirmActionModal() {
    if (!confirmActionModal) return;
    confirmActionModal.style.opacity = '0';
    var content = confirmActionModal.querySelector('.bg-white');
    if (content) {
        content.style.transform = 'scale(0.96)';
    }
    setTimeout(function() {
        confirmActionModal.classList.add('d-none');
    }, 200);
    currentConfirmForm = null;
}

if (confirmActionCancel) {
    confirmActionCancel.addEventListener('click', closeConfirmActionModal);
}

if (confirmActionConfirm) {
    confirmActionConfirm.addEventListener('click', function() {
        if (currentConfirmForm) {
            currentConfirmForm.dataset.confirmed = '1';
            currentConfirmForm.submit();
        }
    });
}

if (confirmActionModal) {
    confirmActionModal.addEventListener('click', function(event) {
        if (event.target === confirmActionModal) {
            closeConfirmActionModal();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.confirm-action-form').forEach(function(form) {
        var message = form.dataset.confirmMessage || 'Yakin melanjutkan tindakan ini?';
        form.addEventListener('submit', function(event) {
            if (!form.dataset.confirmed) {
                event.preventDefault();
                openConfirmActionModal(form, message);
            }
        });
    });
});
</script>

{{-- Admin Top Navbar --}}
<div class="admin-navbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-link text-dark p-0 d-lg-none" onclick="toggleSidebar()" aria-label="Toggle sidebar" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-bars fs-5"></i>
        </button>
        @if(isset($pageTitle))
            <h1 class="fs-5 fw-bold mb-0 d-none d-md-block" style="color:var(--adm-dark);">{{ $pageTitle }}</h1>
        @endif
    </div>
    <div class="d-flex align-items-center gap-2">
        @if(isset($headerAction))
            {{ $headerAction }}
        @endif
    </div>
</div>
<script>
function toggleSidebar(){
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var isOpen = sidebar.classList.contains('show');

    if (isOpen) {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    } else {
        // Remove collapsed state on mobile so sidebar shows full width
        sidebar.classList.remove('collapsed');
        document.body.classList.remove('sidebar-collapsed');
        sidebar.classList.add('show');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}
// Close sidebar when overlay is clicked
document.addEventListener('DOMContentLoaded', function() {
    var overlay = document.getElementById('sidebarOverlay');
    if (overlay) {
        overlay.addEventListener('click', function() {
            var sidebar = document.getElementById('adminSidebar');
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        });
    }
});
</script>

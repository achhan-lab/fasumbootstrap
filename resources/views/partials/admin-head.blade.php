{{-- Admin Shared Head: Local Bootstrap (InApp) + CDN Fonts/Icons + CSS Variables + Layout Styles --}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
<style>
:root {
    --adm-primary:#E66239; --adm-primary-hover:#d4552e; --adm-primary-rgb:230,98,57; --adm-dark:#0F172A;
    --adm-green:#00C951; --adm-blue:#00B8DB; --adm-yellow:#F0B100; --adm-red:#FB2C36;
    --adm-sidebar-w:260px; --adm-navbar-h:60px;
}
*{box-sizing:border-box;}
body { font-family:'Poppins',system-ui,sans-serif; background:#F1F5F9; margin:0; }
html { scrollbar-gutter:stable; }
::-webkit-scrollbar { width:6px; }
::-webkit-scrollbar-track { background:transparent; }
::-webkit-scrollbar-thumb { background:#CBD5E1; border-radius:3px; }

/* Sidebar */
.sidebar {
    position:fixed; top:0; left:0; bottom:0; width:var(--adm-sidebar-w);
    background:var(--adm-dark); z-index:1060; overflow-y:auto; overflow-x:hidden;
    transition:width 0.3s ease;
}
.sidebar-brand { padding:20px 24px; display:flex; align-items:center; gap:10px; border-bottom:1px solid rgba(255,255,255,0.08); white-space:nowrap; }
.sidebar-brand img { width:32px; height:32px; border-radius:8px; object-fit:cover; flex-shrink:0; }
.sidebar-brand span { color:#fff; font-weight:700; font-size:1.05rem; transition:opacity 0.2s; }
.sidebar-section { padding:16px 16px 8px; }
.sidebar-section-title { font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:rgba(255,255,255,0.65); padding:0 8px; margin-bottom:8px; white-space:nowrap; transition:opacity 0.2s; }
.sidebar-link {
    display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:10px;
    color:rgba(255,255,255,0.9); font-size:0.85rem; font-weight:500; text-decoration:none;
    transition:all 0.2s ease; margin-bottom:2px; white-space:nowrap;
}
.sidebar-link i { width:20px; text-align:center; font-size:0.95rem; flex-shrink:0; }
.sidebar-link span { transition:opacity 0.2s; }
.sidebar-link:hover { color:#fff; background:rgba(255,255,255,0.16); }
.sidebar-link.active { color:#fff; background:rgba(255,255,255,0.18); box-shadow: inset 0 0 0 1px rgba(255,255,255,0.12); }

.sidebar-toggle-button {
    width:100%;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:10px;
    padding:8px 0;
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    color:rgba(255,255,255,0.75);
    transition:all 0.2s ease;
}
.sidebar-toggle-button:hover {
    background:rgba(255,255,255,0.16);
    color:#fff;
}
.sidebar-toggle-button:focus-visible {
    outline:2px solid rgba(255,255,255,0.9);
    outline-offset:2px;
}

/* Sidebar collapsed */
.sidebar.collapsed { width:64px; }
.sidebar.collapsed .sidebar-brand span,
.sidebar.collapsed .sidebar-section-title,
.sidebar.collapsed .sidebar-link span,
.sidebar.collapsed .sidebar-footer-text,
.sidebar.collapsed .sidebar-footer-icon { opacity:0; width:0; overflow:hidden; }
.sidebar.collapsed .sidebar-brand { padding:20px 16px; justify-content:center; }
.sidebar.collapsed .sidebar-section { padding:16px 8px 8px; }
.sidebar.collapsed .sidebar-link { justify-content:center; padding:10px; gap:0; }
.sidebar.collapsed .sidebar-footer-profile { justify-content:center; padding:8px; }
.sidebar.collapsed .sidebar-footer-profile .flex-grow-1 { display:none; }
.sidebar.collapsed .sidebar-footer-logout { justify-content:center; padding:8px 12px; }
.sidebar.collapsed .sidebar-footer-logout span { opacity:0; width:0; overflow:hidden; }

/* Navbar */
.admin-navbar {
    position:fixed; top:0; right:0; left:var(--adm-sidebar-w); height:var(--adm-navbar-h);
    background:rgba(255,255,255,0.92); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px);
    border-bottom:1px solid #E2E8F0; z-index:1050; display:flex; align-items:center;
    padding:0 24px; justify-content:space-between; transition:left 0.3s ease;
}
body.sidebar-collapsed .admin-navbar { left:64px; }
.admin-main {
    margin-left:var(--adm-sidebar-w); padding-top:calc(var(--adm-navbar-h) + 24px);
    padding-bottom:32px; padding-left:24px; padding-right:24px; min-height:100vh;
    transition:margin-left 0.3s ease;
}
body.sidebar-collapsed .admin-main { margin-left:64px; }

/* Cards */
.stat-card { background:#fff; border:1px solid #E2E8F0; border-radius:16px; transition:all 0.3s ease; }
.stat-card:hover { transform:translateY(-4px); box-shadow:0 12px 24px rgba(15,23,42,0.08); }
.card-panel { background:#fff; border:1px solid #E2E8F0; border-radius:16px; }

/* Animations */
.fade-in { animation:fadeIn 0.4s ease-out forwards; }
@keyframes fadeIn { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }

/* Mobile overlay */
.sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:1055; }

/* Responsive */
@media(max-width:991.98px) {
    .sidebar { transform:translateX(-100%); width:var(--adm-sidebar-w)!important; }
    .sidebar.show { transform:translateX(0); }
    .sidebar.collapsed { transform:translateX(-100%); }
    .sidebar-overlay.show { display:block; }
    .admin-navbar { left:0!important; }
    .admin-main { margin-left:0!important; }
}

/* Buttons */
.btn-primary-adm { background:var(--adm-primary)!important; color:#fff!important; border:none!important; font-weight:600; transition:all 0.2s; }
.btn-primary-adm:hover { background:var(--adm-primary-hover)!important; color:#fff!important; box-shadow:0 4px 12px rgba(230,98,57,0.25); transform:translateY(-1px); }

/* Breadcrumb */
.breadcrumb-admin { font-size:0.8rem; }
.breadcrumb-admin .breadcrumb-item a { color:var(--adm-primary); text-decoration:none; font-weight:500; }
.breadcrumb-admin .breadcrumb-item.active { color:#94A3B8; }

/* Hover border utility */
.hover-border { border:1px solid #E2E8F0; transition:border-color 0.2s, background-color 0.2s; }
.hover-border:hover { border-color:var(--adm-primary); }

/* Quick action items */
.quick-action-item {
    display:flex; align-items:center; gap:12px; padding:12px; border-radius:12px;
    text-decoration:none; border:1px solid #E2E8F0; transition:all 0.2s;
}
.quick-action-item:hover { border-color:var(--adm-primary); }

/* Recent report row */
.recent-report-row {
    display:flex; align-items:center; gap:12px; padding:12px; border-radius:12px;
    text-decoration:none; background:#F8FAFC; border:1px solid transparent; transition:all 0.2s;
}
.recent-report-row:hover { border-color:var(--adm-primary); background:#fff; }

/* Status radio buttons */
.status-radio-label {
    display:flex; align-items:center; padding:8px 12px; border-radius:12px; cursor:pointer;
    border:2px solid #dee2e6; transition:all 0.2s;
}
.status-radio-label:hover { border-color:var(--adm-primary); }
.status-radio-label.selected {
    border-color:var(--adm-primary); background:rgba(230,98,57,0.05);
}

/* Settings/profile link card */
.link-card {
    display:block; text-decoration:none; transition:all 0.2s; cursor:pointer;
}
.link-card:hover { border-color:var(--adm-primary); }

/* Flash message auto-dismiss */
.flash-dismiss { transition:opacity 0.4s ease; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss all flash alerts after 3 seconds
    document.querySelectorAll('.flash-dismiss').forEach(function(el) {
        setTimeout(function() {
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 400);
        }, 3000);
    });
});
</script>

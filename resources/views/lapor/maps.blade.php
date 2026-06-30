<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Peta Laporan - SIFASUM</title>

    <link href="{{ asset('vendor/inapp/css/main.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />

    <style>
        @include('partials.pelapor-variables')

        html, body { height:100%; height:100dvh; margin:0; overflow:hidden; }
        body { font-family:'Poppins',sans-serif; background:#F1F5F9; }

        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#CBD5E1; border-radius:3px; }

        .map-page { display:flex; flex-direction:column; height:100dvh; padding-top:60px; box-sizing:border-box; }

        .map-list-wrap { flex:1; display:flex; min-height:0; overflow:hidden; position:relative; }
        .map-panel { flex:1; position:relative; min-height:0; }
        #map { width:100%; height:100%; z-index:1; }
        .leaflet-control-attribution { display:none!important; }
        .leaflet-control-zoom { border:none!important; box-shadow:0 2px 8px rgba(0,0,0,0.12)!important; border-radius:10px!important; overflow:hidden; }
        .leaflet-control-zoom a { width:36px!important; height:36px!important; line-height:36px!important; font-size:18px!important; }
        .leaflet-bottom.leaflet-left { bottom:16px; left:16px; }

        /* Floating filters (mobile) */
        .map-filters-float {
            display:none; position:absolute; top:12px; left:12px; right:12px; z-index:400;
            overflow-x:auto; gap:6px; padding-bottom:4px; -webkit-overflow-scrolling:touch;
            scrollbar-width:none;
        }
        .map-filters-float::-webkit-scrollbar { display:none; }
        .map-filters-float .filter-pill { flex-shrink:0; backdrop-filter:blur(8px); background:rgba(255,255,255,0.92); box-shadow:0 2px 8px rgba(0,0,0,0.08); }

        .fab-locate {
            display:none; position:absolute; right:16px; z-index:400;
            width:44px; height:44px; border-radius:50%; border:none;
            background:#fff; color:var(--primary); font-size:1rem;
            box-shadow:0 4px 14px rgba(0,0,0,0.15); cursor:pointer;
            align-items:center; justify-content:center; transition:transform 0.2s, box-shadow 0.2s;
        }
        .fab-locate:active { transform:scale(0.93); }

        .list-panel { width:360px; border-left:1px solid #E2E8F0; background:#fff; display:flex; flex-direction:column; overflow:hidden; flex-shrink:0; transition:width 0.3s ease; }
        .list-panel.collapsed { width:52px; }
        .list-panel.collapsed .list-header-text,
        .list-panel.collapsed .search-box,
        .list-panel.collapsed .filter-pills,
        .list-panel.collapsed .list-scroll,
        .list-panel.collapsed .sheet-handle { display:none; }

        .sheet-handle { display:none; padding:10px 0 6px; cursor:grab; flex-shrink:0; touch-action:none; }
        .sheet-handle::before { content:''; display:block; width:40px; height:4px; background:#CBD5E1; border-radius:2px; margin:0 auto; }

        .list-header { padding:12px 14px; border-bottom:1px solid #F1F5F9; flex-shrink:0; display:flex; align-items:center; gap:8px; }
        .toggle-panel { border:none; background:rgba(var(--primary-rgb),0.08); color:var(--primary); border-radius:8px; width:32px; height:32px; cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:background 0.2s; }
        .toggle-panel:hover { background:rgba(var(--primary-rgb),0.15); }

        .search-box { position:relative; padding:10px 14px; border-bottom:1px solid #F1F5F9; flex-shrink:0; }
        .search-box input { font-size:16px; padding:10px 12px 10px 38px; border:1.5px solid #E2E8F0; border-radius:10px; width:100%; transition:border-color 0.2s; }
        .search-box input:focus { outline:none; border-color:var(--primary); }
        .search-box i { position:absolute; left:26px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:0.8rem; }

        .filter-pills { padding:8px 14px; border-bottom:1px solid #F1F5F9; flex-shrink:0; display:flex; gap:5px; flex-wrap:wrap; }
        .filter-pill { border:1.5px solid #E2E8F0; border-radius:16px; padding:6px 12px; font-size:0.72rem; font-weight:600; background:#fff; color:#64748B; cursor:pointer; transition:all 0.15s; white-space:nowrap; display:inline-flex; align-items:center; gap:4px; min-height:32px; }
        .filter-pill:hover { border-color:var(--primary); color:var(--primary); }
        .filter-pill.active { background:var(--primary); color:#fff; border-color:var(--primary); }
        .filter-pill .count { background:rgba(0,0,0,0.08); border-radius:8px; padding:0 5px; font-size:0.6rem; }
        .filter-pill.active .count { background:rgba(255,255,255,0.25); }

        .list-scroll { flex:1; overflow-y:auto; padding:10px 14px; min-height:0; -webkit-overflow-scrolling:touch; }

        .report-item { border:1px solid #E2E8F0; border-radius:12px; padding:12px; margin-bottom:8px; cursor:pointer; transition:all 0.2s; background:#fff; }
        .report-item:hover { border-color:var(--primary); box-shadow:0 2px 8px rgba(var(--primary-rgb),0.1); }
        .report-item.selected { border-color:var(--primary); box-shadow:0 0 0 2px rgba(var(--primary-rgb),0.2); }

        .report-meta { display:flex; flex-wrap:wrap; align-items:center; gap:8px; font-size:0.7rem; color:#94A3B8; }
        .report-actions { display:flex; align-items:center; gap:6px; flex-shrink:0; }
        .report-actions .btn-detail { min-height:36px; padding:0 14px; font-size:0.75rem; }

        .map-pin { width:14px; height:14px; background:var(--pin-color); border:2.5px solid #fff; border-radius:50%; box-shadow:0 2px 6px rgba(0,0,0,0.35); transition:transform 0.2s; }
        .map-pin.selected { transform:scale(1.4); box-shadow:0 0 0 4px rgba(var(--primary-rgb),0.35), 0 2px 6px rgba(0,0,0,0.35); }

        .map-popup .popup-title { margin:0 0 6px; font-weight:700; font-size:14px; color:#0F172A; }
        .map-popup .popup-badge { display:inline-block; padding:3px 10px; border-radius:10px; font-size:11px; font-weight:600; }
        .map-popup .popup-link { display:block; margin-top:10px; padding:10px; text-align:center; background:var(--primary); color:#fff!important; font-weight:600; text-decoration:none; border-radius:10px; font-size:13px; }

        @media(max-width:991.98px) {
            .map-filters-float { display:flex; }
            .fab-locate { display:flex; bottom:calc(150px + env(safe-area-inset-bottom, 0px)); }

            .map-list-wrap { flex-direction:column; }
            .map-panel { flex:1; width:100%; }

            .list-panel {
                position:fixed; bottom:0; left:0; right:0; width:100%!important;
                max-height:88dvh; border-left:none; border-radius:16px 16px 0 0;
                box-shadow:0 -8px 30px rgba(0,0,0,0.12); z-index:600;
                transition:transform 0.35s cubic-bezier(0.32,0.72,0,1);
                padding-bottom:env(safe-area-inset-bottom, 0px);
            }
            .list-panel.collapsed { width:100%!important; }
            .list-panel.collapsed .list-header-text,
            .list-panel.collapsed .search-box,
            .list-panel.collapsed .filter-pills,
            .list-panel.collapsed .list-scroll,
            .list-panel.collapsed .sheet-handle { display:block; }

            .list-panel.sheet-peek  { transform:translateY(calc(100% - 130px)); }
            .list-panel.sheet-half  { transform:translateY(calc(100% - 52dvh)); }
            .list-panel.sheet-full  { transform:translateY(calc(100% - 82dvh)); }

            .sheet-handle { display:block; }
            .toggle-panel { display:none; }
            .list-panel .filter-pills { display:none; }

            .map-pin { width:20px; height:20px; border-width:3px; }

            .report-item { padding:14px; }
            .report-item .report-bottom { flex-direction:column; align-items:stretch!important; gap:10px; }
            .report-actions { justify-content:flex-end; }
            .report-actions .btn-loc { width:36px; height:36px; }
            .leaflet-bottom.leaflet-left { bottom:calc(150px + env(safe-area-inset-bottom, 0px)); }
        }
    </style>
</head>
<body>

    @include('partials.pelapor-navbar')

    <div class="map-page">
        <div class="map-list-wrap" id="mapListWrap">
            <div class="map-panel">
                <div id="map"></div>

                <div class="map-filters-float" id="mapFiltersFloat">
                    <button class="filter-pill active" data-status="all">
                        <i class="fas fa-layer-group" style="font-size:0.6rem;"></i>Semua
                        <span class="count">{{ count($laporans) }}</span>
                    </button>
                    <button class="filter-pill" data-status="menunggu">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#F0B100;"></span>Menunggu
                        <span class="count">{{ $laporans->where('status','menunggu')->count() }}</span>
                    </button>
                    <button class="filter-pill" data-status="diproses">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#00B8DB;"></span>Diproses
                        <span class="count">{{ $laporans->where('status','diproses')->count() }}</span>
                    </button>
                    <button class="filter-pill" data-status="selesai">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#00C951;"></span>Selesai
                        <span class="count">{{ $laporans->where('status','selesai')->count() }}</span>
                    </button>
                </div>

                <button type="button" class="fab-locate" id="fabLocate" title="Lokasi saya" aria-label="Lokasi saya">
                    <i class="fas fa-location-crosshairs"></i>
                </button>
            </div>

            <div class="list-panel sheet-peek" id="listPanel">
                <div class="sheet-handle" id="sheetHandle"></div>

                <div class="list-header">
                    <button type="button" class="toggle-panel" id="toggleBtn" onclick="toggleListPanel()" title="Sembunyikan panel">
                        <i class="fas fa-angles-right" id="toggleIcon"></i>
                    </button>
                    <span class="list-header-text small fw-bold text-dark">
                        <span id="visible-count">{{ count($laporans) }}</span> Laporan
                    </span>
                </div>

                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari laporan..." autocomplete="off">
                </div>

                <div class="filter-pills">
                    <button class="filter-pill active" data-status="all">
                        <i class="fas fa-layer-group" style="font-size:0.6rem;"></i>Semua
                        <span class="count">{{ count($laporans) }}</span>
                    </button>
                    <button class="filter-pill" data-status="menunggu">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#F0B100;"></span>Menunggu
                        <span class="count">{{ $laporans->where('status','menunggu')->count() }}</span>
                    </button>
                    <button class="filter-pill" data-status="diproses">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#00B8DB;"></span>Diproses
                        <span class="count">{{ $laporans->where('status','diproses')->count() }}</span>
                    </button>
                    <button class="filter-pill" data-status="selesai">
                        <span class="d-inline-block rounded-circle" style="width:6px;height:6px;background:#00C951;"></span>Selesai
                        <span class="count">{{ $laporans->where('status','selesai')->count() }}</span>
                    </button>
                </div>

                <div class="list-scroll" id="listScroll">
                    @forelse($laporans as $laporan)
                        <div class="report-item" data-status="{{ $laporan->status }}" data-laporan-id="{{ $laporan->id }}" data-search="{{ strtolower($laporan->kategori->nama . ' ' . $laporan->deskripsi . ' ' . ($laporan->pengguna->nama ?? '')) }}">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0 item-seq" style="width:28px;height:28px;background:rgba(var(--primary-rgb),0.1);color:var(--primary);font-size:0.75rem;">{{ $loop->iteration }}</span>
                                    <h4 class="fw-semibold text-dark small text-truncate mb-0">{{ $laporan->kategori->nama }}</h4>
                                </div>
                                <span class="badge rounded-pill px-2 py-1 flex-shrink-0 fw-semibold
                                    @if($laporan->status==='menunggu') bg-warning bg-opacity-10 text-warning border border-warning
                                    @elseif($laporan->status==='diproses') bg-info bg-opacity-10 text-info border border-info
                                    @elseif($laporan->status==='selesai') bg-success bg-opacity-10 text-success border border-success
                                    @else bg-light text-secondary border @endif" style="font-size:0.6rem;">
                                    {{ ucfirst($laporan->status) }}
                                </span>
                            </div>
                            <p class="small text-secondary mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;font-size:0.75rem;">{{ $laporan->deskripsi }}</p>

                            <div class="d-flex align-items-center justify-content-between report-bottom">
                                <div class="report-meta">
                                    <span><i class="fas fa-user me-1"></i>{{ $laporan->pengguna->nama ?? 'Anonim' }}</span>
                                    <span><i class="fas fa-clock me-1"></i>{{ $laporan->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="report-actions">
                                    @if($laporan->lokasi_lat && $laporan->lokasi_lng)
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $laporan->lokasi_lat }},{{ $laporan->lokasi_lng }}" target="_blank" rel="noopener" class="btn btn-sm rounded-circle d-inline-flex align-items-center justify-content-center btn-loc" style="background:rgba(0,201,81,0.1);color:#00C951;border:none;" title="Google Maps" onclick="event.stopPropagation();">
                                            <i class="fas fa-location-dot" style="font-size:0.7rem;"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('lapor.show', $laporan) }}" class="btn btn-sm rounded-pill d-inline-flex align-items-center gap-1 text-white btn-detail" style="background:var(--primary);border:none;" onclick="event.stopPropagation();">
                                        Detail <i class="fas fa-arrow-right" style="font-size:0.65rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-secondary">
                            <i class="fas fa-inbox fs-3 mb-2 d-block" style="color:#CBD5E1;"></i>
                            <p class="small">Belum ada laporan</p>
                        </div>
                    @endforelse

                    <div id="empty-state" style="display:none" class="flex-column align-items-center justify-content-center py-5 text-secondary">
                        <div class="d-flex align-items-center justify-content-center rounded-circle mx-auto mb-3" style="width:64px;height:64px;background:rgba(230,98,57,0.08);">
                            <i class="fas fa-search" style="font-size:1.5rem;color:#CBD5E1;"></i>
                        </div>
                        <p class="small fw-semibold text-dark mb-1">Tidak ada hasil</p>
                        <p class="small text-secondary mb-0">Coba ubah filter atau kata pencarian.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/inapp/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        const laporans = @json($laporans);
        const statusColors = { menunggu:'#F0B100', diproses:'#00B8DB', selesai:'#00C951' };
        const isMobile = () => window.innerWidth < 992;
        let map, markers = {}, activeFilter = 'all', searchQuery = '', selectedId = null;
        let sheetState = 'peek', sheetDragging = false;

        function pinSize() { return isMobile() ? 22 : 18; }

        function makePinIcon(color, selected) {
            const s = pinSize();
            return L.divIcon({
                className: '',
                html: `<div class="map-pin${selected ? ' selected' : ''}" style="--pin-color:${color}"></div>`,
                iconSize: [s, s],
                iconAnchor: [s / 2, s / 2],
                popupAnchor: [0, -(s / 2 + 4)]
            });
        }

        function highlightMarker(id) {
            selectedId = id;
            Object.entries(markers).forEach(([laporanId, marker]) => {
                const color = statusColors[marker._status] || '#94A3B8';
                marker.setIcon(makePinIcon(color, laporanId === String(id)));
            });
        }

        function buildPopup(laporan, statusColor) {
            const status = laporan.status.charAt(0).toUpperCase() + laporan.status.slice(1);
            return `<div class="map-popup" style="min-width:180px;font-family:Poppins,sans-serif;">
                <h4 class="popup-title">${laporan.kategori.nama}</h4>
                <span class="popup-badge" style="color:${statusColor};background:${statusColor}15;border:1px solid ${statusColor}40;">${status}</span>
                <a href="/lapor/${laporan.id}" class="popup-link">Lihat Detail</a>
            </div>`;
        }

        function setSheetState(state) {
            const panel = document.getElementById('listPanel');
            if (!isMobile()) return;
            sheetState = state;
            panel.classList.remove('sheet-peek', 'sheet-half', 'sheet-full');
            panel.classList.add('sheet-' + state);
            setTimeout(() => map && map.invalidateSize(), 350);
        }

        function cycleSheetState() {
            if (sheetState === 'peek') setSheetState('half');
            else if (sheetState === 'half') setSheetState('full');
            else setSheetState('peek');
        }

        function initSheetDrag() {
            const panel = document.getElementById('listPanel');
            const handle = document.getElementById('sheetHandle');
            let startY = 0, startOffset = 0, currentOffset = 0;

            function getOffsetForState(state) {
                const h = window.innerHeight;
                if (state === 'peek') return h - 130;
                if (state === 'half') return h * 0.48;
                return h * 0.18;
            }

            function nearestState(offset) {
                const h = window.innerHeight;
                const peek = h - 130, half = h * 0.48, full = h * 0.18;
                const dist = (a, b) => Math.abs(a - b);
                const dPeek = dist(offset, peek), dHalf = dist(offset, half), dFull = dist(offset, full);
                if (dPeek <= dHalf && dPeek <= dFull) return 'peek';
                if (dHalf <= dFull) return 'half';
                return 'full';
            }

            handle.addEventListener('click', () => {
                if (!sheetDragging) cycleSheetState();
            });

            handle.addEventListener('touchstart', e => {
                sheetDragging = false;
                startY = e.touches[0].clientY;
                startOffset = getOffsetForState(sheetState);
                panel.style.transition = 'none';
            }, { passive: true });

            handle.addEventListener('touchmove', e => {
                const dy = e.touches[0].clientY - startY;
                if (Math.abs(dy) > 5) sheetDragging = true;
                currentOffset = Math.max(window.innerHeight * 0.1, Math.min(window.innerHeight - 80, startOffset + dy));
                panel.style.transform = `translateY(${currentOffset}px)`;
            }, { passive: true });

            handle.addEventListener('touchend', () => {
                panel.style.transition = '';
                if (sheetDragging) {
                    setSheetState(nearestState(currentOffset));
                }
                setTimeout(() => { sheetDragging = false; }, 50);
            });
        }

        function toggleListPanel() {
            const panel = document.getElementById('listPanel');
            const icon = document.getElementById('toggleIcon');
            panel.classList.toggle('collapsed');
            icon.className = panel.classList.contains('collapsed') ? 'fas fa-angles-left' : 'fas fa-angles-right';
            setTimeout(() => map.invalidateSize(), 350);
        }

        document.addEventListener('DOMContentLoaded', function() {
            map = L.map('map', { zoomControl: false }).setView([-6.2088, 106.8456], 12);
            L.control.zoom({ position: 'bottomleft' }).addTo(map);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap', maxZoom: 19
            }).addTo(map);

            laporans.forEach(laporan => {
                const lat = parseFloat(laporan.lokasi_lat), lng = parseFloat(laporan.lokasi_lng);
                if (!lat || !lng) return;

                const statusColor = statusColors[laporan.status] || '#94A3B8';
                const marker = L.marker([lat, lng], { icon: makePinIcon(statusColor, false) })
                    .bindPopup(buildPopup(laporan, statusColor))
                    .addTo(map);
                marker._status = laporan.status;
                marker._searchText = (laporan.kategori.nama + ' ' + laporan.deskripsi + ' ' + (laporan.pengguna ? laporan.pengguna.nama : '')).toLowerCase();
                markers[laporan.id] = marker;
            });

            const filterBtns = document.querySelectorAll('.filter-pill');
            const cards = document.querySelectorAll('.report-item');
            const searchInput = document.getElementById('searchInput');

            function setActiveButton(status) {
                filterBtns.forEach(btn => btn.classList.toggle('active', btn.dataset.status === status));
            }

            function applyFilters() {
                const visibleMarkers = [];
                let visibleCount = 0;

                cards.forEach(card => {
                    const statusMatch = activeFilter === 'all' || card.dataset.status === activeFilter;
                    const searchMatch = !searchQuery || card.dataset.search.includes(searchQuery);
                    const show = statusMatch && searchMatch;
                    card.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                Object.values(markers).forEach(marker => {
                    const statusMatch = activeFilter === 'all' || marker._status === activeFilter;
                    const searchMatch = !searchQuery || marker._searchText.includes(searchQuery);
                    const show = statusMatch && searchMatch;
                    if (show) {
                        if (!map.hasLayer(marker)) marker.addTo(map);
                        visibleMarkers.push(marker);
                    } else if (map.hasLayer(marker)) {
                        map.removeLayer(marker);
                    }
                });

                if (visibleMarkers.length === 1) {
                    map.setView(visibleMarkers[0].getLatLng(), 15);
                } else if (visibleMarkers.length > 1) {
                    map.fitBounds(L.featureGroup(visibleMarkers).getBounds().pad(0.2), { maxZoom: 14 });
                }

                let seq = 1;
                cards.forEach(card => {
                    if (card.style.display !== 'none') {
                        const badge = card.querySelector('.item-seq');
                        if (badge) badge.textContent = seq++;
                    }
                });

                document.getElementById('empty-state').style.display = visibleCount === 0 ? 'flex' : 'none';
                document.getElementById('visible-count').textContent = visibleCount;

                if (selectedId && (!markers[selectedId] || !map.hasLayer(markers[selectedId]))) {
                    selectedId = null;
                    Object.values(markers).forEach(m => m.setIcon(makePinIcon(statusColors[m._status] || '#94A3B8', false)));
                }
            }

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    activeFilter = btn.dataset.status;
                    setActiveButton(activeFilter);
                    applyFilters();
                });
            });

            searchInput.addEventListener('input', function() {
                searchQuery = this.value.toLowerCase().trim();
                applyFilters();
            });

            searchInput.addEventListener('focus', () => {
                if (isMobile()) setSheetState('full');
            });

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const id = card.dataset.laporanId;
                    const marker = markers[id];
                    if (marker) {
                        map.setView(marker.getLatLng(), 16, { animate: true, duration: 0.8 });
                        marker.openPopup();
                        cards.forEach(c => c.classList.remove('selected'));
                        card.classList.add('selected');
                        highlightMarker(id);
                        if (isMobile()) setSheetState('peek');
                    }
                });
            });

            document.getElementById('fabLocate').addEventListener('click', function() {
                if (!navigator.geolocation) return;
                this.disabled = true;
                navigator.geolocation.getCurrentPosition(
                    pos => {
                        map.setView([pos.coords.latitude, pos.coords.longitude], 15, { animate: true });
                        this.disabled = false;
                    },
                    () => { this.disabled = false; },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            });

            if (isMobile()) initSheetDrag();

            window.addEventListener('resize', () => {
                map.invalidateSize();
                if (!isMobile()) {
                    document.getElementById('listPanel').classList.remove('sheet-peek', 'sheet-half', 'sheet-full');
                } else if (!document.getElementById('listPanel').classList.contains('sheet-' + sheetState)) {
                    setSheetState(sheetState);
                }
            });

            applyFilters();
            setTimeout(() => map.invalidateSize(), 200);
        });
    </script>
</body>
</html>

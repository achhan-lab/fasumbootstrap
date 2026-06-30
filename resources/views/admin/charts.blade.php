<!DOCTYPE html>
<html lang="id">
<head>
    <title>Grafik Laporan - Admin SIFASUM</title>
    @include('partials.admin-head')
</head>
<body>
    @php $pageTitle = 'Grafik Laporan'; @endphp
    @include('partials.admin-sidebar')
    @include('partials.admin-navbar')

    <div class="admin-main">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-admin mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Grafik</li>
            </ol>
        </nav>

        {{-- Filters --}}
        <div class="card-panel p-4 mb-4 fade-in">
            <form method="GET" action="{{ route('admin.charts') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-sm-4">
                        <label class="small fw-semibold text-dark mb-1">Kategori</label>
                        <select name="kategori" class="form-select rounded-3">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ (string)$kat->id===(string)$kategoriFilter?'selected':'' }}>{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <label class="small fw-semibold text-dark mb-1">Dari</label>
                        <input type="date" name="date_from" value="{{ $dateFrom ?? '' }}" class="form-control rounded-3">
                    </div>
                    <div class="col-sm-3">
                        <label class="small fw-semibold text-dark mb-1">Sampai</label>
                        <input type="date" name="date_to" value="{{ $dateTo ?? '' }}" class="form-control rounded-3">
                    </div>
                    <div class="col-sm-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary-adm rounded-pill px-3 py-2 small flex-fill">Terapkan</button>
                        <a href="{{ route('admin.charts') }}" class="btn btn-light rounded-pill px-3 py-2 small text-secondary"><i class="fas fa-redo"></i></a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Summary Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg fade-in"><div class="stat-card p-3"><div class="d-flex align-items-center gap-2"><div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(230,98,57,0.1);"><i class="fas fa-file-alt" style="color:var(--adm-primary);font-size:0.8rem;"></i></div><div><p class="small text-secondary mb-0" style="font-size:0.7rem;">Total</p><p class="fw-bold text-dark mb-0">{{ ($menunggu??0)+($diproses??0)+($selesai??0)+($ditolak??0) }}</p></div></div></div></div>
            <div class="col-6 col-lg fade-in"><div class="stat-card p-3"><div class="d-flex align-items-center gap-2"><div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(240,177,0,0.1);"><i class="fas fa-hourglass-end" style="color:var(--adm-yellow);font-size:0.8rem;"></i></div><div><p class="small text-secondary mb-0" style="font-size:0.7rem;">Menunggu</p><p class="fw-bold mb-0" style="color:var(--adm-yellow);">{{ $menunggu??0 }}</p></div></div></div></div>
            <div class="col-6 col-lg fade-in"><div class="stat-card p-3"><div class="d-flex align-items-center gap-2"><div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(0,184,219,0.1);"><i class="fas fa-spinner" style="color:var(--adm-blue);font-size:0.8rem;"></i></div><div><p class="small text-secondary mb-0" style="font-size:0.7rem;">Diproses</p><p class="fw-bold mb-0" style="color:var(--adm-blue);">{{ $diproses??0 }}</p></div></div></div></div>
            <div class="col-6 col-lg fade-in"><div class="stat-card p-3"><div class="d-flex align-items-center gap-2"><div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(0,201,81,0.1);"><i class="fas fa-check-circle" style="color:var(--adm-green);font-size:0.8rem;"></i></div><div><p class="small text-secondary mb-0" style="font-size:0.7rem;">Selesai</p><p class="fw-bold mb-0" style="color:var(--adm-green);">{{ $selesai??0 }}</p></div></div></div></div>
            <div class="col-6 col-lg fade-in"><div class="stat-card p-3"><div class="d-flex align-items-center gap-2"><div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:rgba(251,44,54,0.1);"><i class="fas fa-times-circle" style="color:var(--adm-red);font-size:0.8rem;"></i></div><div><p class="small text-secondary mb-0" style="font-size:0.7rem;">Ditolak</p><p class="fw-bold mb-0" style="color:var(--adm-red);">{{ $ditolak??0 }}</p></div></div></div></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card-panel p-4 fade-in" style="animation-delay:0.1s">
                    <h3 class="fw-bold mb-3" style="color:var(--adm-dark);">Distribusi Status</h3>
                    <div style="height:280px;"><canvas id="status-chart"></canvas></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-panel p-4 fade-in" style="animation-delay:0.2s">
                    <h3 class="fw-bold mb-3" style="color:var(--adm-dark);">Tren 6 Bulan</h3>
                    <div style="height:280px;"><canvas id="trend-chart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var sc = document.getElementById('status-chart');
            if(sc && window.Chart){
                new Chart(sc,{type:'doughnut',data:{labels:['Menunggu','Diproses','Selesai','Ditolak'],datasets:[{data:[{{ $menunggu??0 }},{{ $diproses??0 }},{{ $selesai??0 }},{{ $ditolak??0 }}],backgroundColor:['#F0B100','#00B8DB','#00C951','#FB2C36'],borderColor:'#fff',borderWidth:3}]},options:{maintainAspectRatio:false,responsive:true,cutout:'65%',plugins:{legend:{position:'bottom',labels:{usePointStyle:true,padding:16,font:{family:'Poppins'}}}}}});
            }
            var tc = document.getElementById('trend-chart');
            if(tc && window.Chart){
                new Chart(tc,{type:'bar',data:{labels:@json($monthlyLabels??[]),datasets:[{label:'Laporan',data:@json($monthlyValues??[]),backgroundColor:'var(--adm-primary)',borderRadius:8}]},options:{maintainAspectRatio:false,responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{font:{family:'Poppins'}}},x:{ticks:{font:{family:'Poppins'}}}}}});
            }
        });
    </script>
</body>
</html>

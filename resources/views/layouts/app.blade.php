@extends('dashboard')

@section('title', 'Dashboard')
<link href="/css/views.css" rel="stylesheet" />
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/css/home.css" />
<style>
  .amounts2{
    font-family:'IBM Plex Mono',monospace;
    font-weight:700;
    font-size:clamp(26px, 6vw, 38px);
    color:var(--ink);
    letter-spacing:.5px;
    margin-bottom:26px;
    white-space:nowrap;
    overflow-x:auto;
  }
  /* state kosong: text biasa, tdk nowrap, tdk monospace */
  .amounts2--empty{
    font-family:'Inter',sans-serif;
    font-weight:600;
    font-size:16px;
    color:var(--muted);
    margin-bottom:26px;
    white-space:normal;
    overflow-x:visible;
  }
</style>

@section('Home')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Dashboard</h1>
                    </div>
                </main>
            </div>
@if (Auth::guard('admin')->check() || Auth::guard('petugas')->check())
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        Saldo Tiap Jurusan
                                    </div>
                                    <div class="card-body"><canvas id="myBarChart" width="100%" height="50"></canvas></div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-pie me-1"></i>
                                        Trasaksi Terbanyak Tiap Jurusan
                                    </div>
                                    <div class="card-body"><canvas id="myPieChart" width="100%" height="50"></canvas></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>

<script>
  window.chartLabels = {!! json_encode($perlab) !!};
  window.chartValues = {!! json_encode($perval) !!};
  window.pieLab = {!! json_encode($pielab) !!};
  window.pieVal = {!! json_encode($pieval) !!};
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>

<script src="/js/page.js"></script>
<script src="/js/data.js"></script>

@elseif (Auth::guard('nasabah')->check())

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4" > 
            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <span style="color: #000000;">
                              <i class="fas fa-money-bill-wave"></i>
                            </span>
                            Total Saldo
                        </div>
                        <div class="card-body">
                            @forelse ($rekening as $r)
                                  <div class="amounts2">Rp {{ number_format($r->saldo, 0, ',', '.') }}</div>
                            @empty
                                  <p class="amounts2--empty">Rekening belum aktif. Hubungi petugas untuk dibuatkan rekening.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main> 
</div>
    <script src="/js/data.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

@endif

@endsection

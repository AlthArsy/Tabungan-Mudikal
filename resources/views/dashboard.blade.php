<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="icon" type="image/x-icon" href="/img/iconlogo.ico">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/css/home.css" />
</head>
<body data-page="@yield('active_page', 'dashboard')"  >
  
  <div class="app">
    <div class="sidebar-overlay" data-sidebar-overlay></div>
    <aside class="ns-sidebar" data-sidebar>
        <div class="ns-sidebar-header">
        <div class="sidebar__header-bg" aria-hidden="true"></div>
          @if (Auth::guard('admin')->check())
            <span class="ns-name">{{Auth::guard('admin')->user()->username ?? '-'}}</span>
            <span class="ns-role">Super Admin</span>
          @elseif (Auth::guard('petugas')->check())
            <span class="ns-name">{{Auth::guard('petugas')->user()->nama ?? '-'}}</span>
            <span class="ns-role">Petugas</span>
          @elseif (Auth::guard('nasabah')->check())
            <span class="ns-name">{{Auth::guard('nasabah')->user()->siswa->nama ?? '-'}}</span>
            <span class="ns-role">Nasabah</span>
          @endif
        </div>
      
<nav class="ns-nav-body">
    <div class="ns-section-title">NAVIGASI UTAMA</div>

  @if (Auth::guard('admin')->check())
    <a href="{{ route('dashboard') }}" class="ns-menu-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-table-columns"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('data.data_siswa') }}" class="ns-menu-item {{ request()->routeIs('data.data_siswa') ? 'is-active' : '' }}">
        <i class="fa-solid fa-user-graduate"></i>
        <span>Management Siswa</span>
    </a>

    <a href="{{ route('data.data_rekening') }}" class="ns-menu-item {{ request()->routeIs('data.data_rekening') ? 'is-active' : '' }}">
        <i class="fa-solid fa-credit-card"></i>
        <span>Data Rekening</span>
    </a>

    <a href="{{ route('data.data_petugas') }}" class="ns-menu-item {{ request()->routeIs('data.data_petugas') ? 'is-active' : '' }}">
        <i class="fa-solid fa-users"></i>
        <span>Management Petugas</span>
    </a>

    <a href="{{ route('data.data_transaksi') }}" class="ns-menu-item {{ request()->routeIs('data.data_transaksi') ? 'is-active' : '' }}">
        <i class="fa-solid fa-history"></i>
        <span>Riwayat Transaksi</span>
    </a>


  @elseif (Auth::guard('petugas')->check())
    <a href="{{ route('dashboard') }}" class="ns-menu-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-table-columns"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('data.data_transaksi') }}" class="ns-menu-item {{ request()->routeIs('data.data_transaksi') ? 'is-active' : '' }}">
        <i class="fa-solid fa-history"></i>
        <span>Riwayat Transaksi</span>
    </a>

  @elseif (Auth::guard('nasabah')->check())
    <a href="{{ route('dashboard') }}" class="ns-menu-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-table-columns"></i>
        <span>Dashboard</span>
    </a>
    
    <a href="{{ route('nasabah.riwayat') }}" class="ns-menu-item {{ request()->routeIs('nasabah.riwayat') ? 'is-active' : '' }}">
        <i class="fa-solid fa-history"></i>
        <span>Riwayat Transaksi</span>
    </a>
  @endif
</nav>
      
        <div class="ns-sidebar-footer">
            <p class="ns-copyright">© 2026 Dev : ExpoCode</p>
            <p class="ns-version">Version: 26.7</p>
        </div>
    </aside>

    
    <!-- ============ MAIN ============ -->
    <main class="main">
      <div class="topnav">
        <button class="icon-btn" type="button" data-menu-toggle aria-label="Buka/tutup menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <span class="topnav__title">@yield('title')</span>
        <div class="topnav__actions">

      {{-- super admin --}}
        @if (Auth::guard('admin')->check())
        {{-- <form method="POST" action="#" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Keluar akun" href="#">
            <i class="fa-regular fa-bell"></i>
          </button>
        </form> --}}
        <form method="POST" action="{{ route('admin.logout') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Keluar akun" href="{{ route('admin.logout') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
          </button>
        </form>
        <form method="GET" action="{{ route('admin.profil') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Profil akun"  href="{{ route('admin.profil') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9" />
              <circle cx="12" cy="10" r="3" />
              <path d="M6.5 19c1-2.5 3.2-4 5.5-4s4.5 1.5 5.5 4" />
            </svg>
          </button>
        </form>

      {{-- Petugas --}}
        @elseif (Auth::guard('petugas')->check())
        {{-- <form method="POST" action="#" style="display:contents;">
             @csrf
         <button class="icon-btn" type="submit" aria-label="Keluar akun" href="#">
            <i class="fa-regular fa-bell"></i>
          </button>
        </form> --}}
        <form method="POST" action="{{ route('petugas.logout') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Keluar akun" href="{{ route('petugas.logout') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
          </button>
        </form>
        <form method="GET" action="{{ route('petugas.profil') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Profil akun"  href="{{ route('petugas.profil') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="9" />
              <circle cx="12" cy="10" r="3" />
              <path d="M6.5 19c1-2.5 3.2-4 5.5-4s4.5 1.5 5.5 4" />
            </svg>
          </button>
        </form>

      {{-- Nasabah --}}
        @elseif (Auth::guard('nasabah')->check())
        {{-- <form method="POST" action="{{ route('nasabah.logout') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Keluar akun" href="{{ route('nasabah.logout') }}">
            <i class="fa-regular fa-bell"></i>
          </button>
        </form> --}}
        <form method="POST" action="{{ route('nasabah.logout') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Keluar akun" href="{{ route('nasabah.logout') }}">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>         
          </button>
        </form>
        <form method="GET" action="{{ route('nasabah.profil') }}" style="display:contents;">
            @csrf
          <button class="icon-btn" type="submit" aria-label="Profil akun"  href="{{ route('nasabah.profil') }}">
            <i class="fa-regular fa-circle-user"></i>
          </button>
        </form>
        @endif
        </div>
      </div>


      <div class="content">
                @yield('Home')
                @yield('datarek')
                @yield('datatra')
                @yield('datasw')
                @yield('input')
                @yield('inputrek')
                @yield('profil')
      </div>
    </main>
  </div>

    {{-- <script src="/js/1script.js"></script> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <script src="js/publick.js"></script> --}}
</body>
</html>

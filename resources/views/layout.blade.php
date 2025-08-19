<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Panen.Go - Sistem Pengelolaan Pertanian Desa Astapada</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <!-- Font Nunito -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">


</head>

@stack('scripts')

<body>

  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/dashboard" class="logo d-flex align-items-center">
        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo-img" style="height: 40px; margin-right: 10px;">
        <span class="d-none d-lg-block" style="color: rgb(15, 125, 15);">Panen.Go</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li>

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">1</span>
          </a>
        </li>

        <li class="nav-item dropdown pe-3">

          @auth
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <span class="d-none d-md-block dropdown-toggle ps-2" style="color: rgb(15, 125, 15);">{{ Auth::user()->name }}</span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ Auth::user()->name }}</h6>
              <span>{{ Auth::user()->role }}</span>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right"></i>
                <span>Log Out</span>
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>
            </li>

          </ul>
          @else
          <a class="nav-link" href="{{ route('login') }}">
            <span class="d-none d-md-block" style="color: rgb(15, 125, 15);">Login</span>
          </a>
          @endauth

        </li>

      </ul>
    </nav>

  </header>

  @auth
  <aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'collapsed' }}" href="{{ route('dashboard') }}">
        <i class="bi bi-grid" style="color: rgb(15, 125, 15);"></i>
        <span class="fw-bold" style="color: rgb(15, 125, 15);">Dashboard</span>
      </a>
    </li>

    @role('Admin') 
      @php
        $isPertanianActive = request()->routeIs('petani.*') || request()->routeIs('lahan.*') || request()->routeIs('historylahan.*');
      @endphp
      <li class="nav-item">
        <a class="nav-link {{ $isPertanianActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#data-pertanian-nav" href="#" aria-expanded="{{ $isPertanianActive ? 'true' : 'false' }}">
          <i class="bi-folder2-open" style="color: rgb(15, 125, 15);"></i>
          <span class="fw-bold" style="color: rgb(15, 125, 15);">Data Pertanian</span>
          <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="data-pertanian-nav" class="nav-content collapse {{ $isPertanianActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('petani.index') }}" class="{{ request()->routeIs('petani.*') ? 'active' : '' }}">
              <i class="bi-person-lines-fill"></i>
              <span class="fw-bold" style="color: rgb(15, 125, 15);">Data Petani</span>
            </a>
          </li>
          <li>
            <a href="{{ route('lahan.index') }}" class="{{ request()->routeIs('lahan.*') ? 'active' : '' }}">
              <i class="bi-geo-alt"></i>
              <span class="fw-bold" style="color: rgb(15, 125, 15);">Data Lahan</span>
            </a>
          </li>
          <li>
            <a href="{{ route('historylahan.index') }}" class="{{ request()->routeIs('historylahan.*') ? 'active' : '' }}">
              <i class="bi-clock-history"></i>
              <span class="fw-bold" style="color: rgb(15, 125, 15);">History Lahan Panen</span>
            </a>
          </li>
        </ul>
      </li>
    @endrole

    @role('Admin')
      @php
        $isAktivitasActive = request()->routeIs('monitoring.*') || request()->routeIs('hasilpanen.*');
      @endphp
      <li class="nav-item">
        <a class="nav-link {{ $isAktivitasActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#monitoring-pertanian-nav" href="#">
          <i class="bi-bar-chart-line" style="color: rgb(15, 125, 15);"></i>
          <span class="fw-bold" style="color: rgb(15, 125, 15);">Aktivitas Pertanian</span>
          <i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="monitoring-pertanian-nav" class="nav-content collapse {{ $isAktivitasActive ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{ route('monitoring.index') }}" class="{{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
              <i class="bi-graph-up"></i>
              <span class="fw-bold" style="color: rgb(15, 125, 15);">Monitoring Kondisi Pertanian</span>
            </a>
          </li>
          <li>
            <a href="{{ route('hasilpanen.index') }}" class="{{ request()->routeIs('hasilpanen.*') ? 'active' : '' }}">
              <i class="bi-basket-fill"></i>
              <span class="fw-bold" style="color: rgb(15, 125, 15);">Data Hasil Panen</span>
            </a>
          </li>
        </ul>
      </li>
    @else

      <li class="nav-item">
        <a href="{{ route('monitoring.index') }}" class="nav-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
          <i class="bi-graph-up" style="color: rgb(15, 125, 15);"></i>
          <span class="fw-bold" style="color: rgb(15, 125, 15);">Monitoring Kondisi Pertanian</span>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('hasilpanen.index') }}" class="nav-link {{ request()->routeIs('hasilpanen.*') ? 'active' : '' }}">
          <i class="bi-basket-fill" style="color: rgb(15, 125, 15);"></i>
          <span class="fw-bold" style="color: rgb(15, 125, 15);">Data Hasil Panen</span>
        </a>
      </li>
    @endrole

    @role('Admin')
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('informasi.*') ? 'active' : 'collapsed' }}" href="{{ route('informasi.index') }}">
          <i class="bi-info-circle" style="color: rgb(15, 125, 15);"></i>
          <span class="fw-bold" style="color: rgb(15, 125, 15);">Informasi Penyuluhan</span>
        </a>
      </li>
    @endrole

    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('pengaduan.*') ? 'active' : 'collapsed' }}" href="{{ route('pengaduan.index') }}">
        <i class="bi-flag" style="color: rgb(15, 125, 15);"></i>
        <span class="fw-bold" style="color: rgb(15, 125, 15);">Laporan Pengaduan Petani</span>
      </a>
    </li>

  </ul>
</aside>

  @endauth

  @guest
  <script>
    window.location.href = "{{ route('login') }}";
  </script>
  @endguest

 <main id="main" class="main">
  @yield('content')
</main>

  <footer id="footer" class="footer">
    <div class="copyright" style="color: rgb(15, 125, 15);">
      &copy; Copyright <strong><span style="color: rgb(15, 125, 15);">Panen.Go</span></strong>. All Rights Reserved
    </div>
    <div class="credits" style="color: rgb(15, 125, 15);">
      Designed by <a href="https://maps.app.goo.gl/gUxK6sWEjCevAKkk9">Desa Astapada</a>
    </div>
  </footer>

  <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}""></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>

  <script src="{{ asset('js/main.js') }}"></script>

</body>

<style>

.sidebar-nav .nav-link.active {
  background-color: #d4edda !important; 
  color: #155724 !important;
  font-weight: bold;
  border-left: 4px solid #28a745;
  border-radius: 0 10px 10px 0;
  transition: all 0.2s ease-in-out;
}

.sidebar-nav .nav-link.active i {
  color: #1e7e34 !important;
}

.sidebar-nav .nav-link:hover {
  background-color: #eafbee;
  color: #155724;
}

.sidebar-nav .nav-content {
  padding-left: 10px;
}

.sidebar-nav .nav-content a {
  padding: 8px 12px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  gap: 6px;
  transition: all 0.2s ease;
}

.sidebar-nav .nav-content a.active {
  background-color: #c3e6cb !important; 
  color: #1e4620 !important;
  font-weight: 600;
  border-left: 4px solid #28a745;
  padding-left: 16px;
}

.sidebar-nav .nav-content a:hover {
  background-color: #eafbee;
  color: #155724;
}
</style>

</html>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Parkir')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
      :root {
        --parkir-navy: #0f172a;
        --parkir-blue: #2563eb;
        --parkir-orange: #f97316;
        --parkir-yellow: #fbbf24;
        --parkir-light-bg: #f8fafc;
      }
      body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--parkir-light-bg);
        color: #1e293b;
      }
      .navbar-p {
        background-color: var(--parkir-navy);
        border-bottom: 3px solid var(--parkir-orange);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      }
      .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        tracking-wide;
      }
      .navbar-nav .nav-link {
        color: #f1f5f9;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.2s;
      }
      .navbar-nav .nav-link:hover {
        color: var(--parkir-orange);
      }
      .btn-parkir-action {
        background-color: var(--parkir-orange);
        color: white;
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        border: none;
        transition: all 0.2s;
      }
      .btn-parkir-action:hover {
        background-color: #ea580c;
        color: white;
        box-shadow: 0 10px 15px -3px rgba(249, 115, 22, 0.3);
      }
      .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
      }
      .form-control, .form-select {
        border-radius: 10px;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
      }
      .table {
        border-radius: 15px;
        overflow: hidden;
      }
      .btn {
        border-radius: 8px;
        padding: 0.5rem 1rem;
      }
    </style>
  </head>
  <body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-p">
      <div class="container">
        <a class="navbar-brand flex items-center" href="#">
          <i class="fa-solid fa-square-parking text-warning me-2"></i> Stella<span style="color: var(--parkir-orange)">Parking</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
            @auth
            @if (Auth::user()->role == 'admin')
            <li class="nav-item">
                <a href="{{ route('area.index') }}" class="nav-link {{ request()->routeIs('area.*') ? 'fw-bold' : '' }}" style="{{ request()->routeIs('area.*') ? 'color: var(--parkir-orange);' : '' }}">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Area
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('tarif.index') }}" class="nav-link {{ request()->routeIs('tarif.*') ? 'fw-bold' : '' }}" style="{{ request()->routeIs('tarif.*') ? 'color: var(--parkir-orange);' : '' }}">
                    <i class="fa-solid fa-tag me-1"></i> Tarif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'fw-bold' : '' }}" style="{{ request()->routeIs('user.*') ? 'color: var(--parkir-orange);' : '' }}">
                    <i class="fa-solid fa-users me-1"></i> User
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.kendaraan.index') }}" class="nav-link {{ request()->routeIs('admin.kendaraan.*') ? 'fw-bold' : '' }}" style="{{ request()->routeIs('admin.kendaraan.*') ? 'color: var(--parkir-orange);' : '' }}">
                    <i class="fa-solid fa-car me-1"></i> Kendaraan
                </a>
            </li>
            <li class="nav-item"> <a href="{{ route('admin.log.index') }}" class="nav-link {{ request()->routeIs('admin.log.*') ? 'fw-bold' : '' }}" style="{{ request()->routeIs('admin.log.*') ? 'color: var(--parkir-orange);' : '' }}">
                    <i class="fa-solid fa-list-check me-1"></i> Log Aktivitas
                </a>
            </li>
            @elseif (Auth::user()->role == 'petugas')
            <li class="nav-item">
              <a href="{{ route('transaksi.index') }}" class="nav-link"><i class="fa-solid fa-car-side me-1"></i>  Kendaraan Masuk </a>
            </li>
            @elseif (Auth::user()->role == 'owner')
            <li class="nav-item">
              <a href="{{ route('laporan.index') }}" class="nav-link"><i class="fa-solid fa-file-invoice-dollar me-1"></i>  Rekap Laporan</a>
            </li>
            @endif
            @endauth
          </ul>

          <ul class="navbar-nav ms-auto align-items-center">
            @auth
              <li class="nav-item me-4 d-none d-lg-block">
                <span class="text-white fw-medium">
                  <i class="fa-solid fa-circle-user text-warning me-1"></i> 
                  {{ Auth::user()->nama_lengkap }} 
                  <span class="badge bg-secondary ms-1 shadow-sm">{{ ucfirst(Auth::user()->role) }}</span>
                </span>
              </li>

              <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                  @csrf
                  <button type="submit" class="btn btn-danger btn-sm fw-bold px-3 py-2 transition" style="border-radius: 50px; box-shadow: 0 4px 6px -1px rgba(220, 53, 69, 0.4);">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                  </button>
                </form>
              </li>
            @else
              <li class="nav-item">
                <a href="{{ route('login') }}" class="btn-parkir-action shadow-sm"><i class="fa-solid fa-right-to-bracket me-1"></i> Login</a>
              </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-5 min-vh-100">
      @yield('content')
    </main>

    <footer class="text-center py-4 bg-dark text-secondary border-top" style="margin-top: auto; border-color: var(--parkir-navy) !important;">
      <div class="container">
        <p class="mb-0 text-sm">© {{ date('Y') }} Stella Parking. Di-backup oleh tukang parkir handal Indonesia.</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#2563eb', 
                timer: 2500
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                html: '<ul class="text-start list-unstyled">@foreach($errors->all() as $error)<li><i class="fa-solid fa-ban text-danger me-2"></i> {{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#ea580c', 
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                confirmButtonColor: '#ea580c', 
            });
        @endif
    </script>
  </body>
</html>
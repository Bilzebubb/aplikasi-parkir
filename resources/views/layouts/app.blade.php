<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Parkir')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>
  <body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
      <div class="container">
        <a class="navbar-brand" href="#">Sistem Parkir</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            @auth
            @if (Auth::user()->role == 'admin')
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('area.index') }}" class="nav-link">Data Area</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('tarif.index') }}" class="nav-link">Data Tarif</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('user.index') }}" class="nav-link">Data User</a>
            </li>
            @elseif (Auth::user()->role == 'petugas')
            <li class="nav-item">
              <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('transaksi.index') }}" class="nav-link">Kendaraan Masuk </a>
            </li>
            @elseif (Auth::user()->role == 'owner')
            <li class="nav-item">
              <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item">
              <a href="{{ route('laporan.index') }}" class="nav-link">Rekap Laporan</a>
            </li>
            @endif
              <li class="nav-item">
                <span class="nav-link text-white">Halo, {{ Auth::user()->nama_lengkap }}</span>
              </li>
              <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm mt-1">Logout</button>
                </form>
              </li>
            @else
              <li class="nav-item">
                <a class="nav-link active" href="{{ route('login') }}">Login</a>
              </li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
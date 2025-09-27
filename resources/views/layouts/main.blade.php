<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'Laravel') }} — @yield('title','') </title>

  {{-- Bootstrap 5 CDN --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  {{-- Opsional: CSS kecil khususmu --}}
  <style>
    .hero-gradient { background: linear-gradient(135deg, #0d6efd 0%, #6ea8fe 100%); }
    .text-shadow { text-shadow: 0 2px 4px rgba(0,0,0,.4); }
    .shadow-soft { box-shadow: 0 10px 30px rgba(0,0,0,.06); }
    .card-hover { transition: transform .2s ease, box-shadow .2s ease; cursor: pointer; }
    .card-hover:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,.12); border: 2px solid #0d6efd;   /* biru utama + tebal */}
    .card-hover:hover .card-title { color: #0d6efd;              /* judul ikut jadi biru */}
    .card-hover:active {transform:translateY(0); box-shadow: 0 4px 8px rgba(0,0,0,.04)}
    .about-img { max-width: 420px; max-height: 320px; width: auto; height: auto; object-fit: contain; /* biar proporsi tetap terjaga */}
  </style>
</head>
<body class="bg-light">

  {{-- NAVBAR --}}
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="{{ route('home') }}">{{ config('app.name','Belajar') }}</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="nav" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('kegiatan*') ? 'active' : '' }}" href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- CONTENT --}}
  <main class="container my-4">
    {{-- Flash message --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
    @yield('content')
  </main>

  {{-- FOOTER --}}
  <footer class="py-4 bg-white border-top">
    <div class="container text-center text-muted">
      <small>&copy; {{ date('Y') }} {{ config('app.name','Belajar') }}. All rights reserved.</small>
    </div>
  </footer>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
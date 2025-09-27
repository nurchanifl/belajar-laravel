@extends('layouts.main')
@section('title','Beranda')

@section('content')

  {{-- ===== 1) HERO DESA (ringkas) ===== --}}
  <section class="p-5 rounded-4 hero-gradient text-white text-center shadow-soft">
    <h1 class="display-5 fw-bold mb-3 text-shadow">Selamat Datang di Desa Sukamaju 👋</h1>
    <p class="lead mb-4 text-shadow">
      Portal resmi informasi, berita, dan kegiatan masyarakat Desa Sukamaju.
    </p>
  </section>

  {{-- ===== 2) TENTANG DESA (pakai data dari HomeController) ===== --}}
  <section class="mt-4">
    <div class="row g-4 align-items-center">
  {{-- Kolom teks --}}
  <div class="col-lg-7">
    <h5 class="mb-2">{{ $tentang->judul ?? 'Tentang Desa' }}</h5>

    <p class="text-secondary mb-3">
      {{ \Illuminate\Support\Str::limit($tentang->deskripsi ?? 'Belum ada deskripsi.', 1000) }}
    </p>

    <div class="d-flex justify-content-end">
      <a href="{{ route('tentang.public') }}" class="text-decoration-none fw-semibold">
        Selengkapnya →
      </a>
    </div>
  </div>

  {{-- Kolom gambar --}}
  <div class="col-lg-5 text-center">
    @if(!empty($tentang?->gambar))
      <img src="{{ asset('storage/'.$tentang->gambar) }}"
           alt="Gambar Desa"
           class="img-fluid rounded shadow"
           style="max-height:350px; object-fit:contain">
    @endif
  </div>
</div>
      </div>
    </div>
  </section>

  {{-- ===== 3) FOOTER SEDERHANA ===== --}}
  <footer id="kontak" class="text-center text-secondary small mt-5 mb-3">
    <div>Alamat Kantor Desa — Jl. Contoh No. 123, Sukamaju</div>
    <div>Telp/WA: 08xx-xxxx-xxxx · Email: desa@example.com</div>
    <div class="mt-2">&copy; {{ date('Y') }} Desa Sukamaju</div>
  </footer>

@endsection
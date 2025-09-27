@extends('layouts.main') {{-- pakai layout publik (Bootstrap) --}}

@section('title','Tentang Desa')

@section('content')
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <h2 class="mb-4 fw-bold text-center">
        {{ $tentang->judul ?? 'Tentang Desa' }}
      </h2>

      @if(!empty($tentang?->gambar))
        <div class="text-center mb-4">
          <img src="{{ asset('storage/'.$tentang->gambar) }}"
               alt="Gambar Desa"
               class="img-fluid rounded shadow"
               style="max-height:500px; object-fit:contain">
        </div>
      @endif

      <div class="text-secondary" style="white-space: pre-line; line-height: 1.7;">
        {{ $tentang->deskripsi ?? 'Belum ada deskripsi.' }}
      </div>

    </div>
  </div>
</div>
@endsection
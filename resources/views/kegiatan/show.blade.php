@extends('layouts.main')
@section('title','Detail Kegiatan')

@section('content')
  <h1 class="h4 mb-3">Detail Kegiatan</h1>

  @php
    $tz        = config('app.timezone');
    $hariIni   = \Carbon\Carbon::now($tz)->toDateString(); // YYYY-MM-DD
    $hasDate   = !is_null($kegiatan->tanggal);
    $isUpcoming= $hasDate && $kegiatan->tanggal >= $hariIni;
    $statusTxt = $hasDate ? ($isUpcoming ? 'Akan Datang' : 'Sudah Lewat') : 'Belum Dijadwalkan';
    $statusCls = $hasDate ? ($isUpcoming ? 'success' : 'secondary') : 'warning';
  @endphp

  <div class="bg-white p-4 border rounded-4 shadow-soft">
    <div class="d-flex justify-content-between align-items-start mb-3">
      <div class="me-3">
        <div class="fs-5 fw-semibold mb-1">{{ $kegiatan->judul }}</div>
        <div class="small text-secondary">
          <i class="bi bi-calendar-event me-1"></i>
          @if($hasDate)
            {{ \Carbon\Carbon::parse($kegiatan->tanggal)->timezone($tz)->locale('id')->translatedFormat('d F Y') }}
          @else
            —
          @endif

          @if($kegiatan->lokasi)
            <span class="ms-3"><i class="bi bi-geo-alt me-1"></i>{{ $kegiatan->lokasi }}</span>
          @endif
        </div>
      </div>

      <span class="badge bg-{{ $statusCls }}">{{ $statusTxt }}</span>
    </div>

    <hr class="my-3">

    <dl class="row mb-0">
      <dt class="col-sm-3">Judul</dt>
      <dd class="col-sm-9">{{ $kegiatan->judul }}</dd>

      <dt class="col-sm-3">Tanggal</dt>
      <dd class="col-sm-9">
        @if($hasDate)
          {{ \Carbon\Carbon::parse($kegiatan->tanggal)->timezone($tz)->locale('id')->translatedFormat('d F Y') }}
        @else
          —
        @endif
      </dd>

      <dt class="col-sm-3">Lokasi</dt>
      <dd class="col-sm-9">{{ $kegiatan->lokasi ?? '—' }}</dd>

      <dt class="col-sm-3">Deskripsi</dt>
      <dd class="col-sm-9">{{ $kegiatan->deskripsi ?? '—' }}</dd>

      <dt class="col-sm-3">Dibuat</dt>
      <dd class="col-sm-9">
        {{ optional($kegiatan->created_at)->timezone($tz)->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}
      </dd>

      <dt class="col-sm-3">Diperbarui</dt>
      <dd class="col-sm-9">
        {{ optional($kegiatan->updated_at)->timezone($tz)->locale('id')->translatedFormat('d F Y H:i') ?? '—' }}
      </dd>
    </dl>
  </div>
@endsection
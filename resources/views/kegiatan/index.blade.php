@extends('layouts.main')
@section('title','Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Daftar Kegiatan</h1>

  <div class="btn-group" role="group" aria-label="Filter kegiatan">
    <a href="{{ route('kegiatan.index') }}"
       class="btn btn-sm {{ $filter === null ? 'btn-primary' : 'btn-outline-primary' }}">
       Semua <span class="badge text-bg-light ms-1">{{ $counts['all'] ?? 0 }}</span>
    </a>
    <a href="{{ route('kegiatan.index', ['filter'=>'upcoming']) }}"
       class="btn btn-sm {{ $filter === 'upcoming' ? 'btn-primary' : 'btn-outline-primary' }}">
       Akan Datang <span class="badge text-bg-light ms-1">{{ $counts['upcoming'] ?? 0 }}</span>
    </a>
    <a href="{{ route('kegiatan.index', ['filter'=>'past']) }}"
       class="btn btn-sm {{ $filter === 'past' ? 'btn-primary' : 'btn-outline-primary' }}">
       Sudah Lewat <span class="badge text-bg-light ms-1">{{ $counts['past'] ?? 0 }}</span>
    </a>
  </div>
</div>

{{-- ========== KEGIATAN BERIKUTNYA (di atas tabel) ========== --}}
@if($berikutnya)
<section class="mb-3">
  <div class="bg-white p-3 rounded-4 border shadow-soft">
    <h6 class="mb-2">Kegiatan Berikutnya</h6>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <div class="fw-semibold">{{ $berikutnya->judul }}</div>
        <div class="small text-secondary">
          <i class="bi bi-calendar-event me-1"></i>
          {{ \Illuminate\Support\Carbon::parse($berikutnya->tanggal)
              ->setTimezone($tz)
              ->translatedFormat('d F Y') }}
          @if($berikutnya->lokasi)
            <span class="ms-3"><i class="bi bi-geo-alt me-1"></i>{{ $berikutnya->lokasi }}</span>
          @endif
        </div>
      </div>
      <a href="{{ route('kegiatan.show',$berikutnya->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
    </div>
  </div>
</section>
@endif

{{-- ========== KEGIATAN TERBARU (grid kecil) ========== --}}
<section class="mb-3">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h6 class="mb-0"><i class="bi bi-clock-history me-1"></i> Terbaru</h6>
  </div>

  @if($terbaru->isEmpty())
    <div class="bg-white p-3 border rounded-4 shadow-soft text-muted">Belum ada kegiatan.</div>
  @else
    <div class="row g-3">
      @foreach($terbaru as $item)
        @php
          $isUpcoming = $item->tanggal && $item->tanggal >= $hariIni;
        @endphp
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="card h-100 shadow-soft border position-relative card-hover">
            <a href="{{ route('kegiatan.show' ,$item->id) }}" class="stretched-link" arial-label="Detail {{ $item->judul }}"></a>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title mb-2">{{ $item->judul }}</h6>
              <div class="text-secondary small mb-3">
                <i class="bi bi-calendar-event me-1"></i>
                {{ $item->tanggal
                    ? \Illuminate\Support\Carbon::parse($item->tanggal)->setTimezone($tz)->translatedFormat('d F Y')
                    : '—' }}
                @if($item->lokasi)
                  <span class="ms-3"><i class="bi bi-geo-alt me-1"></i>{{ $item->lokasi }}</span>
                @endif
                </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</section>

{{-- ========== TABEL DAFTAR KEGIATAN ========== --}}
<div class="table-responsive bg-white border rounded-4 shadow-soft">
  <table class="table align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th>Judul</th>
        <th>Tanggal</th>
        <th>Lokasi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($data as $row)
        @php $isUpcoming = $row->tanggal && $row->tanggal >= $hariIni; @endphp
        <tr class="{{ $isUpcoming ? 'table-success' : '' }}">
          <td class="fw-medium">{{ $row->judul }}</td>
          <td>
            @if($row->tanggal)
              {{ \Illuminate\Support\Carbon::parse($row->tanggal)->setTimezone($tz)->translatedFormat('d F Y') }}
              <span class="badge ms-2 {{ $isUpcoming ? 'bg-success' : 'bg-secondary' }}">
                {{ $isUpcoming ? 'Akan Datang' : 'Sudah Lewat' }}
              </span>
            @else
              —
            @endif
          </td>
          <td>{{ $row->lokasi ?? '—' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="@auth 4 @else 3 @endauth" class="text-center text-muted py-4">Belum ada data.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-3">
  {{ $data->links('pagination::bootstrap-5') }}
</div>
@endsection
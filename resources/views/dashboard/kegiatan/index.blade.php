<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Kegiatan</h2>
  </x-slot>

  @php
    $flip = fn($col) => request('sort')===$col && request('dir')==='asc' ? 'desc' : 'asc';
    $arrow = function($col) {
      if (request('sort')===$col) {
        return request('dir')==='asc'
          ? '<svg class="w-3 h-3 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>'
          : '<svg class="w-3 h-3 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>';
      }
      return '';
    };
  @endphp

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

      {{-- Flash --}}
      @if (session('success') || session('ok'))
        <div class="rounded-md bg-green-50 border border-green-200 p-3 text-green-800">
          {{ session('success') ?? session('ok') }}
        </div>
      @endif

      {{-- Top actions --}}
<div class="flex justify-between items-center bg-gray-50 border border-gray-200 rounded-md p-4">
  <a href="{{ route('dashboard') }}"
     class="inline-flex items-center gap-1 px-3 py-1.5 border border-gray-300 rounded-md text-sm text-gray-700 bg-white hover:bg-gray-100">
    ← Dashboard
  </a>

  <a href="{{ route('dashboard.kegiatan.create') }}"
     class="flex justify-between items-center bg-gray-50 border border-gray-200 rounded-md p-4">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    Tambah Kegiatan
  </a>
</div>

      {{-- Toolbar: Filter + Search --}}
      <div class="bg-white shadow-sm rounded-lg border p-4">
        <form method="get" class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
          <div class="inline-flex rounded-md shadow-sm border overflow-hidden">
            <a href="{{ route('dashboard.kegiatan.index', ['sort'=>request('sort'),'dir'=>request('dir'),'q'=>request('q')]) }}"
               class="px-4 py-2 text-sm {{ (request('filter')===null) ? 'bg-gray-100 text-gray-900' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
               Semua ({{ $counts['all'] ?? 0 }})
            </a>
            <a href="{{ route('dashboard.kegiatan.index', ['filter'=>'upcoming','q'=>request('q'),'sort'=>request('sort'),'dir'=>request('dir')]) }}"
               class="px-4 py-2 text-sm border-l {{ request('filter')==='upcoming' ? 'bg-gray-100 text-gray-900' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
               Akan Datang ({{ $counts['upcoming'] ?? 0 }})
            </a>
            <a href="{{ route('dashboard.kegiatan.index', ['filter'=>'past','q'=>request('q'),'sort'=>request('sort'),'dir'=>request('dir')]) }}"
               class="px-4 py-2 text-sm border-l {{ request('filter')==='past' ? 'bg-gray-100 text-gray-900' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
               Sudah Lewat ({{ $counts['past'] ?? 0 }})
            </a>
          </div>

          <div class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   placeholder="Cari judul / lokasi / deskripsi…"
                   class="w-full md:w-80 rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            <button class="rounded-md border px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Cari</button>
            @if(request()->hasAny(['q','filter','sort','dir']))
              <a href="{{ route('dashboard.kegiatan.index') }}"
                 class="rounded-md px-4 py-2 text-sm text-gray-500 hover:text-gray-700">Reset</a>
            @endif
          </div>
        </form>
      </div>

      {{-- Table --}}
      <div class="bg-white shadow-sm rounded-lg border overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                <a href="{{ route('dashboard.kegiatan.index', array_merge(request()->query(), ['sort'=>'judul','dir'=>$flip('judul')])) }}"
                   class="inline-flex items-center gap-1 hover:underline">
                  Judul
                  @if(request('sort')==='judul')
                    <span class="sr-only">diurutkan {{ request('dir')==='asc' ? 'naik' : 'turun' }}</span>
                  @endif
                  {!! $arrow('judul') !!}
                </a>
              </th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                <a href="{{ route('dashboard.kegiatan.index', array_merge(request()->query(), ['sort'=>'tanggal','dir'=>$flip('tanggal')])) }}"
                   class="inline-flex items-center gap-1 hover:underline">
                  Tanggal
                  @if(request('sort')==='tanggal')
                    <span class="sr-only">diurutkan {{ request('dir')==='asc' ? 'naik' : 'turun' }}</span>
                  @endif
                  {!! $arrow('tanggal') !!}
                </a>
              </th>
              <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                <a href="{{ route('dashboard.kegiatan.index', array_merge(request()->query(), ['sort'=>'lokasi','dir'=>$flip('lokasi')])) }}"
                   class="inline-flex items-center gap-1 hover:underline">
                  Lokasi
                  @if(request('sort')==='lokasi')
                    <span class="sr-only">diurutkan {{ request('dir')==='asc' ? 'naik' : 'turun' }}</span>
                  @endif
                  {!! $arrow('lokasi') !!}
                </a>
              </th>
              <th class="px-4 py-3 text-right text-xs font-medium text-gray-600 uppercase tracking-wider">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-100">
            @forelse($data as $row)
              @php
                $isUpcoming = $row->tanggal && $row->tanggal >= $hariIni;
                $badgeText  = $isUpcoming ? 'Akan Datang' : 'Sudah Lewat';
                $badgeClass = $isUpcoming ? 'bg-green-100 text-green-800 ring-green-600/20' : 'bg-gray-100 text-gray-800 ring-gray-500/20';
              @endphp
              <tr class="hover:bg-gray-50">
                {{-- Judul + deskripsi ringkas --}}
                <td class="px-4 py-3">
                  <div class="font-medium text-gray-900">
                    <a href="{{ route('kegiatan.show',$row->id) }}" class="hover:underline">
                      {{ $row->judul }}
                    </a>
                  </div>
                  @if($row->deskripsi)
                    <div class="text-xs text-gray-500 truncate max-w-[42ch]">
                      {{ \Illuminate\Support\Str::limit($row->deskripsi, 80) }}
                    </div>
                  @endif
                </td>

                {{-- Tanggal + badge --}}
                <td class="px-4 py-3">
                  @if($row->tanggal)
                    <div class="text-sm text-gray-900">
                      {{ \Illuminate\Support\Carbon::parse($row->tanggal)->timezone($tz)->locale('id')->translatedFormat('d F Y') }}
                    </div>
                    <span class="mt-1 inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                      {{ $badgeText }}
                    </span>
                  @else
                    <span class="text-gray-400">—</span>
                  @endif
                </td>

                {{-- Lokasi --}}
                <td class="px-4 py-3 text-gray-800">
                  {{ $row->lokasi ?? '—' }}
                </td>

                {{-- Aksi --}}
                <td class="px-4 py-3">
                  <div class="flex justify-end gap-2">
                    <a href="{{ route('dashboard.kegiatan.edit',$row->id) }}"
                       class="inline-flex items-center rounded-md border px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">
                      Edit
                    </a>
                    <form action="{{ route('dashboard.kegiatan.destroy',$row->id) }}" method="POST"
                          onsubmit="return confirm('Hapus kegiatan ini?')">
                      @csrf @method('DELETE')
                      <button class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-4 py-10 text-center text-gray-500">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      <div>
        {{ $data->onEachSide(1)->links() }}
      </div>
    </div>
  </div>

  {{-- FAB untuk mobile --}}
  <a href="{{ route('dashboard.kegiatan.create') }}"
     class="sm:hidden fixed bottom-5 right-5 inline-flex items-center justify-center w-14 h-14 rounded-full bg-indigo-600 text-white shadow-lg hover:bg-indigo-700"
     aria-label="Tambah Kegiatan">
    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
      <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </a>
</x-app-layout>
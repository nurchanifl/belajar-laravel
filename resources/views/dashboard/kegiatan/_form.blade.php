@php
  use Illuminate\Support\Carbon;

  $isEdit   = isset($kegiatan);
  $tz       = config('app.timezone');
  $today    = now()->timezone($tz);
  $minDate  = $today->copy()->subYears(5)->format('Y-m-d');
  $maxDate  = $today->copy()->addYears(5)->format('Y-m-d');

  // Kalau pemanggil mengoper $cancelUrl gunakan itu; default ke dashboard list admin
  $cancelUrl = $cancelUrl ?? route('dashboard.kegiatan.index');

  // Normalisasi nilai tanggal untuk mode edit
  $tanggalValue = old('tanggal');
  if ($tanggalValue === null && $isEdit && !empty($kegiatan->tanggal)) {
      $tanggalValue = $kegiatan->tanggal instanceof \Carbon\Carbon
        ? $kegiatan->tanggal->format('Y-m-d')
        : Carbon::parse($kegiatan->tanggal)->format('Y-m-d');
  }
@endphp

{{-- Error summary --}}
@if ($errors->any())
  <div class="rounded-md bg-red-50 border border-red-200 p-3 text-red-800">
    <div class="font-semibold mb-1">Ada kesalahan pada formulir:</div>
    <ul class="mt-1 list-disc list-inside text-sm">
      @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  {{-- Judul --}}
  <div>
    <label for="judul" class="block text-sm font-medium text-gray-700">Judul <span class="text-red-600">*</span></label>
    <input id="judul" name="judul" type="text" required maxlength="150"
           value="{{ old('judul', $isEdit ? $kegiatan->judul : '') }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('judul') border-red-500 @enderror"
           placeholder="Contoh: Rapat Koordinasi Bulanan">
    @error('judul') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
  </div>

  {{-- Tanggal --}}
  <div>
    <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
    <input id="tanggal" name="tanggal" type="date"
           value="{{ $tanggalValue }}"
           min="{{ $minDate }}" max="{{ $maxDate }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('tanggal') border-red-500 @enderror"
           aria-describedby="tanggalHelp">
    @error('tanggal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    <p id="tanggalHelp" class="mt-1 text-xs text-gray-500">Boleh dikosongkan jika belum ditentukan.</p>
  </div>

  {{-- Lokasi --}}
  <div class="md:col-span-2">
    <label for="lokasi" class="block text-sm font-medium text-gray-700">Lokasi</label>
    <input id="lokasi" name="lokasi" type="text" maxlength="150"
           value="{{ old('lokasi', $isEdit ? $kegiatan->lokasi : '') }}"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('lokasi') border-red-500 @enderror"
           placeholder="Contoh: Aula Lantai 2">
    @error('lokasi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
  </div>

  {{-- Deskripsi --}}
  <div class="md:col-span-2">
    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="6" maxlength="1000"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('deskripsi') border-red-500 @enderror"
              placeholder="Tuliskan detail kegiatan...">{{ old('deskripsi', $isEdit ? $kegiatan->deskripsi : '') }}</textarea>
    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    <p class="mt-1 text-xs text-gray-500">Maksimal 1000 karakter.</p>
  </div>

  {{-- (Opsional) Upload gambar --}}
  <div class="md:col-span-2">
    <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar (opsional)</label>
    <input id="gambar" name="gambar" type="file" accept="image/*"
           class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md
                  file:border-0 file:text-sm file:bg-gray-100 file:cursor-pointer @error('gambar') border-red-500 @enderror">
    <p class="mt-1 text-xs text-gray-500">Ukuran maksimum: sesuai konfigurasi / validasi server. Preview otomatis akan muncul jika dipilih.</p>
    @error('gambar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

    {{-- preview --}}
    <div id="previewWrapper" class="mt-3 hidden">
      <img id="previewImage" src="#" alt="Preview gambar" class="mx-auto rounded-md shadow-sm max-h-56 object-contain">
    </div>
  </div>

  {{-- Tombol --}}
  <div class="md:col-span-2 flex items-center justify-end gap-3">
    <a href="{{ $cancelUrl }}" class="inline-flex items-center rounded-md border px-4 py-2 text-sm text-gray-700 bg-white hover:bg-gray-50">
      Batal
    </a>

    <button id="btn-submit" type="submit"
            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      {!! $isEdit ? 'Update' : 'Simpan' !!}
    </button>
  </div>
</div>

{{-- Disable submit setelah klik --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.currentScript.closest('form');
  const btn  = form?.querySelector('#btn-submit');
  form?.addEventListener('submit', () => {
    if (btn) {
      btn.disabled = true;
      btn.innerText = '{{ $isEdit ? "Memperbarui..." : "Menyimpan..." }}';
    }
  });

  // Preview gambar (opsional)
  const fileInput = document.getElementById('gambar');
  const previewWrapper = document.getElementById('previewWrapper');
  const previewImage = document.getElementById('previewImage');

  if (fileInput) {
    fileInput.addEventListener('change', function (e) {
      const file = e.target.files[0];
      if (!file) {
        previewWrapper.classList.add('hidden');
        return;
      }
      const url = URL.createObjectURL(file);
      previewImage.src = url;
      previewWrapper.classList.remove('hidden');
    });
  }
});
</script>
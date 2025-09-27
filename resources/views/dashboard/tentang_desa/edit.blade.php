<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Tentang Desa</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <form method="POST" action="{{ route('dashboard.tentang.update') }}" enctype="multipart/form-data" class="space-y-4">
          @csrf @method('PUT')

          <div>
            <label class="block text-sm font-medium text-gray-700">Judul</label>
            <input name="judul" required maxlength="150"
                   value="{{ old('judul', $tentang->judul ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('judul') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="6" maxlength="5000"
                      class="mt-1 w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', $tentang->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Gambar (opsional)</label>
            <input type="file" name="gambar" accept="image/*"
                   class="mt-1 block w-full text-sm text-gray-700">
            @error('gambar') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror

            @if(!empty($tentang?->gambar))
              <img src="{{ asset('storage/'.$tentang->gambar) }}" class="mt-3 rounded-md max-h-48 object-contain" alt="">
            @endif
          </div>

          <div class="flex gap-2">
            <button class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
              Simpan
            </button>
            <a href="{{ route('dashboard.tentang.show') }}"
               class="inline-flex items-center px-3 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50">
              Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
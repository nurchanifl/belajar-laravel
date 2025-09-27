<x-app-layout>
  

  <div class="py-6">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-green-800">
          {{ session('success') }}
        </div>
      @endif

      <div class="bg-white shadow-sm sm:rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900">
          {{ $tentang->judul ?? 'Tentang Desa' }}
        </h3>
        <p class="mt-3 text-gray-700 whitespace-pre-line">
          {{ $tentang->deskripsi ?? 'Belum ada deskripsi.' }}
        </p>

        @if(!empty($tentang?->gambar))
  <div class="mt-6 flex justify-center">
    <img
      src="{{ asset('storage/'.$tentang->gambar) }}"
      alt="Gambar Desa"
      class="rounded-lg shadow
             w-full max-w-3xl
             max-h-[70vh]
             object-contain">
  </div>
@endif

        <div class="mt-6 flex gap-2">
          <a href="{{ route('dashboard.tentang.edit') }}"
             class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
            Edit
          </a>
          <a href="{{ route('dashboard') }}"
             class="inline-flex items-center px-3 py-2 border rounded-md text-sm text-gray-700 hover:bg-gray-50">
            ← Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
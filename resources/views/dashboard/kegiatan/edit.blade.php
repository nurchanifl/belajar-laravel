<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Edit Kegiatan
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form method="POST" action="{{ route('dashboard.kegiatan.update', $kegiatan->id) }}" class="space-y-4">
          @csrf
          @method('PUT')
          @include('dashboard.kegiatan._form', ['isEdit' => true])
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
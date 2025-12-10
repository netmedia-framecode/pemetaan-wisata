<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-bold text-xl text-gray-800 leading-tight">
        {{ __('Edit Data Wisata') }}
      </h2>
      <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-gray-900">
        ← Kembali ke Dashboard
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8 border border-gray-100">

        <form action="{{ route('spots.update', $spot->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
          @csrf
          @method('PUT') <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Tempat Wisata</label>
            <input type="text" name="name" id="name" required
              value="{{ old('name', $spot->name) }}"
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
            <input type="text" name="address" id="address" required
              value="{{ old('address', $spot->address) }}"
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
            <textarea name="description" id="description" rows="4" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition">{{ old('description', $spot->description) }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="map_iframe" class="block text-sm font-medium text-gray-700 mb-1">Kode Embed Google Maps</label>
            <textarea name="map_iframe" id="map_iframe" rows="3" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 font-mono text-sm bg-gray-50">{{ old('map_iframe', $spot->map_iframe) }}</textarea>

            <div class="mt-2 text-xs text-gray-500">Preview Peta Saat Ini:</div>
            <div class="mt-1 w-full h-32 bg-gray-100 rounded overflow-hidden [&>iframe]:w-full [&>iframe]:h-full">
              {!! $spot->map_iframe !!}
            </div>
            @error('map_iframe') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Foto Thumbnail (Opsional)</label>

            @if($spot->image)
            <div class="mb-2">
              <img src="{{ asset('storage/' . $spot->image) }}" alt="Current Image" class="w-32 h-20 object-cover rounded border border-gray-200">
              <p class="text-xs text-gray-500 mt-1">Foto saat ini (Biarkan kosong jika tidak ingin mengubah)</p>
            </div>
            @endif

            <input type="file" name="image" id="image" accept="image/*"
              class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
              Batal
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
              Update Data
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
</x-app-layout>
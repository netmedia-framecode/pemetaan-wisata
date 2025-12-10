<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-bold text-xl text-gray-800 leading-tight">
        {{ __('Tambah Data Wisata') }}
      </h2>
      <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-gray-900">
        &larr; Kembali ke Dashboard
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-8 border border-gray-100">

        <form action="{{ route('spots.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
          @csrf

          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Tempat Wisata</label>
            <input type="text" name="name" id="name" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
              placeholder="Contoh: Pantai Lasiana">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
            <input type="text" name="address" id="address" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
              placeholder="Kelurahan Lasiana, Kec. Kelapa Lima, Kota Kupang">
            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
            <textarea name="description" id="description" rows="4" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 transition"
              placeholder="Jelaskan keindahan tempat ini..."></textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="map_iframe" class="block text-sm font-medium text-gray-700 mb-1">
              Kode Embed Google Maps (Iframe)
            </label>
            <p class="text-xs text-gray-500 mb-2">
              Caranya: Buka Google Maps -> Pilih Lokasi -> Klik 'Share' -> Pilih 'Embed a map' -> Copy HTML.
            </p>
            <textarea name="map_iframe" id="map_iframe" rows="3" required
              class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 font-mono text-sm bg-gray-50"
              placeholder='<iframe src="https://www.google.com/maps/embed?..."></iframe>'></textarea>
            @error('map_iframe') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Foto Thumbnail</label>
            <input type="file" name="image" id="image" accept="image/*"
              class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maksimal 2MB.</p>
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
          </div>

          <div class="pt-4 flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
              Simpan Data
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>
</x-app-layout>
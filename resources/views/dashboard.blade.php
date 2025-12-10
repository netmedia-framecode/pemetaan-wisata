<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-bold text-xl text-gray-800 leading-tight">
        {{ __('Dashboard Overview') }}
      </h2>
      <div class="text-sm text-gray-500">
        Selamat Datang, <span class="font-bold text-blue-600">{{ Auth::user()->name }}</span>
      </div>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border-l-4 border-blue-500 p-6 flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500">Total Objek Wisata</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalSpots }}</p>
          </div>
          <div class="p-3 bg-blue-50 rounded-full text-blue-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border-l-4 border-green-500 p-6 flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500">Admin Terdaftar</p>
            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalAdmins }}</p>
          </div>
          <div class="p-3 bg-green-50 rounded-full text-green-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border-l-4 border-purple-500 p-6 flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500">Hari Ini</p>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ date('d M Y') }}</p>
          </div>
          <div class="p-3 bg-purple-50 rounded-full text-purple-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
        </div>
      </div>

      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Data Wisata Terbaru</h3>
        <a href="{{ route('spots.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-md">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          Tambah Data Baru
        </a>
      </div>

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
              <tr>
                <th scope="col" class="px-6 py-4 font-bold">Gambar</th>
                <th scope="col" class="px-6 py-4 font-bold">Nama Wisata</th>
                <th scope="col" class="px-6 py-4 font-bold">Alamat</th>
                <th scope="col" class="px-6 py-4 font-bold text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($latestSpots as $spot)
              <tr class="bg-white border-b hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  @if($spot->image)
                  <img src="{{ asset('storage/' . $spot->image) }}" class="w-16 h-10 object-cover rounded shadow-sm" alt="Thumbnail">
                  @else
                  <div class="w-16 h-10 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Pic</div>
                  @endif
                </td>
                <td class="px-6 py-4 font-medium text-gray-900">
                  {{ $spot->name }}
                </td>
                <td class="px-6 py-4">
                  {{ Str::limit($spot->address, 40) }}
                </td>
                <td class="px-6 py-4 text-center space-x-2">
                  <a href="{{ route('spots.edit', $spot->id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium transition">Edit</a>

                  <form id="delete-form-{{ $spot->id }}" action="{{ route('spots.destroy', $spot->id) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')

                    <button type="button" onclick="confirmDelete({{ $spot->id }})" class="text-red-500 hover:text-red-700 font-medium transition ml-2">
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p>Belum ada data tempat wisata.</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
          <a href="{{ route('spots.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold hover:underline">
            Lihat Semua Data &rarr;
          </a>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>

<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data yang dihapus tidak dapat dikembalikan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33', // Merah untuk tombol hapus
      cancelButtonColor: '#3085d6', // Biru untuk batal
      confirmButtonText: 'Ya, Hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        // Cari form berdasarkan ID unik lalu submit manual
        document.getElementById('delete-form-' + id).submit();
      }
    })
  }
</script>
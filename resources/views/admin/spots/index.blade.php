<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-bold text-xl text-gray-800 leading-tight">
        {{ __('Kelola Semua Wisata') }}
      </h2>
      <a href="{{ route('spots.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition transform hover:-translate-y-0.5 text-sm">
        + Tambah Data Baru
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 p-6">

        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
              <tr>
                <th scope="col" class="px-6 py-4 font-bold text-center w-10">No</th>
                <th scope="col" class="px-6 py-4 font-bold">Gambar</th>
                <th scope="col" class="px-6 py-4 font-bold">Nama Wisata & Lokasi</th>
                <th scope="col" class="px-6 py-4 font-bold text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @forelse($spots as $index => $spot)
              <tr class="bg-white hover:bg-gray-50 transition">
                <td class="px-6 py-4 text-center font-medium text-gray-900">
                  {{ $spots->firstItem() + $index }}
                </td>
                <td class="px-6 py-4 w-32">
                  @if($spot->image)
                  <img src="{{ asset('storage/' . $spot->image) }}" class="w-24 h-16 object-cover rounded-lg shadow-sm border border-gray-200" alt="Thumbnail">
                  @else
                  <div class="w-24 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400 border border-gray-200">
                    No Image
                  </div>
                  @endif
                </td>
                <td class="px-6 py-4">
                  <div class="font-bold text-gray-800 text-base mb-1">{{ $spot->name }}</div>
                  <div class="text-xs text-gray-500 flex items-center gap-1 mb-2">
                    <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ Str::limit($spot->address, 50) }}
                  </div>
                  <p class="text-gray-600 line-clamp-2 text-xs leading-relaxed">
                    {{ Str::limit($spot->description, 100) }}
                  </p>
                </td>
                <td class="px-6 py-4 text-center">
                  <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('spots.edit', $spot->id) }}" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition" title="Edit Data">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                      </svg>
                    </a>

                    <form id="delete-form-{{ $spot->id }}" action="{{ route('spots.destroy', $spot->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button type="button" onclick="confirmDelete({{ $spot->id }})" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition" title="Hapus Data">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="px-6 py-12 text-center text-gray-400 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <p class="font-medium">Belum ada data tempat wisata.</p>
                    <a href="{{ route('spots.create') }}" class="text-blue-600 hover:underline text-sm mt-1">Tambah data sekarang</a>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-6">
          {{ $spots->links() }}
        </div>

      </div>
    </div>
  </div>

  <script>
    function confirmDelete(id) {
      Swal.fire({
        title: 'Hapus data ini?',
        text: "Data yang dihapus tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('delete-form-' + id).submit();
        }
      })
    }
  </script>
</x-app-layout>
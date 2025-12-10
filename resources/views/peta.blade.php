<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Peta Wisata - GIS Kupang</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Custom Scrollbar agar rapi */
    .scroller::-webkit-scrollbar {
      width: 6px;
    }

    .scroller::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    .scroller::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 10px;
    }

    .scroller::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
</head>

<body class="bg-gray-100 h-screen flex flex-col overflow-hidden">

  <nav class="bg-white border-b border-gray-200 h-16 flex-none flex items-center justify-between px-6 shadow-sm z-20">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.553-.894L15 7m0 13V7"></path>
        </svg>
      </div>
      <h1 class="font-bold text-lg text-slate-800">PETA SEBARAN WISATA</h1>
    </div>
    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-blue-600 transition">
      Kembali ke Beranda
    </a>
  </nav>

  <div x-data="{ 
            activeSpot: {{ $spots->first() }},
            selectSpot(spot) {
                this.activeSpot = spot;
            }
         }"
    class="flex flex-1 overflow-hidden">

    <aside class="w-full md:w-1/3 lg:w-1/4 bg-white border-r border-gray-200 flex flex-col z-10">
      <div class="p-4 border-b border-gray-100 bg-gray-50">
        <h2 class="font-bold text-slate-700">Daftar Lokasi ({{ $spots->count() }})</h2>
        <p class="text-xs text-slate-400">Pilih lokasi untuk melihat peta</p>
      </div>

      <div class="flex-1 overflow-y-auto scroller p-2 space-y-2">
        @foreach($spots as $spot)
        <div @click="selectSpot({{ $spot }})"
          class="cursor-pointer p-3 rounded-xl transition duration-200 border border-transparent hover:bg-blue-50 hover:border-blue-100 flex gap-3 items-center group"
          :class="{ 'bg-blue-50 border-blue-200 ring-1 ring-blue-200': activeSpot.id === {{ $spot->id }} }">

          <div class="w-12 h-12 flex-shrink-0 bg-gray-200 rounded-lg overflow-hidden">
            @if($spot->image)
            <img src="{{ asset('storage/' . $spot->image) }}" class="w-full h-full object-cover">
            @else
            <div class="w-full h-full flex items-center justify-center text-xs text-gray-400">IMG</div>
            @endif
          </div>

          <div class="overflow-hidden">
            <h3 class="font-bold text-sm text-slate-800 truncate group-hover:text-blue-700">{{ $spot->name }}</h3>
            <p class="text-xs text-slate-500 truncate">{{ $spot->address }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </aside>

    <main class="flex-1 bg-gray-100 relative flex flex-col">

      <div class="flex-1 w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-none"
        x-html="activeSpot.map_iframe">
      </div>

      <div class="absolute bottom-6 left-6 right-6 md:left-auto md:right-6 md:w-96 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-2xl border border-white/50 transition-all duration-300"
        x-show="activeSpot"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-10"
        x-transition:enter-end="opacity-100 translate-y-0">

        <h2 class="text-2xl font-bold text-slate-900 mb-1" x-text="activeSpot.name"></h2>

        <div class="flex items-start gap-2 text-sm text-slate-500 mb-4">
          <svg class="w-4 h-4 mt-0.5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
          <span x-text="activeSpot.address"></span>
        </div>

        <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 mb-4">
          <p class="text-slate-600 text-sm leading-relaxed line-clamp-3" x-text="activeSpot.description"></p>
        </div>

      </div>

    </main>
  </div>

</body>

</html>
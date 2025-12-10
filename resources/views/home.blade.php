<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GIS Wisata Kota Kupang</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .glass-nav {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }
  </style>
</head>

<body class="bg-gray-50 text-slate-800 antialiased">

  <nav class="fixed w-full z-50 transition-all duration-300 glass-nav shadow-sm" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-20 items-center">
        <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer" onclick="window.location.href='/'">
          <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.553-.894L15 7m0 13V7"></path>
            </svg>
          </div>
          <div>
            <h1 class="font-bold text-xl tracking-tight text-slate-900 leading-none">GIS KUPANG</h1>
            <span class="text-xs text-blue-600 font-semibold tracking-wide">SMART TOURISM</span>
          </div>
        </div>

        <div class="hidden md:flex space-x-8 items-center">
          <a href="#home" class="text-slate-600 hover:text-blue-600 font-medium transition">Beranda</a>
          <a href="#explore" class="text-slate-600 hover:text-blue-600 font-medium transition">Destinasi</a>
          <a href="{{ route('peta') }}" class="text-slate-600 hover:text-blue-600 font-medium transition">Peta Sebaran</a>
        </div>

        <div class="hidden md:flex items-center space-x-3">
          @if (Route::has('login'))
          @auth
          <a href="{{ url('/dashboard') }}" class="bg-slate-900 text-white px-5 py-2.5 rounded-full font-medium hover:bg-slate-800 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            Dashboard
          </a>
          @else
          <a href="{{ route('login') }}" class="text-slate-600 font-medium hover:text-blue-600 px-4">Masuk</a>
          @if (Route::has('register'))
          <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-full font-medium hover:bg-blue-700 transition shadow-lg shadow-blue-500/30 hover:shadow-xl transform hover:-translate-y-0.5">
            Daftar
          </a>
          @endif
          @endauth
          @endif
        </div>

        <div class="md:hidden flex items-center">
          <button @click="open = !open" class="text-slate-600 hover:text-slate-900 focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div x-show="open" x-cloak class="md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full">
      <div class="px-4 pt-2 pb-4 space-y-1">
        <a href="#home" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-blue-600 hover:bg-blue-50">Beranda</a>
        <a href="#explore" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-blue-600 hover:bg-blue-50">Destinasi</a>
        <div class="border-t border-gray-100 my-2"></div>
        @if (Route::has('login'))
        @auth
        <a href="{{ url('/dashboard') }}" class="block w-full text-center px-3 py-2 rounded-md text-base font-medium bg-slate-900 text-white">Dashboard</a>
        @else
        <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:text-blue-600">Masuk</a>
        @endauth
        @endif
      </div>
    </div>
  </nav>

  <section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2073&q=80" alt="Pantai Kupang" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/70 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 backdrop-blur-sm mb-6">
          <span class="flex h-2 w-2 rounded-full bg-blue-400 animate-pulse"></span>
          <span class="text-sm font-medium text-blue-100">Sistem Informasi Geografis v1.0</span>
        </div>
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
          Eksplorasi Pesona <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-teal-400">Kota Kupang</span>
        </h1>
        <p class="text-lg text-slate-300 mb-8 leading-relaxed max-w-lg">
          Temukan lokasi wisata tersembunyi, pantai eksotis, dan kuliner legendaris melalui pemetaan digital interaktif.
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
          <a href="#explore" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-semibold transition shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2">
            Mulai Jelajah
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
          </a>
          <a href="#" class="px-8 py-4 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white rounded-full font-semibold transition flex items-center justify-center">
            Lihat Peta Lengkap
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="py-10 bg-white border-b border-slate-100 -mt-10 relative z-20 mx-4 md:mx-auto max-w-7xl rounded-2xl shadow-xl">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 px-8 text-center divide-x divide-slate-100">
      <div>
        <p class="text-3xl font-bold text-slate-800">{{ $spots->count() }}</p>
        <p class="text-sm text-slate-500 mt-1 uppercase tracking-wider font-semibold">Destinasi</p>
      </div>
      <div>
        <p class="text-3xl font-bold text-slate-800">6</p>
        <p class="text-sm text-slate-500 mt-1 uppercase tracking-wider font-semibold">Kecamatan</p>
      </div>
      <div>
        <p class="text-3xl font-bold text-slate-800">24/7</p>
        <p class="text-sm text-slate-500 mt-1 uppercase tracking-wider font-semibold">Akses Peta</p>
      </div>
      <div>
        <p class="text-3xl font-bold text-blue-600">GIS</p>
        <p class="text-sm text-slate-500 mt-1 uppercase tracking-wider font-semibold">Teknologi</p>
      </div>
    </div>
  </section>

  <main id="explore" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

    <div class="flex justify-between items-end mb-12">
      <div>
        <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Destinasi Populer</h2>
        <p class="mt-4 text-slate-500 max-w-2xl">Jelajahi berbagai tempat menarik yang telah kami kurasi khusus untuk pengalaman liburan terbaik Anda di Kupang.</p>
      </div>
      <div class="hidden md:block">
        <a href="{{ route('peta') }}" class="text-blue-600 font-semibold hover:text-blue-800 flex items-center gap-1">
          Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
          </svg>
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      @forelse($spots as $spot)
      <div class="group bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-slate-100 overflow-hidden flex flex-col h-full hover:-translate-y-1">

        <div class="relative h-56 overflow-hidden">
          <div class="absolute inset-0 bg-slate-900/10 group-hover:bg-transparent transition z-10"></div>
          @if($spot->image)
          <img src="{{ asset('storage/' . $spot->image) }}" alt="{{ $spot->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
          @else
          <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
          </div>
          @endif
          <div class="absolute top-4 right-4 z-20">
            <span class="bg-white/90 backdrop-blur text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
              Wisata
            </span>
          </div>
        </div>

        <div class="p-6 flex-grow flex flex-col">
          <div class="mb-4">
            <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition">{{ $spot->name }}</h3>
            <div class="flex items-center text-slate-500 text-sm">
              <svg class="w-4 h-4 mr-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              {{ $spot->address }}
            </div>
          </div>

          <p class="text-slate-600 text-sm line-clamp-3 mb-6 leading-relaxed flex-grow">
            {{ $spot->description }}
          </p>

          <div class="mt-auto">
            <div class="text-xs font-semibold text-slate-400 mb-2 uppercase tracking-wider flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.553-.894L15 7m0 13V7"></path>
              </svg>
              Lokasi
            </div>
            <div class="w-full h-40 rounded-lg overflow-hidden bg-slate-100 shadow-inner border border-slate-200 [&>iframe]:w-full [&>iframe]:h-full grayscale hover:grayscale-0 transition duration-500">
              {!! $spot->map_iframe !!}
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-span-full py-20 text-center">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-50 mb-6">
          <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900">Belum Ada Data</h3>
        <p class="text-slate-500 mt-2 max-w-md mx-auto">Database tempat wisata masih kosong. Silahkan login ke dashboard admin untuk mulai mengisi data.</p>
      </div>
      @endforelse

    </div>
  </main>

  <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
        <div class="col-span-1 md:col-span-2">
          <h2 class="text-2xl font-bold text-white mb-4">GIS KUPANG</h2>
          <p class="text-slate-400 max-w-sm">Platform pemetaan digital untuk mempromosikan pariwisata Kota Kupang dan sekitarnya kepada dunia.</p>
        </div>
        <div>
          <h3 class="text-white font-semibold mb-4">Tautan</h3>
          <ul class="space-y-2">
            <li><a href="#" class="hover:text-blue-400 transition">Beranda</a></li>
            <li><a href="#" class="hover:text-blue-400 transition">Tentang Kami</a></li>
            <li><a href="#" class="hover:text-blue-400 transition">Kontak</a></li>
          </ul>
        </div>
        <div>
          <h3 class="text-white font-semibold mb-4">Kontak</h3>
          <ul class="space-y-2 text-sm">
            <li>Dinas Pariwisata Kupang</li>
            <li>Jl. Frans Seda No. 12</li>
            <li>info@kupang-tourism.id</li>
          </ul>
        </div>
      </div>
      <div class="border-t border-slate-800 pt-8 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} GIS Wisata Kota Kupang. Dibuat dengan <span class="text-red-500">❤</span> menggunakan Laravel 11.
      </div>
    </div>
  </footer>

</body>

</html>
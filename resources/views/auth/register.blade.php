<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - GIS Wisata Kupang</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
  </style>
</head>

<body class="bg-white">

  <div class="flex min-h-screen">

    <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900">
      <img src="https://ik.imagekit.io/tvlk/blog/2024/03/shutterstock_2070763865.jpg"
        class="absolute inset-0 w-full h-full object-cover opacity-60"
        alt="Pantai Lasiana Kupang">

      <div class="relative z-10 w-full flex flex-col justify-between p-12 text-white">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.553-.894L15 7m0 13V7"></path>
            </svg>
          </div>
          <span class="font-bold text-lg tracking-wide">GIS KUPANG</span>
        </div>

        <div>
          <h2 class="text-4xl font-bold mb-4">Bergabunglah Bersama Kami</h2>
          <p class="text-blue-100 text-lg max-w-md">Daftarkan diri Anda untuk mulai berkontribusi dan mengakses informasi lengkap seputar pariwisata Kota Kupang.</p>
        </div>

        <div class="text-sm text-blue-200">
          &copy; {{ date('Y') }} Dinas Pariwisata & Kebudayaan.
        </div>
      </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50 overflow-y-auto h-screen">
      <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-gray-100 my-auto">

        <div class="lg:hidden flex justify-center mb-6">
          <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0121 18.382V7.618a1 1 0 01-.553-.894L15 7m0 13V7"></path>
            </svg>
          </div>
        </div>

        <div class="text-center mb-8">
          <h1 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h1>
          <p class="text-slate-500 mt-2">Lengkapi data diri Anda di bawah ini.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
          @csrf

          <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none placeholder-gray-400 text-slate-800"
              placeholder="Nama Anda">
            @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none placeholder-gray-400 text-slate-800"
              placeholder="nama@email.com">
            @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none placeholder-gray-400 text-slate-800"
              placeholder="Minimal 8 karakter">
            @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none placeholder-gray-400 text-slate-800"
              placeholder="Ulangi password">
            @error('password_confirmation')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="pt-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 duration-200">
              Daftar Sekarang
            </button>
          </div>

          <div class="mt-6 text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk disini</a>
            <div class="mt-4 border-t border-gray-200 pt-4">
              <a href="{{ route('home') }}" class="text-slate-400 hover:text-slate-600 flex items-center justify-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Beranda
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
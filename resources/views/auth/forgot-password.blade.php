<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password - GIS Wisata Kupang</title>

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
      <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
        class="absolute inset-0 w-full h-full object-cover opacity-60"
        alt="Laut Kupang">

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
          <h2 class="text-4xl font-bold mb-4">Pemulihan Akun</h2>
          <p class="text-blue-100 text-lg max-w-md">Keamanan akun Anda adalah prioritas kami. Ikuti langkah mudah untuk mendapatkan kembali akses Anda.</p>
        </div>

        <div class="text-sm text-blue-200">
          &copy; {{ date('Y') }} Dinas Pariwisata & Kebudayaan.
        </div>
      </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
      <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-gray-100">

        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 mb-4 text-blue-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
            </svg>
          </div>
          <h1 class="text-2xl font-bold text-slate-900">Lupa Password?</h1>
          <p class="text-slate-500 mt-2 text-sm">
            Jangan khawatir. Masukkan email yang terdaftar dan kami akan mengirimkan link untuk mereset password Anda.
          </p>
        </div>

        @if (session('status'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium flex items-center gap-2">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
          @csrf

          <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition duration-200 outline-none placeholder-gray-400 text-slate-800"
              placeholder="nama@email.com">
            @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 duration-200">
            Kirim Link Reset Password
          </button>

          <div class="mt-6 text-center text-sm border-t border-gray-200 pt-6">
            <a href="{{ route('login') }}" class="text-slate-500 hover:text-blue-600 font-medium flex items-center justify-center gap-2 transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              Kembali ke Halaman Login
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>
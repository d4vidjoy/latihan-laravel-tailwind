<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('judul', 'Website Syuja')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen">

  <nav class="bg-white shadow-sm sticky top-0 z-50" x-data="{ open: false }"> 
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">S</div>
                <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">Syuja Dev</a>
            </div>

            <div class="hidden md:flex items-center space-x-8 text-gray-600 font-medium">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
                <a href="{{ route('about') }}" class="hover:text-blue-600 transition">Tentang</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-600 transition">Kontak</a>

                <div class="h-6 w-px bg-gray-300"></div>

                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-800 hover:text-blue-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 font-bold hover:text-red-800 text-sm">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-800 hover:text-blue-600">Log in</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition shadow-md">Register</a>
                @endauth
            </div>

            <div class="md:hidden">
                <button @click="open = !open" type="button" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

        </div>
    </div>

    <div x-show="open" x-transition:enter="duration-200 ease-out" x-transition:leave="duration-200 ease-in" class="md:hidden bg-gray-50 border-t border-gray-200 pb-3">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-200">Beranda</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-200">Tentang</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-200">Kontak</a>
        </div>
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="px-5 space-y-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-left text-base font-medium text-gray-700 hover:text-blue-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left text-base font-medium text-red-600 hover:text-red-800">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-left text-base font-medium text-gray-700 hover:text-blue-600">Log in</a>
                    <a href="{{ route('register') }}" class="block w-full text-center bg-blue-600 text-white py-2 mt-2 rounded-md font-medium hover:bg-blue-700">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

  <main class="flex-grow">
      
    {{-- Kode Notifikasi SweetAlert (Ini sudah benar) --}}
    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: {!! json_encode(session('success')) !!}, 
            showConfirmButton: false,
            timer: 3000 
        });
    </script>
    @endif

    {{-- 👇👇 TAMBAHKAN KEMBALI BARIS PENTING INI 👇👇 --}}
    @yield('isi_halaman')

    </main>

  <footer class="bg-gray-800 text-white py-6 mt-10 text-center">
      <p>&copy; 2025 Syuja Dev.</p>
  </footer>

</body>
</html>
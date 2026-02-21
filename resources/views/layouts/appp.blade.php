<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Kedai Dimsum')</title>

    <!-- Vite - Laravel 12 -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Optional: favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" />

    <!-- Nunito Font -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

</head>
<body class="font-sans antialiased text-gray-800">

    {{-- NAVBAR --}}
    <header class="bg-gradient-to-r from-yellow-50 to-yellow-100 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                         <div class="w-12 h-12 flex items-center justify-center">
                        <img src="{{ asset('img/logo.png') }}" 
                             alt="Kedai Dimsum Logo" 
                             class="w-12 h-12 object-contain rounded-full shadow-md hover:scale-105 transition">
                    </div>
                        <div class="hidden sm:block">
                            <span class="block font-bold text-lg">Kedai Dimsum</span>
                            <span class="block text-sm text-slate-600">Dimsumnya nikmat, senyumnya selalu</span>
                        </div>
                    </a>
                </div>


                <nav class="hidden md:flex items-center gap-6">
                    <a href="#" class="text-slate-900 hover:text-slate-900">Home</a>
                    <a href="#menu" class="text-slate-700 hover:text-slate-900">Menu</a>
                    <a href="#about" class="text-slate-700 hover:text-slate-900">About</a>
                    <a href="#testimoni" class="text-slate-700 hover:text-slate-900">Testimoni</a>
                    <a href="{{ route('login') }}" class="block px-4 py-2 bg-orange-500 text-white rounded-lg text-center hover:bg-yellow-600 transition"> Order Now </a>

                </nav>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobileMenuButton" class="p-2 rounded-md focus:outline-none focus:ring">
                        <svg id="menuOpenIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        </svg>
                        <svg id="menuCloseIcon" xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobileMenu" class="md:hidden hidden border-t">
            <div class="px-4 pt-4 pb-6 space-y-3">
                <a href="#" class="block text-slate-700">Home</a>
                <a href="#menu" class="block text-slate-700">Menu</a>
                <a href="#about" class="block text-slate-700">About</a>
                <a href="#testimoni" class="block text-slate-700">Testimoni</a>
                <a href="{{ route('login') }}" class="block px-4 py-2 bg-orange-500 text-white rounded-lg text-center hover:bg-yellow-600 transition"> Order Now </a>
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-900 text-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-yellow-500 flex items-center justify-center text-white text-lg font-bold">KD</div>
                        <div>
                            <h4 class="font-bold text-white">Kedai Dimsum</h4>
                            <p class="text-sm text-slate-300">Dimsumnya nikmat, senyumnya selalu.</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-slate-400">Jl. Contoh No.1, Kota Contoh — buka setiap hari 10:00–21:00</p>
                </div>

                <div>
                    <h5 class="font-semibold mb-3">Menu Populer</h5>
                    <ul class="text-sm space-y-2 text-slate-300">
                        <li>Dimsum Udang</li>
                        <li>Siomay Ayam</li>
                        <li>Bakpao Isi Kacang</li>
                        <li>Pangsit Goreng</li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-semibold mb-3">Kontak</h5>
                    <p class="text-sm text-slate-300">Telp: (021) 123-4567</p>
                    <p class="text-sm text-slate-300 mt-2">Follow kami:</p>
                    <div class="flex items-center gap-3 mt-3">
                        <a href="#" class="text-slate-300 hover:text-white">Instagram</a>
                        <a href="#" class="text-slate-300 hover:text-white">Facebook</a>
                        <a href="#" class="text-slate-300 hover:text-white">TikTok</a>
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-700 pt-6 text-center text-sm text-slate-400">
                &copy; {{ date('Y') }} Kedai Dimsum — All rights reserved.
            </div>
        </div>
    </footer>

    {{-- Minimal JS for mobile menu toggle - this uses the compiled app.js but kept inline as fallback --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('mobileMenuButton');
            const menu = document.getElementById('mobileMenu');
            const openIcon = document.getElementById('menuOpenIcon');
            const closeIcon = document.getElementById('menuCloseIcon');

            if (!btn) return;

            btn.addEventListener('click', () => {
                const isHidden = menu.classList.toggle('hidden');
                // toggle icons: show close when menu visible
                if (menu.classList.contains('hidden')) {
                    openIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                } else {
                    openIcon.classList.add('hidden');
                    closeIcon.classList.remove('hidden');
                }
            });
        });
    </script>
</body>
</html>

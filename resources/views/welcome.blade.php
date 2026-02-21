@extends('layouts.appp')

@section('title', 'Kedai Dimsum')

@section('content')
    {{-- HERO SECTION --}}
    <section class="bg-gradient-to-r from-orange-100 to-orange-50 py-16 md:py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 text-center md:text-left animate-fade-in-left">
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight">
                    Nikmati Dimsum Lezat <br class="hidden md:block"> di <span class="text-orange-500">Kedai Dimsum</span>
                </h1>
                <p class="mt-4 text-slate-600 text-lg">
                    Rasakan kelezatan dimsum autentik dengan cita rasa oriental.<br>
                    Disajikan hangat setiap hari dengan senyum terbaik kami.
                </p>
                <div class="mt-6 flex justify-center md:justify-start gap-4">
                    <a href="#menu" class="px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg shadow hover:bg-orange-600 transition transform hover:scale-105">Lihat Menu</a>
                    <a href="#about" class="px-6 py-3 border border-orange-500 text-orange-600 font-semibold rounded-lg hover:bg-orange-50 transition transform hover:scale-105">Tentang Kami</a>
                </div>
            </div>
            <div class="flex-1 animate-fade-in-right">
                <img src="https://jatengtravelguide.info/images/1684815205.png"
                     alt="Kedai Dimsum Hero" class="rounded-3xl shadow-lg w-full max-w-md mx-auto hover:scale-105 transition-transform duration-500">
            </div>
        </div>
    </section>

<!-- Categories Section -->
<section id="categories" class="py-20 bg-white fade-in">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-extrabold mb-12 text-gray-900">Kategori Popular</h3>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 justify-items-center">
            @php
                $categories = [
                  ['Dimsum Kukus', '88 menu', asset('img/logo.png')],
                  ['Dimsum Goreng', '65 menu', asset('img/logo.png')],
                  ['Minuman Segar', '40 minuman', asset('img/logo.png')],
                  ['Paket mantap', '40 minuman', asset('img/logo.png')],
                ];
            @endphp

            @foreach($categories as $cat)
                <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer w-48">
                    <div class="bg-orange-50 w-20 h-20 flex items-center justify-center mx-auto rounded-full mb-4 shadow-inner">
                        <img src="{{ $cat[2] }}" alt="{{ $cat[0] }}" class="w-16 h-16 object-cover rounded-full">
                    </div>
                    <h4 class="font-bold text-gray-800">{{ $cat[0] }}</h4>
                    <p class="text-sm text-gray-500">{{ $cat[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="bg-orange-50 py-20 fade-in">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <p class="uppercase tracking-widest text-orange-500 font-semibold mb-3">Hidangan Spesial</p>
        <h3 class="text-3xl font-extrabold mb-12 text-gray-900">Hidangan Istimewa dari Menu Kami</h3>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @php
                $menus = [
                    ['Dimsum Ayam Spesial', 'Rp 25.000', asset('img/logo.png'), 4.9],
                    ['Dimsum Udang Premium', 'Rp 30.000', asset('img/logo.png'), 4.8],
                    ['Dimsum Keju Lumer', 'Rp 28.000', asset('img/logo.png'), 4.7],
                    ['Dimsum Sapi Lada Hitam', 'Rp 32.000', asset('img/logo.png'), 4.6],
                    ['Dimsum Sayur Sehat', 'Rp 22.000', asset('img/logo.png'), 4.5],
                    ['Dimsum Nori Jepang', 'Rp 35.000', asset('img/logo.png'), 4.9],
                ];
            @endphp

            @foreach($menus as $menu)
                <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden">
                    <div class="relative">
                        <img src="{{ $menu[2] }}" alt="{{ $menu[0] }}" class="w-full h-56 object-cover">
                        <div class="absolute top-3 right-3 bg-orange-500 text-white text-xs px-3 py-1 rounded-full shadow">
                            ⭐ {{ $menu[3] }}
                        </div>
                    </div>
                    <div class="p-6 text-left">
                        <h4 class="text-lg font-bold text-gray-800 mb-2">{{ $menu[0] }}</h4>
                        <p class="text-orange-500 font-semibold mb-3">{{ $menu[1] }}</p>
                       <a href="{{ route('login') }}" 
                        class="block text-center w-full bg-orange-500 text-white py-2 rounded-lg font-medium hover:bg-orange-600 transition">
                        Pesan Sekarang
                      </a>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

    {{-- ABOUT US --}}
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid md:grid-cols-2 gap-10 items-center">
            <img src="https://tse4.mm.bing.net/th/id/OIP.aKpV18bP_0Q0_74QQRZ1hwHaE8?pid=Api&P=0&h=180" alt="Tentang Kedai Dimsum" class="rounded-3xl shadow-lg hover:scale-105 transition-transform duration-500 animate-fade-in-left">
            <div class="animate-fade-in-right">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Tentang Kedai Dimsum</h2>
                <p class="text-slate-600 leading-relaxed">
                    Kedai Dimsum berdiri dengan cinta terhadap cita rasa oriental. Kami percaya setiap gigitan dimsum adalah
                    pengalaman yang membawa kehangatan dan kebahagiaan. Semua bahan kami pilih dengan cermat, dimasak segar setiap hari,
                    agar pelanggan selalu menikmati kelezatan terbaik.
                </p>
                <p class="mt-4 text-slate-600">
                    Kami siap melayani Anda dengan senyum, kecepatan, dan rasa yang tak terlupakan.
                </p>
                <a href="#contact" class="mt-6 inline-block px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg shadow hover:bg-orange-600 transition transform hover:scale-105">Hubungi Kami</a>
            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    <section id="testimoni" class="py-20 bg-orange-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-2">Apa Kata Mereka</h2>
            <p class="text-slate-500 mb-10">Beberapa testimoni pelanggan kami yang puas!</p>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach ([
                    ['name' => 'Rina', 'text' => 'Dimsumnya lembut dan gurih banget! Selalu pesan tiap minggu.'],
                    ['name' => 'Budi', 'text' => 'Harga bersahabat, rasa luar biasa! Pangsit gorengnya juara.'],
                    ['name' => 'Siska', 'text' => 'Tempatnya cozy, cocok buat nongkrong bareng teman sambil makan dimsum.'],
                ] as $testi)
                    <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center text-center animate-fade-in-up hover:shadow-lg transition">
                        <img src="https://source.unsplash.com/random/200x200?person,{{ $testi['name'] }}" alt="{{ $testi['name'] }}" class="w-20 h-20 rounded-full object-cover mb-4 shadow">
                        <p class="text-slate-600 italic mb-4">“{{ $testi['text'] }}”</p>
                        <span class="font-semibold text-slate-900">{{ $testi['name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTACT CTA --}}
    <section id="contact" class="py-20 bg-orange-500 text-white text-center">
        <div class="max-w-3xl mx-auto px-6 animate-fade-in-up">
            <h2 class="text-3xl font-bold mb-4">Siap Menikmati Dimsum Kami?</h2>
            <p class="mb-6">Pesan sekarang atau datang langsung ke Kedai Dimsum terdekat dan rasakan kelezatan sesungguhnya!</p>
            <a href="https://wa.me/6281234567890" class="inline-block px-8 py-3 bg-white text-orange-600 font-semibold rounded-lg shadow hover:bg-orange-50 transition transform hover:scale-105">Pesan via WhatsApp</a>
        </div>
    </section>

    {{-- ANIMATION STYLES --}}
    <style>
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fade-in-left {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fade-in-right {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out both;
        }
        .animate-fade-in-left {
            animation: fade-in-left 0.8s ease-out both;
        }
        .animate-fade-in-right {
            animation: fade-in-right 0.8s ease-out both;
        }
    </style>
@endsection

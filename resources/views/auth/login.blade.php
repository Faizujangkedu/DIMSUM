<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimsum Login</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="bg-gradient-to-b from-black to-orange-900 min-h-screen flex flex-col justify-center items-center text-white font-sans relative">

    <!-- ✅ TOAST NOTIFIKASI LOGOUT -->
    @if (session('status'))
        <div 
            x-data="{ show: true }" 
            x-show="show" 
            x-init="setTimeout(() => show = false, 3000)" 
            class="fixed top-5 right-5 z-[9999] bg-green-600 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition transform duration-500"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
        >
            ✅ {{ session('status') }}
        </div>
    @endif

    <!-- 🔹 Header -->
    <div class="absolute top-8 right-8 flex space-x-4">
        <a href="{{ route('login') }}" class="bg-orange-600 px-5 py-2 rounded-full font-semibold hover:bg-orange-700 transition">Login</a>
        <a href="{{ route('register') }}" class="bg-gray-800 px-5 py-2 rounded-full hover:bg-gray-700 transition">Signup</a>
    </div>

    <!-- 🔹 Container utama -->
    <div class="flex flex-col md:flex-row justify-center items-center w-full md:w-3/4 px-6">
        
        <!-- 🔸 Kiri (Form Login) -->
        <div class="bg-gray-800 bg-opacity-90 rounded-3xl shadow-2xl p-10 md:w-1/2 w-full max-w-md text-center">
            <div class="mb-6">
               <img src="https://img.freepik.com/free-vector/cute-happy-smiling-dim-sum-flat-cartoon-character-illustration_92289-772.jpg?w=2000" 
                    alt="Dimsum Logo" 
                    class="mx-auto w-16 h-16 rounded-full shadow-lg">
            </div> 
            <h2 class="text-2xl font-bold mb-8">KEDAI DIMSUM</h2>

            @if ($errors->any())
                <div class="text-red-400 text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" 
                    class="w-full px-5 py-3 rounded-full text-gray-800 focus:ring-2 focus:ring-blue-500 focus:outline-none" required autofocus>

                <input type="password" name="password" placeholder="Password" 
                    class="w-full px-5 py-3 rounded-full text-gray-800 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>

                <div class="flex justify-between text-sm text-gray-400">
                    <label>
                        <input type="checkbox" name="remember" class="mr-2"> Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="hover:text-white">Forgot password?</a>
                </div>

                <button type="submit" 
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-3 rounded-full transition">
                    Login →
                </button>
            </form>
        </div>

        <!-- 🔹 Kanan (Info section) -->
        <div class="md:w-1/2 text-center mt-10 md:mt-0 md:ml-10">
            <h1 class="text-5xl font-extrabold mb-6 leading-tight">Food Website<br>
                <span class="text-orange-400">Login Page</span>
            </h1>
            <p class="text-lg text-gray-300 mb-10">Enjoy your dimsum, anytime!</p>
            <a href="{{ route('register') }}" 
                class="bg-orange-600 hover:bg-orange-700 px-8 py-3 rounded-full font-semibold transition">
                Join Now
            </a>
        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dimsum Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-red-500">🍱 Dimsum Admin Panel</h1>

        <div class="flex items-center gap-3">
            <span class="text-gray-700">👤 {{ Auth::user()->name ?? 'Admin' }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <!-- Main Section -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md min-h-screen p-6">
            <nav class="space-y-4 text-gray-700 font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="block hover:text-red-500 {{ request()->routeIs('admin.dashboard') ? 'text-red-500 font-bold' : '' }}">
                   📊 Dashboard
                </a>
                <a href="{{ route('admin.menus') }}"
                   class="block hover:text-red-500 {{ request()->routeIs('admin.menus*') ? 'text-red-500 font-bold' : '' }}">
                   🍽️ Manage Menus
                </a>
                <a href="{{ route('admin.orders') }}"
                   class="block hover:text-red-500 {{ request()->routeIs('admin.orders*') ? 'text-red-500 font-bold' : '' }}">
                   🧾 Orders
                </a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-grow p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>

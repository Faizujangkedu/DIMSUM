<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Kedai Dimsum</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- 🔹 NAVBAR -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-red-600">🍜 Kedai Dimsum Admin</h1>
        <div class="flex items-center gap-3">
            <span class="text-gray-700">👤 {{ Auth::user()->name ?? 'Admin' }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Logout
                </button>
        </form>
        
    </header>

    <div class="flex">
        <!-- 🔸 SIDEBAR -->
        <aside class="w-64 bg-white min-h-screen p-6 shadow-md">
            <ul class="space-y-4 font-medium text-gray-700">
                <li><a href="{{ route('admin.dashboard') }}" class="block text-red-500 font-semibold">📊 Dashboard</a></li>
                <li><a href="{{ route('admin.menus') }}" class="block hover:text-red-500">🍽️ Manage Menus</a></li>
                <li><a href="{{ route('admin.orders') }}" class="block hover:text-red-500">🧾 Orders</a></li>
            </ul>
        </aside>

        <!-- 🔹 MAIN CONTENT -->
        <main class="flex-grow p-8 space-y-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">📊 Admin Dashboard Summary</h2>

            <!-- 🧮 STAT CARDS -->
            <div class="grid grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-md text-center">
                    <h3 class="text-gray-500 text-sm">Total Menu</h3>
                    <p class="text-2xl font-bold text-red-600">{{ $totalMenus }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center">
                    <h3 class="text-gray-500 text-sm">Total Orders</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $totalOrders }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center">
                    <h3 class="text-gray-500 text-sm">Total Users</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $totalUsers }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-md text-center">
                    <h3 class="text-gray-500 text-sm">Total Income</h3>
                    <p class="text-2xl font-bold text-yellow-600">Rp{{ number_format($totalIncome, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- 📈 SALES CHART -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">📅 Sales (7 Days)</h3>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </main>
    </div>

    <!-- 📊 Chart Script -->
    <script>
        const ctx = document.getElementById('salesChart');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dates) !!},
                datasets: [{
                    label: 'Total Sales (Rp)',
                    data: {!! json_encode($totals) !!},
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: true,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                },
                scales: {
                    y: { beginAtZero: true },
                }
            }
        });
    </script>
</body>
</html>

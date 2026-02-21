<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu | Kedai Dimsum Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex justify-between items-center px-8 py-4 bg-white shadow-md">
        <h1 class="text-xl font-bold text-red-600">🍱 Kedai Dimsum Admin</h1>
        <a href="{{ route('admin.menus') }}" class="text-blue-500 hover:underline">⬅ Back to Menu List</a>
    </div>

    <div class="max-w-3xl mx-auto mt-10 bg-white shadow-md rounded-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">➕ Add New Menu</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-2">Menu Name</label>
                <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g., Dimsum Ayam Spesial" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-2">Price (Rp)</label>
                <input type="number" name="price" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="25000" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Delicious steamed dimsum with chicken filling..."></textarea>
            </div>

            <div class="mb-6">
                <label class="block font-medium text-gray-700 mb-2">Menu Image</label>
                <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
                <img id="imagePreview" class="mt-4 hidden w-48 h-48 object-cover rounded-lg border">
            </div>

            <button type="submit" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">
                💾 Save Menu
            </button>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const image = document.getElementById('imagePreview');
            image.src = URL.createObjectURL(event.target.files[0]);
            image.classList.remove('hidden');
        }
    </script>
</body>
</html>



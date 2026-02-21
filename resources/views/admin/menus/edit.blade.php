@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">✏️ Edit Menu</h2>

    <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
            <select name="category" class="w-full border-gray-300 rounded-lg" required>
                <option value="dimsum" {{ $menu->category == 'dimsum' ? 'selected' : '' }}>Dimsum</option>
                <option value="minuman" {{ $menu->category == 'minuman' ? 'selected' : '' }}>Minuman</option>
                <option value="paket" {{ $menu->category == 'paket' ? 'selected' : '' }}>Paket</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Harga</label>
            <input type="number" name="price" value="{{ old('price', $menu->price) }}" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border-gray-300 rounded-lg">{{ old('description', $menu->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Gambar Sekarang</label>
            @if ($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" alt="Menu Image" class="w-24 h-24 object-cover rounded mb-2">
            @else
                <p class="text-gray-500 italic">Belum ada gambar.</p>
            @endif
            <input type="file" name="image" accept="image/*" class="w-full border-gray-300 rounded-lg">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.menus') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">
                🔙 Kembali
            </a>
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                💾 Update
            </button>
        </div>
    </form>
</div>
@endsection

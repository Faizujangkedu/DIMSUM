@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-700">➕ Tambah Menu Baru</h2>

    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Nama Menu</label>
            <input type="text" name="name" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
            <select name="category" class="w-full border-gray-300 rounded-lg" required>
                <option value="dimsum">Dimsum</option>
                <option value="minuman">Minuman</option>
                <option value="paket">Paket</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Harga</label>
            <input type="number" name="price" class="w-full border-gray-300 rounded-lg" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" class="w-full border-gray-300 rounded-lg"></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-1">Gambar</label>
            <input type="file" name="image" accept="image/*" class="w-full border-gray-300 rounded-lg">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection

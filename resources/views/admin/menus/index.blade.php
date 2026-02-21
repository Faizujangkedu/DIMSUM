@extends('layouts.admin')

@section('content')
<div class="flex">

    <!-- Main Content -->
    <main class="flex-grow p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">🍱 Manage Menus</h2>
            <a href="{{ route('admin.menus.create') }}" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                ➕ Add New Menu
            </a>
        </div>

        <!-- Category Tabs -->
        <div class="flex gap-3 mb-6">
            <a href="{{ route('admin.menus', ['category' => 'dimsum']) }}"
               class="px-4 py-2 rounded-lg {{ $category == 'dimsum' ? 'bg-red-500 text-white' : 'bg-gray-100 hover:bg-gray-200' }}">
               🥟 Dimsum
            </a>
            <a href="{{ route('admin.menus', ['category' => 'minuman']) }}"
               class="px-4 py-2 rounded-lg {{ $category == 'minuman' ? 'bg-red-500 text-white' : 'bg-gray-100 hover:bg-gray-200' }}">
               🍹 Minuman
            </a>
            <a href="{{ route('admin.menus', ['category' => 'paket']) }}"
               class="px-4 py-2 rounded-lg {{ $category == 'paket' ? 'bg-red-500 text-white' : 'bg-gray-100 hover:bg-gray-200' }}">
               🍱 Paket
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left">Image</th>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Price</th>
                        <th class="px-6 py-3 text-left">Description</th>
                        <th class="px-6 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-6 py-3">
                            @if ($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" 
                                    alt="{{ $menu->name }}" 
                                    class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400 italic">No Image</span>
                            @endif

                            </td>
                            <td class="px-6 py-3 font-semibold text-gray-700">{{ $menu->name }}</td>
                            <td class="px-6 py-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-gray-600">{{ $menu->description ?? '-' }}</td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('admin.menus.edit', $menu->id) }}" class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500">✏️ Edit</a>
                                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus menu ini?')" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">🗑️ Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-6">Tidak ada menu pada kategori ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>
@endsection

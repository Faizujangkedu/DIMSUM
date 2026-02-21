@foreach ($menus as $menu)
    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
        <img src="{{ $menu->image ? asset('storage/'.$menu->image) : 'https://via.placeholder.com/300x200' }}" 
             alt="{{ $menu->name }}" 
             class="w-full h-40 object-cover">
        <div class="p-4">
            <h3 class="font-semibold text-gray-800">{{ $menu->name }}</h3>
            <p class="text-gray-500 text-sm mb-2">{{ $menu->description ?? 'Delicious dimsum menu' }}</p>
            <div class="flex justify-between items-center">
                <span class="text-blue-600 font-bold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                <!-- pada foreach $menus -->
                <button onclick="addToOrder({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, '{{ $menu->image ? asset('storage/'.$menu->image) : '' }}')" class="bg-blue-600 text-white text-sm px-4 py-1 rounded-full hover:bg-blue-700 transition">
                    Add
                </button>

            </div>
        </div>
    </div>
@endforeach

@if($menus->isEmpty())
    <p class="col-span-2 text-center text-gray-400">Tidak ada menu ditemukan.</p>
@endif

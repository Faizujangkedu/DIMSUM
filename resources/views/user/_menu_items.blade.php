{{-- Partial: list of menu cards — used by initial page and AJAX search --}}
@foreach ($menus as $menu)
    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
        <img
            src="{{ $menu->image ? asset('storage/'.$menu->image) : asset('images/placeholder-food.png') }}"
            alt="{{ $menu->name }}"
            class="w-full h-48 object-cover"
        >
        <div class="p-4">
            <h3 class="font-semibold text-gray-800 text-lg">{{ $menu->name }}</h3>
            <p class="text-sm text-gray-500 mb-4">{{ $menu->description ?? 'Menu enak & fresh' }}</p>

            <div class="flex justify-between items-center">
                <span class="text-blue-600 font-bold">Rp{{ number_format((int)$menu->price, 0, ',', '.') }}</span>

                <button
                    class="bg-blue-600 text-white text-sm px-4 py-1 rounded-full hover:bg-blue-700 transition add-btn"
                    data-id="{{ $menu->id }}"
                    data-name="{{ $menu->name }}"
                    data-price="{{ (int)$menu->price }}"
                    data-image="{{ $menu->image ? asset('storage/'.$menu->image) : '' }}"
                >
                    Add
                </button>
            </div>
        </div>
    </div>
@endforeach

@if($menus->isEmpty())
    <div class="p-4 text-gray-500">Tidak ada menu ditemukan.</div>
@endif

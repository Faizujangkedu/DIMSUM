<!-- resources/views/user/dashboard.blade.php -->
@extends('layouts.app')

@section('content')
<div class="flex">

    <!-- 🔹 MAIN CONTENT -->
    <div class="flex-grow p-6 grid grid-cols-3 gap-6">
        <!-- 🧆 Available Menus -->
        <div class="col-span-2">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Available Menus</h2>
            <div id="menu-list" class="grid grid-cols-2 gap-6">
                @foreach ($menus as $menu)
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">
                        <img src="{{ $menu->image ? asset('storage/'.$menu->image) : 'https://via.placeholder.com/300x200' }}" alt="{{ $menu->name }}" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800">{{ $menu->name }}</h3>
                            <p class="text-gray-500 text-sm mb-2">{{ $menu->description ?? 'Delicious dimsum menu' }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-blue-600 font-bold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                                <button 
                                    class="bg-blue-600 text-white text-sm px-4 py-1 rounded-full hover:bg-blue-700 transition add-to-cart"
                                    data-id="{{ $menu->id }}"
                                    data-name="{{ $menu->name }}"
                                    data-price="{{ $menu->price }}">
                                    Add
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 🧾 ORDER SIDEBAR -->
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800">New Order</h2>

            <div id="order-list" class="space-y-4 text-gray-700">
                <p class="text-gray-400">No items added yet.</p>
            </div>

            <div class="mt-6 border-t pt-4">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold">Subtotal:</span>
                    <span class="font-semibold text-blue-600" id="subtotal">Rp0</span>
                </div>

                <button class="w-full bg-blue-600 text-white font-semibold py-3 rounded-full hover:bg-blue-700 transition">
                    Pay Now
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 🔸 CART LOGIC -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cart = [];
    const orderList = document.getElementById('order-list');
    const subtotalEl = document.getElementById('subtotal');

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const price = parseInt(this.dataset.price);

            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }

            renderCart();
        });
    });

    function renderCart() {
        orderList.innerHTML = '';
        if (cart.length === 0) {
            orderList.innerHTML = '<p class="text-gray-400">No items added yet.</p>';
        } else {
            cart.forEach(item => {
                const div = document.createElement('div');
                div.classList.add('flex', 'justify-between', 'items-center', 'border-b', 'pb-2');

                div.innerHTML = `
                    <div>
                        <h4 class="font-semibold">${item.name}</h4>
                        <p class="text-sm text-gray-500">Qty: ${item.qty}</p>
                    </div>
                    <span class="font-semibold text-blue-600">Rp${(item.price * item.qty).toLocaleString('id-ID')}</span>
                `;
                orderList.appendChild(div);
            });
        }

        const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        subtotalEl.textContent = 'Rp' + subtotal.toLocaleString('id-ID');
    }
});
</script>
@endsection

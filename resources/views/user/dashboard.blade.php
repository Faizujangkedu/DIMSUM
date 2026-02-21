<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Kedai Dimsum | Dashboard</title>

    <!-- CSRF untuk fetch -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-white min-h-screen font-sans">

<!-- NAVBAR -->
<header class="flex justify-between items-center px-8 py-4 bg-white shadow-sm border-b">
    <div class="flex items-center gap-3">
        <img src="{{ asset('favicon.png') }}" alt="logo" class="w-8 h-8">
        <h1 class="text-xl font-bold text-blue-700 tracking-wide"> Kedai Dimsum</h1>
    </div>

    <div class="flex-1 flex justify-center px-4">
        <div class="relative w-full max-w-2xl">
            <input
                id="search-input"
                type="text"
                placeholder="Search for menu..."
                class="w-full pl-12 pr-4 py-2 rounded-full border border-gray-200 focus:ring-2 focus:ring-blue-300 focus:outline-none shadow-sm bg-white"
            />
            <div class="absolute left-4 top-2.5 text-gray-400">🔍</div>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <div class="flex items-center gap-3 bg-gray-100 px-4 py-2 rounded-full">
            <span class="font-medium text-gray-700">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-red-500 hover:underline">Logout</button>
            </form>
        </div>

        <button id="cart-toggle-btn" class="relative bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-full hover:opacity-95 shadow">
            🛒
            <span id="cart-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs w-6 h-6 rounded-full flex items-center justify-center" style="display:none">0</span>
        </button>
    </div>
</header>

<!-- CART SIDEBAR -->
<div id="cart-overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden z-40"></div>

<aside id="cart-sidebar" class="fixed top-0 right-0 h-full w-96 transform translate-x-full transition-transform duration-300 z-50">
    <div class="h-full flex flex-col bg-gradient-to-b from-blue-600 to-blue-700 text-white shadow-lg">
        <div class="px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-bold">🛒 Keranjang</h3>
            <div class="flex items-center gap-2">
                <button id="clear-cart-btn" class="text-sm bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded">Clear</button>
                <button id="close-cart-btn" class="text-white hover:text-gray-200">✕</button>
            </div>
        </div>

        <div class="flex-1 overflow-auto p-4" id="cart-contents">
            <p id="cart-empty-note" class="text-blue-200">Keranjang kosong.</p>
            <div id="cart-items" class="space-y-3"></div>
        </div>

        <div class="p-4 border-t border-blue-500/40">
            <div class="flex justify-between mb-3">
                <span class="font-semibold">Subtotal</span>
                <span id="cart-subtotal" class="font-bold">Rp0</span>
            </div>

            <div class="space-y-2">
                <button id="checkout-btn" class="w-full bg-white text-blue-700 font-semibold py-3 rounded-lg hover:opacity-95">QRIS</button>
                <button id="checkout-cash-btn" class="w-full mt-2 bg-white/10 text-white py-2 rounded-lg hover:bg-white/20">Bayar Tunai</button>
            </div>
        </div>
    </div>
</aside>

<div class="flex">
    <!-- SIDEBAR KATEGORI -->
    <nav class="w-56 bg-white min-h-screen p-6 shadow-md">
        <ul class="space-y-5 text-gray-700 font-medium">
            <li><a href="{{ route('user.dashboard', ['category' => 'dimsum']) }}" class="block hover:text-blue-600 transition">🥟 Dimsum</a></li>
            <li><a href="{{ route('user.dashboard', ['category' => 'minuman']) }}" class="block hover:text-blue-600 transition">🥤 Minuman</a></li>
            <li><a href="{{ route('user.dashboard', ['category' => 'paket']) }}" class="block hover:text-blue-600 transition">🍱 Paketan</a></li>
        </ul>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-grow p-6">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Available Menus</h2>

        <div id="menu-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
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

                            <!-- safer JS injection using data- attributes -->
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
        </div>
    </main>
</div>

<!-- SCRIPTS -->
<script>console.log("SCRIPT LOADED OK");</script>

<script>
(() => {
    // blade-provided urls/assets
    const orderStoreUrl = "{{ route('order.store') }}";        // route harus ada dan bernama order.store
    const searchUrl = "{{ route('menus.search') }}";
    const qrisAsset = "{{ asset('qris/qris.jpg') }}";         // letakkan public/qris/qris.jpg
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // load orders from localStorage
    let orders = JSON.parse(localStorage.getItem('dimsum_orders') || '[]');

    // DOM refs
    const refs = {
        badge: document.getElementById('cart-badge'),
        toggle: document.getElementById('cart-toggle-btn'),
        sidebar: document.getElementById('cart-sidebar'),
        overlay: document.getElementById('cart-overlay'),
        close: document.getElementById('close-cart-btn'),
        clear: document.getElementById('clear-cart-btn'),
        itemsWrap: document.getElementById('cart-items'),
        emptyNote: document.getElementById('cart-empty-note'),
        subtotal: document.getElementById('cart-subtotal'),
        payQR: document.getElementById('checkout-btn'),
        payCash: document.getElementById('checkout-cash-btn'),
        menuList: document.getElementById('menu-list'),
        searchInput: document.getElementById('search-input'),
    };

    // helpers
    const save = () => {
        localStorage.setItem('dimsum_orders', JSON.stringify(orders));
        renderCart();
    };

    const totalQty = () => orders.reduce((s, i) => s + i.qty, 0);
    const totalPrice = () => orders.reduce((s, i) => s + i.price * i.qty, 0);

    // attach Add button listeners (delegation-safe: run once on render)
    function attachAddButtons() {
        document.querySelectorAll('.add-btn').forEach(btn => {
            if (btn._attached) return;
            btn.addEventListener('click', () => {
                addToOrder(
                    btn.dataset.id,
                    btn.dataset.name,
                    btn.dataset.price,
                    btn.dataset.image
                );
            });
            btn._attached = true;
        });
    }

    function renderCart() {
        attachAddButtons();

        const qty = totalQty();
        refs.badge.textContent = qty;
        refs.badge.style.display = qty > 0 ? 'flex' : 'none';

        refs.itemsWrap.innerHTML = '';
        if (orders.length === 0) {
            refs.emptyNote.style.display = 'block';
        } else {
            refs.emptyNote.style.display = 'none';
            orders.forEach((o, idx) => {
                const el = document.createElement('div');
                el.className = 'bg-white/10 rounded p-3 flex items-center justify-between';
                el.innerHTML = `
                    <div class="flex items-center gap-3">
                        ${o.image ? `<img src="${o.image}" class="w-12 h-12 rounded object-cover">` : `<div class="w-12 h-12 bg-blue-500/30 rounded flex items-center justify-center">🍜</div>`}
                        <div>
                            <div class="font-semibold">${escapeHtml(o.name)}</div>
                            <div class="text-sm text-blue-200">Rp${o.price.toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="px-2 py-1 bg-white/10 rounded" onclick="cartDec(${idx})">−</button>
                        <div>${o.qty}</div>
                        <button class="px-2 py-1 bg-white/10 rounded" onclick="cartInc(${idx})">+</button>
                        <button class="ml-2 text-red-300" onclick="cartDel(${idx})">✕</button>
                    </div>
                `;
                refs.itemsWrap.appendChild(el);
            });
        }

        refs.subtotal.textContent = 'Rp' + totalPrice().toLocaleString('id-ID');
    }

    // public functions used by inline onclick (exposed to window)
    window.addToOrder = (id, name, price, image = '') => {
        const key = 'id_' + id;
        const existing = orders.find(x => x.key === key);
        if (existing) existing.qty++;
        else orders.push({ key, id, name, price: Number(price), qty: 1, image });
        save();
        openCart();
    };

    window.cartInc = i => { if (orders[i]) { orders[i].qty++; save(); } };
    window.cartDec = i => { if (orders[i]) { orders[i].qty = Math.max(0, orders[i].qty - 1); if (orders[i].qty === 0) orders.splice(i,1); save(); } };
    window.cartDel = i => { if (orders[i]) { orders.splice(i,1); save(); } };

    // sidebar controls
    function openCart() {
        refs.sidebar.classList.remove('translate-x-full');
        refs.overlay.classList.remove('hidden');
    }
    function closeCart() {
        refs.sidebar.classList.add('translate-x-full');
        refs.overlay.classList.add('hidden');
    }

    refs.toggle?.addEventListener('click', openCart);
    refs.close?.addEventListener('click', closeCart);
    refs.overlay?.addEventListener('click', closeCart);

    refs.clear?.addEventListener('click', () => {
        Swal.fire({
            title: 'Clear cart?',
            text: 'Semua item akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, clear',
        }).then(res => {
            if (res.isConfirmed) {
                orders = [];
                save();
            }
        });
    });

    // PAYMENT: async + server save
    async function pay(method) {
        if (orders.length === 0) return Swal.fire("Oops", "Keranjang kosong", "info");

        const total = totalPrice();
        const code = "INV-" + Math.floor(100000 + Math.random() * 900000);
        const snapshot = JSON.parse(JSON.stringify(orders));

        try {
            const res = await fetch(orderStoreUrl, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    code: code,
                    payment_method: method,
                    total: total,
                    items: snapshot
                })
            });

            if (!res.ok) {
                const txt = await res.text();
                console.error('Order store failed', txt);
                throw new Error('Gagal menyimpan order ke server');
            }

            const payload = await res.json(); // e.g. {success: true, order_id:...}

            // show payment modal
            const html = method === "QRIS"
                ? `<img src="${qrisAsset}" class="w-48 mx-auto mb-3">`
                : `<p>Bayar ke kasir</p>`;

            await Swal.fire({
                title: method === "QRIS" ? "Scan QRIS untuk membayar" : "Pembayaran Tunai",
                html: html,
                confirmButtonText: "Cetak Struk & Selesai",
                showCancelButton: true
            });

            // print
            printReceipt(code, method, total, snapshot, payload.order_id ?? null);

            // clear cart only when server succeed
            orders = [];
            save();
            closeCart();
            Swal.fire('Sukses', 'Order tersimpan', 'success');

        } catch (err) {
            console.error(err);
            Swal.fire('Error', 'Gagal menyimpan order. Coba lagi.', 'error');
        }
    }

    refs.payQR?.addEventListener('click', () => pay('QRIS'));
    refs.payCash?.addEventListener('click', () => pay('TUNAI'));

    function printReceipt(code, method, total, items, orderId = null) {
        const now = new Date();
        const date = now.toLocaleDateString('id-ID');
        const time = now.toLocaleTimeString('id-ID');

        const w = window.open('', '_blank');
        w.document.write(`
            <html><head><title>Struk</title>
            <style>
                body{ font-family: monospace; padding:10px; }
                @media print { @page { size:58mm auto; margin:0; } }
                .line{ border-top:1px dashed #000; margin:6px 0; }
                .center{ text-align:center; }
            </style></head><body>
            <div class="center">
                <h3>🍜 KEDAI DIMSUM</h3>
                <p>${date} ${time}</p>
            </div>
            <div class="line"></div>
            <p>Kode: ${code}</p>
            ${orderId ? `<p>Order ID: ${orderId}</p>` : ''}
            <p>Metode: ${method}</p>
            <div class="line"></div>
            <table style="width:100%">
                ${items.map(i => `<tr><td>${escapeHtml(i.name)} ${i.qty>1? 'x'+i.qty:''}</td><td style="text-align:right">Rp${(i.qty*i.price).toLocaleString('id-ID')}</td></tr>`).join('')}
            </table>
            <div class="line"></div>
            <p>Total: <b>Rp${total.toLocaleString('id-ID')}</b></p>
            <div class="line"></div>
            <div class="center">Terima kasih 🙏</div>
            </body></html>
        `);
        w.document.close();
        w.print();
    }

    function escapeHtml(s) {
        if (!s) return '';
        return String(s).replace(/[&<>"'`=\/]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'}[c]));
    }

    // initial
    renderCart();

    // live search (AJAX)
    refs.searchInput?.addEventListener('input', (e) => {
        const q = e.target.value.trim();
        fetch(`${searchUrl}?query=${encodeURIComponent(q)}`)
            .then(r => r.text())
            .then(html => { if (refs.menuList) refs.menuList.innerHTML = html; attachAddButtons(); })
            .catch(err => console.error('Search error', err));
    });

})();
</script>
</body>
</html>

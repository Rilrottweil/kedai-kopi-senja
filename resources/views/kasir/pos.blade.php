@extends('layouts.kasir')

@section('title', 'Buat Pesanan (POS) - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- KOLOM KIRI: KATALOG MENU (7 Kolom) -->
        <div class="lg:col-span-7 space-y-5">
            <!-- Header Halaman -->
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">KASIR OPERASIONAL (POS)</span>
                    <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Buat Pesanan</h2>
                    <p class="text-xs text-stone-500 font-normal">Pilih menu favorit pelanggan untuk memulai pesanan.</p>
                </div>
                <div class="bg-white border border-[#E6DCCF] px-3.5 py-1.5 rounded-full text-xs font-semibold text-kopi shadow-sm inline-flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5" />
                    </svg>
                    <span>{{ date('d F Y') }}</span>
                </div>
            </div>

            <!-- Search Bar & Category Filters -->
            <div class="space-y-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" id="search-input" onkeyup="filterMenu()" placeholder="Cari nama menu kopi, minuman, atau makanan..." 
                           class="w-full bg-white border border-[#E6DCCF] rounded-xl pl-10 pr-4 py-2.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi shadow-sm transition">
                </div>

                <!-- Filter Pills -->
                <div class="flex gap-2 text-xs font-semibold">
                    <a href="{{ route('kasir.pos', ['category' => 'all']) }}" 
                       class="px-4 py-2 rounded-xl transition {{ $category === 'all' ? 'bg-kopi text-white shadow-sm' : 'bg-white border border-[#E6DCCF] text-stone-700 hover:bg-[#FAF7F2]' }}">
                        Semua
                    </a>
                    <a href="{{ route('kasir.pos', ['category' => 'Kopi']) }}" 
                       class="px-4 py-2 rounded-xl transition {{ $category === 'Kopi' ? 'bg-kopi text-white shadow-sm' : 'bg-white border border-[#E6DCCF] text-stone-700 hover:bg-[#FAF7F2]' }}">
                        Kopi
                    </a>
                    <a href="{{ route('kasir.pos', ['category' => 'Nonkopi']) }}" 
                       class="px-4 py-2 rounded-xl transition {{ $category === 'Nonkopi' ? 'bg-kopi text-white shadow-sm' : 'bg-white border border-[#E6DCCF] text-stone-700 hover:bg-[#FAF7F2]' }}">
                        Nonkopi
                    </a>
                    <a href="{{ route('kasir.pos', ['category' => 'Makanan']) }}" 
                       class="px-4 py-2 rounded-xl transition {{ $category === 'Makanan' ? 'bg-kopi text-white shadow-sm' : 'bg-white border border-[#E6DCCF] text-stone-700 hover:bg-[#FAF7F2]' }}">
                        Makanan
                    </a>
                </div>
            </div>

            <!-- Product Grid Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" id="menu-grid">
                @foreach($menus as $menu)
                <div class="menu-card bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm flex flex-col justify-between transition hover:shadow-md {{ !$menu->available ? 'opacity-60 bg-stone-50 border-dashed' : '' }}"
                     data-name="{{ strtolower($menu->name) }}">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            @if($menu->available)
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-800 border border-rose-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Stok Habis
                                </span>
                            @endif
                            <span class="text-[10px] text-stone-400 font-semibold tracking-wide uppercase">{{ $menu->category }}</span>
                        </div>

                        <!-- Card Image Vector Illustration -->
                        <div class="h-24 bg-[#FAF7F2] border border-[#E6DCCF]/50 rounded-xl mb-3 flex items-center justify-center text-stone-400">
                            @if(str_contains(strtolower($menu->name), 'croissant'))
                                <svg class="w-8 h-8 opacity-60 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                </svg>
                            @else
                                <svg class="w-8 h-8 opacity-60 text-kopi" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                                </svg>
                            @endif
                        </div>

                        <h3 class="font-bold text-xs text-[#2B2118] leading-snug">{{ $menu->name }}</h3>
                        <p class="text-[10px] text-stone-500 mt-0.5 line-clamp-2">Komposisi resep takaran baku sesuai pesanan.</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#E6DCCF]/60 flex items-center justify-between">
                        <span class="font-bold text-xs font-mono text-kopi">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        
                        @if($menu->available)
                            <button onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                                    class="bg-kopi hover:bg-kopi-dark text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition shadow-sm inline-flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                <span>Tambah</span>
                            </button>
                        @else
                            <button disabled class="bg-stone-200 text-stone-400 cursor-not-allowed px-3 py-1.5 rounded-xl text-xs font-semibold">
                                Habis
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- KOLOM KANAN: KERANJANG PESANAN & CHECKOUT (5 Kolom) -->
        <div class="lg:col-span-5 bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-4 flex flex-col justify-between">
            <form id="order-form" method="POST" action="{{ route('kasir.orders.store') }}" class="space-y-4">
                @csrf

                <!-- Header Keranjang -->
                <div class="flex items-center justify-between pb-3 border-b border-[#E6DCCF]">
                    <div>
                        <h3 class="font-bold text-sm text-[#2B2118]">Keranjang Pesanan</h3>
                        <p class="text-[11px] text-stone-500 font-normal">Periksa pesanan sebelum konfirmasi pembayaran.</p>
                    </div>
                    <span id="cart-item-count-badge" class="text-xs font-semibold bg-[#FAF7F2] border border-[#E6DCCF] text-kopi px-2.5 py-0.5 rounded-full">0 Item</span>
                </div>

                <!-- Input Pilihan Nomor Meja (1-10) Sesuai Aturan UKK -->
                <div>
                    <label class="block text-xs font-semibold text-[#2B2118] mb-1">Pilih Nomor Meja (1–10) <span class="text-rose-500">*</span></label>
                    <select name="table_number" id="table_number" class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi">
                        @for($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}" {{ $i == 4 ? 'selected' : '' }}>Meja {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Pilihan Metode Pembayaran (Tunai / QRIS) -->
                <div>
                    <label class="block text-xs font-semibold text-[#2B2118] mb-1">Metode Pembayaran</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center justify-center gap-2 border border-[#E6DCCF] p-2 rounded-xl cursor-pointer text-xs font-semibold transition has-[:checked]:bg-[#FAF7F2] has-[:checked]:border-kopi has-[:checked]:text-kopi">
                            <input type="radio" name="payment_method" value="tunai" checked onchange="toggleCashInput(true)">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <span>Tunai</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 border border-[#E6DCCF] p-2 rounded-xl cursor-pointer text-xs font-semibold transition has-[:checked]:bg-[#FAF7F2] has-[:checked]:border-kopi has-[:checked]:text-kopi">
                            <input type="radio" name="payment_method" value="qris" onchange="toggleCashInput(false)">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                            </svg>
                            <span>QRIS</span>
                        </label>
                    </div>
                </div>

                <!-- Daftar Item Keranjang -->
                <div class="space-y-2 border-t border-b border-[#E6DCCF] py-3 max-h-56 overflow-y-auto" id="cart-items-container">
                    <p id="empty-cart-msg" class="text-xs text-center text-stone-400 py-6 font-normal">Keranjang masih kosong.<br>Pilih menu di sebelah kiri untuk menambah item.</p>
                </div>

                <!-- Perhitungan Finansial Resmi UKK -->
                <div class="bg-[#FAF7F2] p-3.5 rounded-xl border border-[#E6DCCF] space-y-1.5 text-xs text-[#2B2118]">
                    <div class="flex justify-between">
                        <span class="text-stone-500">Subtotal:</span>
                        <span class="font-semibold font-mono" id="label-subtotal">Rp0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Biaya Layanan (5%):</span>
                        <span class="font-semibold font-mono text-[#805A12]" id="label-service">Rp0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-stone-500">Pajak Restoran (10%):</span>
                        <span class="font-semibold font-mono text-[#805A12]" id="label-tax">Rp0</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-kopi pt-2 border-t border-[#E6DCCF]">
                        <span>Total Pembayaran:</span>
                        <span class="font-mono text-base" id="label-total">Rp0</span>
                    </div>
                </div>

                <!-- Input Tunai Diterima & Kembalian -->
                <div id="cash-wrapper" class="bg-white p-3.5 rounded-xl border border-[#E6DCCF] space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <label class="font-semibold text-[#2B2118]">Tunai Diterima:</label>
                        <div class="flex items-center gap-1">
                            <span class="font-semibold text-stone-500">Rp</span>
                            <input type="number" id="cash_amount" name="cash_amount" value="120000" oninput="calculateChange()"
                                   class="w-32 bg-[#FAF7F2] border border-[#E6DCCF] rounded-lg px-2.5 py-1 text-right font-mono font-bold focus:outline-none focus:border-kopi text-xs">
                        </div>
                    </div>
                    <div class="flex items-center justify-between font-semibold">
                        <span class="text-stone-600">Kembalian:</span>
                        <span id="label-change" class="text-emerald-700 font-bold font-mono">Rp0</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btn-submit-order" disabled
                        class="w-full bg-kopi hover:bg-kopi-dark text-white py-3 rounded-xl font-semibold text-xs transition shadow-sm disabled:bg-stone-300 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Konfirmasi & Buat Pesanan</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = {}; // { menu_id: { id, name, price, quantity } }

    function addToCart(id, name, price) {
        if (!cart[id]) {
            cart[id] = { id, name, price, quantity: 1 };
        } else {
            cart[id].quantity += 1;
        }
        renderCart();
    }

    function updateQty(id, delta) {
        if (!cart[id]) return;
        cart[id].quantity += delta;
        if (cart[id].quantity <= 0) {
            delete cart[id];
        }
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        container.innerHTML = '';

        const keys = Object.keys(cart);
        if (keys.length === 0) {
            container.innerHTML = '<p id="empty-cart-msg" class="text-xs text-center text-stone-400 py-6 font-normal">Keranjang masih kosong.<br>Pilih menu di sebelah kiri untuk menambah item.</p>';
            document.getElementById('cart-item-count-badge').innerText = '0 Item';
            updateFinancials(0);
            document.getElementById('btn-submit-order').disabled = true;
            return;
        }

        let totalItems = 0;
        let subtotal = 0;

        keys.forEach((key, index) => {
            const item = cart[key];
            totalItems += item.quantity;
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            const itemEl = document.createElement('div');
            itemEl.className = 'flex items-center justify-between text-xs bg-[#FAF7F2] p-2.5 rounded-xl border border-[#E6DCCF]';
            itemEl.innerHTML = `
                <div>
                    <input type="hidden" name="items[${index}][menu_id]" value="${item.id}">
                    <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                    <p class="font-bold text-[#2B2118] text-xs leading-tight">${item.name}</p>
                    <p class="text-stone-500 font-mono text-[10px]">${item.quantity} × Rp ${item.price.toLocaleString('id-ID')} = Rp ${itemTotal.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded-lg bg-white border border-[#E6DCCF] font-bold text-kopi hover:bg-stone-100 flex items-center justify-center text-xs">-</button>
                    <span class="font-mono font-bold text-xs w-4 text-center">${item.quantity}</span>
                    <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded-lg bg-white border border-[#E6DCCF] font-bold text-kopi hover:bg-stone-100 flex items-center justify-center text-xs">+</button>
                </div>
            `;
            container.appendChild(itemEl);
        });

        document.getElementById('cart-item-count-badge').innerText = `${totalItems} Item`;
        document.getElementById('btn-submit-order').disabled = false;
        updateFinancials(subtotal);
    }

    function updateFinancials(subtotal) {
        const service = Math.round(subtotal * 0.05);
        const tax = Math.round((subtotal + service) * 0.10);
        const total = subtotal + service + tax;

        document.getElementById('label-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
        document.getElementById('label-service').innerText = 'Rp ' + service.toLocaleString('id-ID');
        document.getElementById('label-tax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
        document.getElementById('label-total').innerText = 'Rp ' + total.toLocaleString('id-ID');

        window.currentTotal = total;
        calculateChange();
    }

    function calculateChange() {
        const total = window.currentTotal || 0;
        const cash = parseInt(document.getElementById('cash_amount').value) || 0;
        const change = cash - total;
        const labelChange = document.getElementById('label-change');

        if (change >= 0) {
            labelChange.innerText = 'Rp ' + change.toLocaleString('id-ID');
            labelChange.className = 'text-emerald-700 font-bold font-mono';
        } else {
            labelChange.innerText = 'Kurang Rp ' + Math.abs(change).toLocaleString('id-ID');
            labelChange.className = 'text-rose-700 font-bold font-mono';
        }
    }

    function toggleCashInput(isCash) {
        document.getElementById('cash-wrapper').style.display = isCash ? 'block' : 'none';
    }

    function filterMenu() {
        const query = document.getElementById('search-input').value.toLowerCase();
        document.querySelectorAll('.menu-card').forEach(card => {
            const name = card.getAttribute('data-name');
            card.style.display = name.includes(query) ? 'flex' : 'none';
        });
    }

    // Load keranjang awal demo (2 Kopi Susu Senja & 2 Matcha Latte seperti di struk)
    window.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.menu-card');
        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            const btn = card.querySelector('button');
            if (name.includes('kopi susu senja')) {
                btn && btn.click();
                btn && btn.click();
            }
            if (name.includes('matcha latte')) {
                btn && btn.click();
                btn && btn.click();
            }
        });
    });
</script>
@endpush

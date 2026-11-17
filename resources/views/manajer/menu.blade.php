@extends('layouts.manajer')

@section('title', 'Kelola Menu & Komposisi Resep - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-[#E6DCCF] gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">PRODUK & RESEP (UC10 & UC11)</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Kelola Menu & Komposisi Resep</h2>
            <p class="text-xs text-stone-500 font-normal">Atur daftar menu kafe, harga jual, status ketersediaan, serta komposisi bahan baku (HPP dan margin terhitung otomatis).</p>
        </div>
        <a href="{{ route('manajer.dashboard') }}" class="text-xs font-semibold text-kopi hover:underline inline-flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- FORM TAMBAH MENU BARU -->
    <div class="bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold text-xs text-[#2B2118] border-b border-[#E6DCCF] pb-3 mb-4 inline-flex items-center gap-1.5 w-full">
            <svg class="w-4 h-4 text-kopi" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            <span>Tambah Menu Baru</span>
        </h3>
        
        <form method="POST" action="{{ route('manajer.menus.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-[#2B2118] mb-1">Nama Menu <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Caramel Macchiato"
                       class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3.5 py-2.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi focus:bg-white transition">
            </div>

            <div>
                <label class="block font-semibold text-[#2B2118] mb-1">Kategori <span class="text-rose-500">*</span></label>
                <select name="category" required class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi focus:bg-white transition">
                    <option value="Kopi">Kopi</option>
                    <option value="Non-Kopi">Non-Kopi</option>
                    <option value="Makanan">Makanan</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-[#2B2118] mb-1">Harga Jual (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" name="price" required min="1000" step="500" placeholder="25000"
                       class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3.5 py-2.5 text-xs font-mono text-[#2B2118] focus:outline-none focus:border-kopi focus:bg-white transition">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-kopi hover:bg-kopi-dark text-white font-semibold py-2.5 px-4 rounded-xl shadow-sm transition">
                    Simpan Menu Baru
                </button>
            </div>
        </form>
    </div>

    <!-- DAFTAR MENU & KOMPOSISI RESEP -->
    <div class="space-y-4">
        <h3 class="font-bold text-xs text-[#2B2118] uppercase tracking-wider">Daftar Menu & Komposisi Resep Bahan</h3>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($menus as $menu)
            <div class="bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-4 flex flex-col justify-between">
                
                <!-- TOP: Nama Menu & Controls -->
                <div>
                    <div class="flex items-start justify-between gap-2 border-b border-[#E6DCCF] pb-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FAF7F2] border border-[#E6DCCF] text-kopi">
                                    {{ $menu->category }}
                                </span>
                                @if($menu->isAvailable())
                                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Stok Siap
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-800 border border-rose-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Stok Habis
                                    </span>
                                @endif
                            </div>
                            <h4 class="font-bold text-base text-[#2B2118] mt-1">{{ $menu->name }}</h4>
                        </div>

                        <!-- TOGGLE ACTIVE STATUS -->
                        <form method="POST" action="{{ route('manajer.menus.toggle', $menu->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs px-2.5 py-1 rounded-lg font-semibold border transition inline-flex items-center gap-1 {{ $menu->is_active ? 'border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-stone-300 bg-stone-100 text-stone-500 hover:bg-stone-200' }}">
                                @if($menu->is_active)
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    <span>Aktif</span>
                                @else
                                    <svg class="w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    <span>Nonaktif</span>
                                @endif
                            </button>
                        </form>
                    </div>

                    <!-- FINANCIAL STATS: HARGA JUAL, HPP, MARGIN -->
                    <div class="grid grid-cols-3 gap-2 py-3 bg-[#FAF7F2] rounded-xl px-3 my-3 text-center border border-[#E6DCCF]/60">
                        <div>
                            <span class="text-[10px] text-stone-400 font-medium block">Harga Jual</span>
                            <span class="font-bold text-xs font-mono text-[#2B2118]">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-stone-400 font-medium block">HPP (Resep)</span>
                            <span class="font-bold text-xs font-mono text-amber-900">Rp {{ number_format($menu->hpp, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-stone-400 font-medium block">Margin Laba</span>
                            <span class="font-bold text-xs font-mono text-emerald-700">
                                Rp {{ number_format($menu->margin, 0, ',', '.') }}
                                <span class="text-[9px] block text-emerald-600">({{ $menu->price > 0 ? round(($menu->margin / $menu->price) * 100, 1) : 0 }}%)</span>
                            </span>
                        </div>
                    </div>

                    <!-- TABEL KOMPOSISI RESEP -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-stone-700">Komposisi Resep (Per Porsi):</span>
                            <span class="text-[11px] text-stone-400 font-mono">{{ $menu->recipeItems->count() }} Bahan</span>
                        </div>

                        @if($menu->recipeItems->isEmpty())
                            <div class="p-3 bg-amber-50/70 border border-amber-200/80 rounded-xl text-center text-amber-800 text-[11px] flex items-center justify-center gap-2">
                                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                                <span>Resep belum diatur. Tambahkan bahan di bawah agar menu dapat dipesan kasir.</span>
                            </div>
                        @else
                            <div class="space-y-1.5">
                                @foreach($menu->recipeItems as $item)
                                    <div class="flex items-center justify-between text-xs bg-stone-50 p-2 rounded-lg border border-stone-200">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-[#2B2118]">{{ $item->ingredient->name ?? '-' }}</span>
                                            <span class="text-stone-400 font-mono text-[11px]">
                                                ({{ rtrim(rtrim(number_format($item->quantity, 3, '.', ''), '0'), '.') }} {{ $item->ingredient->unit ?? '' }})
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="text-stone-500 font-mono text-[10px]">
                                                HPP: Rp {{ number_format($item->quantity * ($item->ingredient->price_per_unit ?? 0), 0, ',', '.') }}
                                            </span>
                                            <form method="POST" action="{{ route('manajer.menus.recipe.destroy', [$menu->id, $item->id]) }}" onsubmit="return confirm('Hapus bahan ini dari resep?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-bold text-xs px-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- BOTTOM: FORM TAMBAH/UPDATE BAHAN RESEP -->
                <div class="border-t border-[#E6DCCF] pt-3">
                    <form method="POST" action="{{ route('manajer.menus.recipe.update', $menu->id) }}" class="flex items-center gap-2 text-xs">
                        @csrf
                        <div class="flex-1">
                            <select name="ingredient_id" required class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-lg px-2.5 py-1.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi">
                                <option value="">Pilih Bahan Baku</option>
                                @foreach($ingredients as $ing)
                                    <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit }}) - Rp {{ number_format($ing->price_per_unit, 0, ',', '.') }}/{{ $ing->unit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-24">
                            <input type="number" name="quantity" required step="0.001" min="0.001" placeholder="Takaran"
                                   class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-lg px-2.5 py-1.5 text-xs font-mono text-[#2B2118] focus:outline-none focus:border-kopi">
                        </div>
                        <button type="submit" class="bg-[#2B2118] hover:bg-black text-white px-3 py-1.5 rounded-lg font-semibold text-xs shrink-0 transition inline-flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            <span>Resep</span>
                        </button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

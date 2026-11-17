@extends('layouts.manajer')

@section('title', 'Dashboard Manager - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-[#E6DCCF] gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">OVERVIEW OPERASIONAL</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Dashboard Manager</h2>
            <p class="text-xs text-stone-500 font-normal">Pantau performa operasional, inventaris bahan, dan alarm persediaan.</p>
        </div>
        <div class="flex items-center gap-2 text-xs font-semibold bg-white border border-[#E6DCCF] px-4 py-2 rounded-full shadow-sm text-kopi self-start sm:self-auto">
            <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5" />
            </svg>
            <span>{{ date('d F Y') }}</span>
        </div>
    </div>

    <!-- 3 KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1: Bahan Menipis -->
        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-2">
            <div class="flex justify-between items-center text-xs font-semibold text-[#805A12]">
                <span>Bahan Menipis</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-800 border border-amber-200/60 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-[#805A12] font-mono">{{ $lowStockCount }}</span>
                <span class="font-semibold text-xs text-[#2B2118]">Bahan Baku</span>
            </div>
            <p class="text-[11px] text-stone-500 font-normal">Perlu segera dilakukan restock pembelian.</p>
        </div>

        <!-- Card 2: Menu Habis -->
        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-2">
            <div class="flex justify-between items-center text-xs font-semibold text-rose-800">
                <span>Menu Habis (Out of Stock)</span>
                <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-800 border border-rose-200/60 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-rose-800 font-mono">{{ $outOfStockCount }}</span>
                <span class="font-semibold text-xs text-[#2B2118]">Menu Dinonaktifkan</span>
            </div>
            <p class="text-[11px] text-stone-500 font-normal">Otomatis tidak dapat dipesan di kasir.</p>
        </div>

        <!-- Card 3: Pesanan Hari Ini -->
        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-2">
            <div class="flex justify-between items-center text-xs font-semibold text-emerald-800">
                <span>Pesanan Hari Ini</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200/60 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-emerald-800 font-mono">{{ $ordersTodayCount }}</span>
                <span class="font-semibold text-xs text-[#2B2118]">Transaksi</span>
            </div>
            <p class="text-[11px] text-stone-500 font-normal">Ringkasan transaksi hari ini.</p>
        </div>
    </div>

    <!-- Banner Integrasi Supplier API -->
    <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-800 border border-amber-200/60 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
            </div>
            <div>
                <h4 class="font-semibold text-xs text-[#2B2118]">Integrasi Layanan Supplier API (Butir Wajib 11)</h4>
                <p class="text-[11px] text-stone-500 font-normal">Harga terakhir: <strong class="text-stone-700">08 Nov 2026</strong> (Supplier Offline — Fallback harga lokal aktif)</p>
            </div>
        </div>

        <form method="POST" action="{{ route('manajer.supplier.sync') }}">
            @csrf
            <button type="submit" class="bg-[#FAF7F2] hover:bg-stone-100 text-kopi font-semibold text-xs px-4 py-2 rounded-xl transition border border-[#E6DCCF] inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                <span>Sinkronkan Ulang</span>
            </button>
        </form>
    </div>

    <!-- Tabel Stok Bahan Baku -->
    <div class="bg-white rounded-2xl border border-[#E6DCCF] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#E6DCCF] flex justify-between items-center bg-[#FAF7F2]">
            <div>
                <h3 class="font-bold text-xs text-[#2B2118]">Persediaan Bahan Baku Real-Time</h3>
                <p class="text-[11px] text-stone-500 font-normal">Pantau stok fisik dan harga acuan supplier.</p>
            </div>
            <a href="{{ route('manajer.stock_in') }}" class="bg-kopi hover:bg-kopi-dark text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition shadow-sm inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Stok Masuk</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                    <tr>
                        <th class="p-3.5">NAMA BAHAN</th>
                        <th class="p-3.5">SATUAN</th>
                        <th class="p-3.5">STOK SAAT INI</th>
                        <th class="p-3.5">BATAS MINIMUM</th>
                        <th class="p-3.5">HARGA SUPPLIER</th>
                        <th class="p-3.5 text-right">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DCCF]">
                    @foreach($ingredients as $ingredient)
                    <tr class="hover:bg-[#FAF7F2] transition">
                        <td class="p-3.5 font-bold text-[#2B2118]">{{ $ingredient->name }}</td>
                        <td class="p-3.5 font-mono text-stone-500">{{ $ingredient->unit }}</td>
                        <td class="p-3.5 font-mono font-bold {{ $ingredient->isLowStock() ? 'text-rose-700' : 'text-[#2B2118]' }}">
                            {{ rtrim(rtrim(number_format($ingredient->stock, 2, '.', ''), '0'), '.') }} {{ $ingredient->unit }}
                        </td>
                        <td class="p-3.5 font-mono text-stone-400">
                            {{ rtrim(rtrim(number_format($ingredient->min_stock, 2, '.', ''), '0'), '.') }} {{ $ingredient->unit }}
                        </td>
                        <td class="p-3.5 font-mono text-stone-700">
                            Rp {{ number_format($ingredient->price_per_unit, 0, ',', '.') }} / {{ $ingredient->unit }}
                        </td>
                        <td class="p-3.5 text-right">
                            @if($ingredient->isLowStock())
                                <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-800 border border-rose-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Menipis
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aman
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

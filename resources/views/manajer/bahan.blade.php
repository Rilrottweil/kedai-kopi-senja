@extends('layouts.manajer')

@section('title', 'Kelola Bahan Baku - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-[#E6DCCF] gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">MANAJEMEN PERSEDIAAN (UC09)</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Kelola Bahan & Batas Minimum</h2>
            <p class="text-xs text-stone-500 font-normal">Atur data bahan baku, satuan dasar (g, ml, pcs), dan batas minimum alarm bahan menipis.</p>
        </div>
        <a href="{{ route('manajer.dashboard') }}" class="text-xs font-semibold text-kopi hover:underline inline-flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- FORM TAMBAH BAHAN BARU (4 Kolom) -->
        <div class="lg:col-span-4 bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-4">
            <h3 class="font-bold text-xs text-[#2B2118] border-b border-[#E6DCCF] pb-2 inline-flex items-center gap-1.5 w-full">
                <svg class="w-4 h-4 text-kopi" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Bahan Baru</span>
            </h3>

            <form method="POST" action="{{ route('manajer.ingredients.store') }}" class="space-y-3 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Nama Bahan Baku <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Susu Oat"
                           class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs text-[#2B2118] focus:outline-none focus:border-kopi">
                    <p class="text-[10px] text-stone-400 mt-1 font-normal">Nama bahan tidak boleh ganda (case-insensitive).</p>
                </div>

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Satuan Dasar <span class="text-rose-500">*</span></label>
                    <select name="unit" required class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi">
                        <option value="ml">ml (Mililiter - Cairan / Susu / Sirup)</option>
                        <option value="g">g (Gram - Bubuk / Biji Kopi / Gula)</option>
                        <option value="pcs">pcs (Pieces - Gelas / Sedotan / Tutup)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Batas Minimum Alarm <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.1" name="min_stock" required value="100"
                           class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-mono text-[#2B2118] focus:outline-none focus:border-kopi">
                    <p class="text-[10px] text-stone-400 mt-1 font-normal">Jika stok kurang dari atau sama dengan batas minimum, alarm menipis akan menyala.</p>
                </div>

                <button type="submit" class="w-full bg-kopi hover:bg-kopi-dark text-white py-2.5 rounded-xl font-semibold text-xs transition shadow-sm mt-2">
                    Simpan Bahan
                </button>
            </form>
        </div>

        <!-- TABEL DAFTAR BAHAN & EDIT BATAS MINIMUM (8 Kolom) -->
        <div class="lg:col-span-8 bg-white border border-[#E6DCCF] rounded-2xl shadow-sm overflow-hidden">
            <div class="p-4 border-b border-[#E6DCCF] bg-[#FAF7F2]">
                <h3 class="font-bold text-xs text-[#2B2118]">Daftar Master Bahan Baku</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                        <tr>
                            <th class="p-3.5">NAMA BAHAN</th>
                            <th class="p-3.5">SATUAN</th>
                            <th class="p-3.5">STOK SAAT INI</th>
                            <th class="p-3.5">BATAS MINIMUM</th>
                            <th class="p-3.5 text-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DCCF]">
                        @foreach($ingredients as $ing)
                        <tr class="hover:bg-[#FAF7F2] transition">
                            <td class="p-3.5 font-bold text-[#2B2118]">{{ $ing->name }}</td>
                            <td class="p-3.5 font-mono text-stone-500">{{ $ing->unit }}</td>
                            <td class="p-3.5 font-mono font-bold {{ $ing->isLowStock() ? 'text-rose-700' : 'text-[#2B2118]' }}">
                                {{ rtrim(rtrim(number_format($ing->stock, 2, '.', ''), '0'), '.') }} {{ $ing->unit }}
                            </td>
                            <td class="p-3.5">
                                <!-- Form Cepat Edit Batas Minimum -->
                                <form method="POST" action="{{ route('manajer.ingredients.min_stock', $ing->id) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" step="0.1" name="min_stock" value="{{ (float)$ing->min_stock }}" 
                                           class="w-20 bg-white border border-[#E6DCCF] rounded-lg px-2 py-1 text-xs text-right font-mono font-bold focus:outline-none focus:border-kopi">
                                    <span class="text-[11px] text-stone-400 font-mono">{{ $ing->unit }}</span>
                                    <button type="submit" class="bg-[#FAF7F2] hover:bg-stone-100 text-kopi text-[10px] font-semibold px-2 py-1 rounded-lg border border-[#E6DCCF]">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                            <td class="p-3.5 text-right">
                                @if($ing->isLowStock())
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
</div>
@endsection

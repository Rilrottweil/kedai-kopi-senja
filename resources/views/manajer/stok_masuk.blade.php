@extends('layouts.manajer')

@section('title', 'Pencatatan Stok Masuk - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-[#E6DCCF] gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">LOGISTIK & PENGADAAN (UC12)</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Catat Stok Masuk (Restock Bahan)</h2>
            <p class="text-xs text-stone-500 font-normal">Catat penerimaan pembelian bahan baku dari supplier. Stok fisik akan bertambah otomatis.</p>
        </div>
        <a href="{{ route('manajer.dashboard') }}" class="text-xs font-semibold text-kopi hover:underline inline-flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- FORM CATAT STOK MASUK (4 Kolom) -->
        <div class="lg:col-span-4 bg-white border border-[#E6DCCF] rounded-2xl p-5 shadow-sm space-y-4">
            <h3 class="font-bold text-xs text-[#2B2118] border-b border-[#E6DCCF] pb-2 inline-flex items-center gap-1.5 w-full">
                <svg class="w-4 h-4 text-kopi" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Formulir Pembelian Bahan</span>
            </h3>

            <form method="POST" action="{{ route('manajer.stock_in.store') }}" class="space-y-3 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Tanggal Pembelian <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}"
                           class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi">
                </div>

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Pilih Bahan Baku <span class="text-rose-500">*</span></label>
                    <select name="ingredient_id" id="ingredient_select" onchange="updateUnitLabel()" required 
                            class="w-full bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi">
                        <option value="">-- Pilih Bahan --</option>
                        @foreach($ingredients as $ing)
                            <option value="{{ $ing->id }}" data-unit="{{ $ing->unit }}" data-stock="{{ (float)$ing->stock }}">
                                {{ $ing->name }} (Sisa: {{ (float)$ing->stock }} {{ $ing->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#2B2118] mb-1">Jumlah Masuk <span class="text-rose-500">*</span></label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.1" name="quantity" required placeholder="Contoh: 1000"
                               class="flex-1 bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-mono font-bold text-[#2B2118] focus:outline-none focus:border-kopi text-right">
                        <span id="unit-label" class="font-mono text-stone-500 w-12 text-center text-xs bg-stone-100 py-2 rounded-xl border border-stone-200">satuan</span>
                    </div>
                    <p class="text-[10px] text-stone-400 mt-1 font-normal">Gunakan satuan dasar bahan (misal Susu dalam ml, Kopi dalam g).</p>
                </div>

                <button type="submit" class="w-full bg-kopi hover:bg-kopi-dark text-white py-2.5 rounded-xl font-semibold text-xs transition shadow-sm mt-2 inline-flex items-center justify-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    <span>Simpan Stok Masuk</span>
                </button>
            </form>
        </div>

        <!-- TABEL RIWAYAT PEMBELIAN STOK MASUK (8 Kolom) -->
        <div class="lg:col-span-8 bg-white border border-[#E6DCCF] rounded-2xl shadow-sm overflow-hidden">
            <div class="p-4 border-b border-[#E6DCCF] bg-[#FAF7F2] flex justify-between items-center">
                <h3 class="font-bold text-xs text-[#2B2118]">Riwayat Penerimaan Bahan</h3>
                <span class="text-[11px] text-stone-500 font-mono">{{ $stockIns->total() }} transaksi tercatat</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                        <tr>
                            <th class="p-3.5">TANGGAL</th>
                            <th class="p-3.5">NAMA BAHAN</th>
                            <th class="p-3.5">JUMLAH MASUK</th>
                            <th class="p-3.5">DICATAT OLEH</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E6DCCF]">
                        @forelse($stockIns as $item)
                        <tr class="hover:bg-[#FAF7F2] transition">
                            <td class="p-3.5 text-stone-500 font-mono text-[11px]">{{ $item->date->format('d/m/Y') }}</td>
                            <td class="p-3.5 font-bold text-[#2B2118]">{{ $item->ingredient->name ?? '-' }}</td>
                            <td class="p-3.5 font-bold font-mono text-emerald-700">
                                +{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->ingredient->unit ?? '' }}
                            </td>
                            <td class="p-3.5 text-stone-500">{{ $item->creator->name ?? 'Manajer' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-stone-400 font-normal">Belum ada riwayat stok masuk. Silakan catat pembelian baru di formulir sebelah kiri.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-[#E6DCCF]">
                {{ $stockIns->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateUnitLabel() {
        const select = document.getElementById('ingredient_select');
        const selectedOption = select.options[select.selectedIndex];
        const unit = selectedOption.getAttribute('data-unit') || 'satuan';
        document.getElementById('unit-label').innerText = unit;
    }
</script>
@endpush

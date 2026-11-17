@extends('layouts.manajer')

@section('title', 'Laporan Penjualan & Margin - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">

    <!-- HEADER & DATE FILTER -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-[#E6DCCF] pb-6">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">ANALITIK & KEUANGAN (UC13 & UC14)</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Laporan Penjualan & Margin Keuntungan</h2>
            <p class="text-xs text-stone-500 font-normal">Analisis omzet kotor, beban pokok penjualan (HPP), biaya layanan 5%, pajak 10%, dan margin laba bersih kedai.</p>
        </div>

        <!-- FORM FILTER PERIODE -->
        <form method="GET" action="{{ route('manajer.reports') }}" class="flex flex-wrap items-center gap-3 bg-white border border-[#E6DCCF] p-3 rounded-2xl shadow-sm text-xs">
            <div class="flex items-center gap-2">
                <label class="font-semibold text-stone-600">Dari:</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-1.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi font-mono">
            </div>
            <div class="flex items-center gap-2">
                <label class="font-semibold text-stone-600">Sampai:</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-1.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi font-mono">
            </div>
            <button type="submit" class="bg-kopi hover:bg-kopi-dark text-white font-semibold px-4 py-1.5 rounded-xl shadow-sm transition">
                Filter Data
            </button>
            <button type="button" onclick="window.print()" class="bg-[#2B2118] hover:bg-black text-white font-semibold px-4 py-1.5 rounded-xl shadow-sm transition print:hidden inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                <span>Cetak Laporan</span>
            </button>
        </form>
    </div>

    <!-- KPI CARDS SUMMARY (FINANCIAL BREAKDOWN) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        
        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Total Omzet Masuk</span>
            <p class="text-base font-extrabold text-[#2B2118] font-mono mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
            <span class="text-[10px] text-stone-400 mt-1 block font-mono">{{ $orders->count() }} Transaksi</span>
        </div>

        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Subtotal Menu</span>
            <p class="text-base font-extrabold text-kopi font-mono mt-1">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</p>
            <span class="text-[10px] text-stone-400 mt-1 block">Sebelum Pajak</span>
        </div>

        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Beban Resep (HPP)</span>
            <p class="text-base font-extrabold text-amber-900 font-mono mt-1">Rp {{ number_format($totalHpp, 0, ',', '.') }}</p>
            <span class="text-[10px] text-stone-400 mt-1 block">Biaya Bahan Baku</span>
        </div>

        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Laba Kotor (Margin)</span>
            <p class="text-base font-extrabold text-emerald-700 font-mono mt-1">Rp {{ number_format($totalGrossProfit, 0, ',', '.') }}</p>
            <span class="text-[10px] font-bold text-emerald-600 mt-1 block font-mono">Margin: {{ $overallMarginPct }}%</span>
        </div>

        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Layanan (5%)</span>
            <p class="text-base font-extrabold text-stone-700 font-mono mt-1">Rp {{ number_format($totalService, 0, ',', '.') }}</p>
            <span class="text-[10px] text-stone-400 mt-1 block font-mono">5% x Subtotal</span>
        </div>

        <div class="bg-white border border-[#E6DCCF] rounded-2xl p-4 shadow-sm">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider block">Pajak PB1 (10%)</span>
            <p class="text-base font-extrabold text-stone-700 font-mono mt-1">Rp {{ number_format($totalTax, 0, ',', '.') }}</p>
            <span class="text-[10px] text-stone-400 mt-1 block font-mono">10% x (Sub+Svc)</span>
        </div>

    </div>

    <!-- TABEL 1: PERFORMA PENJUALAN PER MENU & MARGIN (UC14) -->
    <div class="bg-white border border-[#E6DCCF] rounded-2xl overflow-hidden shadow-sm">
        <div class="p-5 border-b border-[#E6DCCF] flex items-center justify-between">
            <div>
                <h3 class="font-bold text-xs text-[#2B2118]">Rincian Penjualan & Margin per Menu (UC14)</h3>
                <p class="text-[11px] text-stone-500 font-normal">Menampilkan kontribusi setiap menu terhadap omzet, HPP bahan baku, dan persentase laba kotor.</p>
            </div>
            <span class="text-[11px] font-mono text-stone-500 bg-[#FAF7F2] px-3 py-1 rounded-full border border-[#E6DCCF]">
                {{ count($menuReports) }} Menu Terjual
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                    <tr>
                        <th class="p-3.5">Nama Menu</th>
                        <th class="p-3.5">Kategori</th>
                        <th class="p-3.5 text-center">Porsi</th>
                        <th class="p-3.5 text-right">Harga Jual</th>
                        <th class="p-3.5 text-right">Total Omzet</th>
                        <th class="p-3.5 text-right">HPP / Unit</th>
                        <th class="p-3.5 text-right">Total HPP</th>
                        <th class="p-3.5 text-right">Margin Laba</th>
                        <th class="p-3.5 text-center">Margin (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DCCF]">
                    @forelse($menuReports as $rep)
                    <tr class="hover:bg-[#FAF7F2] transition">
                        <td class="p-3.5 font-bold text-[#2B2118]">{{ $rep['name'] }}</td>
                        <td class="p-3.5">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#FAF7F2] border border-[#E6DCCF] text-kopi">
                                {{ $rep['category'] }}
                            </span>
                        </td>
                        <td class="p-3.5 text-center font-bold font-mono text-stone-700">{{ $rep['qty_sold'] }}</td>
                        <td class="p-3.5 text-right font-mono text-stone-600">Rp {{ number_format($rep['price'], 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-bold text-[#2B2118] font-mono">Rp {{ number_format($rep['total_sales'], 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right text-stone-500 font-mono">Rp {{ number_format($rep['hpp_per_unit'], 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right text-amber-900 font-mono">Rp {{ number_format($rep['total_hpp'], 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-bold text-emerald-700 font-mono">Rp {{ number_format($rep['margin_rp'], 0, ',', '.') }}</td>
                        <td class="p-3.5 text-center">
                            <span class="inline-flex items-center gap-1 font-mono text-[11px] font-semibold px-2 py-0.5 rounded-full {{ $rep['margin_pct'] >= 40 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $rep['margin_pct'] }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-stone-400 font-normal">
                            Tidak ada pesanan berstatus "Selesai" pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL 2: RIWAYAT TRANSAKSI PESANAN SELESAI -->
    <div class="bg-white border border-[#E6DCCF] rounded-2xl overflow-hidden shadow-sm">
        <div class="p-5 border-b border-[#E6DCCF]">
            <h3 class="font-bold text-xs text-[#2B2118]">Daftar Transaksi Pesanan Selesai (Audit Log)</h3>
            <p class="text-[11px] text-stone-500 font-normal">Log lengkap pesanan yang telah dibayar dan diselesaikan kasir.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                    <tr>
                        <th class="p-3.5">Kode Pesanan</th>
                        <th class="p-3.5">Waktu</th>
                        <th class="p-3.5">Meja</th>
                        <th class="p-3.5">Petugas Kasir</th>
                        <th class="p-3.5 text-right">Subtotal</th>
                        <th class="p-3.5 text-right">Layanan (5%)</th>
                        <th class="p-3.5 text-right">Pajak (10%)</th>
                        <th class="p-3.5 text-right">Total Bayar</th>
                        <th class="p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DCCF]">
                    @forelse($orders as $order)
                    <tr class="hover:bg-[#FAF7F2] transition">
                        <td class="p-3.5 font-bold font-mono text-kopi">{{ $order->code }}</td>
                        <td class="p-3.5 text-stone-500 font-mono text-[11px]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3.5 font-semibold text-[#2B2118]">Meja #{{ $order->table_number }}</td>
                        <td class="p-3.5 text-stone-600">{{ $order->cashier->username ?? ($order->cashier->name ?? 'Online Pelanggan') }}</td>
                        <td class="p-3.5 text-right font-mono">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-mono text-stone-400">Rp {{ number_format($order->service, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-mono text-stone-400">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-bold font-mono text-[#2B2118]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-center">
                            <a href="{{ route('kasir.orders.struk', $order->id) }}" target="_blank" class="text-kopi hover:underline font-semibold text-[11px] inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                <span>Struk</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-8 text-center text-stone-400 font-normal">
                            Belum ada riwayat pesanan selesai pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

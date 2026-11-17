@extends('layouts.kasir')

@section('title', 'Daftar Pesanan - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-[#E6DCCF] gap-4">
        <div>
            <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">MANAJEMEN TRANSAKSI</span>
            <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Daftar Pesanan</h2>
            <p class="text-xs text-stone-500 font-normal">Pantau alur operasional: <span class="font-semibold text-kopi">Baru → Diproses → Selesai</span>.</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Filter Status Dropdown -->
            <form method="GET" action="{{ route('kasir.orders') }}">
                <select name="status" onchange="this.form.submit()" 
                        class="bg-white border border-[#E6DCCF] rounded-xl px-3 py-2 text-xs font-semibold text-[#2B2118] focus:outline-none focus:border-kopi shadow-sm">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="baru" {{ $status === 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ $status === 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </form>

            <a href="{{ route('kasir.pos') }}" class="bg-kopi hover:bg-kopi-dark text-white px-4 py-2 rounded-xl text-xs font-semibold transition shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Buat Pesanan</span>
            </a>
        </div>
    </div>

    <!-- Tabel Pesanan Hari Ini -->
    <div class="bg-white rounded-2xl border border-[#E6DCCF] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#E6DCCF] flex justify-between items-center bg-[#FAF7F2]">
            <h3 class="font-bold text-xs text-[#2B2118]">Daftar Seluruh Pesanan</h3>
            <span class="text-[11px] text-stone-500 font-mono">{{ $orders->total() }} pesanan tercatat</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] text-stone-600 font-semibold border-b border-[#E6DCCF]">
                    <tr>
                        <th class="p-3.5">KODE</th>
                        <th class="p-3.5">WAKTU & MEJA</th>
                        <th class="p-3.5">RINCIAN MENU</th>
                        <th class="p-3.5">TOTAL</th>
                        <th class="p-3.5">STATUS</th>
                        <th class="p-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DCCF]">
                    @forelse($orders as $order)
                    <tr class="hover:bg-[#FAF7F2] transition">
                        <td class="p-3.5 font-bold font-mono text-kopi">{{ $order->code }}</td>
                        <td class="p-3.5">
                            <span class="text-stone-400 font-mono block text-[11px]">{{ $order->created_at->format('H.i') }}</span>
                            <span class="font-semibold text-[#2B2118]">Meja {{ str_pad($order->table_number, 2, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="p-3.5">
                            <ul class="space-y-0.5 text-stone-700">
                                @foreach($order->items as $item)
                                    <li><span class="font-mono text-stone-400">{{ $item->quantity }}x</span> {{ $item->menu_name }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-3.5 font-bold font-mono text-[#2B2118]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-3.5">
                            @if($order->status === 'baru')
                                <span class="inline-flex items-center gap-1.5 bg-sky-50 text-sky-800 border border-sky-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                    Baru
                                </span>
                            @elseif($order->status === 'diproses')
                                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Diproses
                                </span>
                            @elseif($order->status === 'selesai')
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-800 border border-rose-200/80 font-semibold px-2.5 py-0.5 rounded-full text-[10px]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Dibatalkan
                                </span>
                            @endif
                        </td>
                        <td class="p-3.5 text-right space-x-1.5">
                            <!-- Aksi Maju Status: Baru -> Diproses -->
                            @if($order->status === 'baru')
                                <form method="POST" action="{{ route('kasir.orders.status', $order->id) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit" class="bg-kopi hover:bg-kopi-dark text-white px-3 py-1 rounded-lg font-semibold text-[11px] transition shadow-sm">
                                        Proses
                                    </button>
                                </form>

                                <!-- Tombol Batalkan (Hanya status Baru - UC07) -->
                                <form method="POST" action="{{ route('kasir.orders.batal', $order->id) }}" class="inline" onsubmit="return confirm('Batalkan pesanan {{ $order->code }}? Stok bahan akan otomatis dikembalikan ke gudang.')">
                                    @csrf
                                    <button type="submit" class="bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg font-semibold text-[11px] transition">
                                        Batalkan
                                    </button>
                                </form>

                            <!-- Aksi Maju Status: Diproses -> Selesai -->
                            @elseif($order->status === 'diproses')
                                <form method="POST" action="{{ route('kasir.orders.status', $order->id) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white px-3 py-1 rounded-lg font-semibold text-[11px] transition shadow-sm">
                                        Selesaikan
                                    </button>
                                </form>

                            <!-- Aksi Selesai: Lihat Struk -->
                            @elseif($order->status === 'selesai')
                                <a href="{{ route('kasir.orders.struk', $order->id) }}" class="bg-[#FAF7F2] hover:bg-[#F5E6D3] text-kopi border border-[#E6DCCF] px-3 py-1 rounded-lg font-semibold text-[11px] transition inline-block">
                                    Struk
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-stone-400 font-normal">Belum ada pesanan dalam status ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#E6DCCF]">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

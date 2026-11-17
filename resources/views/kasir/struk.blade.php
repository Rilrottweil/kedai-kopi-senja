@extends('layouts.kasir')

@section('title', 'Struk ' . $order->code . ' - Kedai Kopi Senja')

@section('content')
<div class="p-8 flex flex-col items-center">
    <!-- Action Bar -->
    <div class="w-full max-w-md flex justify-between items-center mb-5 print:hidden">
        <a href="{{ route('kasir.orders') }}" class="text-xs font-semibold text-kopi hover:underline inline-flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            <span>Kembali ke Daftar</span>
        </a>
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-kopi hover:bg-kopi-dark text-white px-4 py-2 rounded-xl text-xs font-semibold transition shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                <span>Cetak Struk</span>
            </button>
            <a href="{{ route('kasir.pos') }}" class="bg-[#FAF7F2] hover:bg-[#F5E6D3] text-kopi px-3 py-2 rounded-xl text-xs font-semibold transition border border-[#E6DCCF] inline-flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Transaksi Baru</span>
            </a>
        </div>
    </div>

    <!-- STRUK PAPER -->
    <div class="w-full max-w-md bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm space-y-4 print:border-none print:shadow-none print:p-0">
        <!-- Logo & Identitas Kedai -->
        <div class="text-center pb-3 border-b border-[#E6DCCF]">
            <div class="w-10 h-10 rounded-xl bg-kopi text-white flex items-center justify-center mx-auto mb-2 shadow-sm ring-1 ring-kopi/20">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                </svg>
            </div>
            <h3 class="font-bold text-base text-[#2B2118] tracking-tight">Kedai Kopi Senja</h3>
            <p class="text-[11px] text-stone-500 font-normal">Secangkir hangat, sejenak rehat.</p>
            <div class="mt-2 inline-flex items-center gap-2">
                <span class="text-[10px] font-semibold text-[#805A12] bg-[#FAF7F2] border border-[#E6DCCF] px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                    Status: {{ strtoupper($order->status) }} · {{ strtoupper($order->payment_method) }}
                </span>
            </div>
        </div>

        <!-- Info Nomor Pesanan & Meja -->
        <div class="grid grid-cols-2 text-xs text-stone-600 pb-2 border-b border-[#E6DCCF]">
            <div>
                <p>No. Pesanan: <strong class="text-[#2B2118] font-mono">{{ $order->code }}</strong></p>
                <p>Kasir: {{ $order->cashier->username ?? 'kasir01' }}</p>
            </div>
            <div class="text-right">
                <p>Meja: <strong class="text-kopi font-bold">#{{ str_pad($order->table_number, 2, '0', STR_PAD_LEFT) }}</strong></p>
                <p class="font-mono text-stone-400 text-[11px]">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Rincian Item Pesanan -->
        <div class="space-y-2 text-xs">
            @foreach($order->items as $item)
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-[#2B2118]">{{ $item->menu_name }}</p>
                    <p class="text-stone-400 font-mono text-[10px]">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                </div>
                <span class="font-bold font-mono text-[#2B2118]">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <!-- Rincian Biaya Resmi UKK -->
        <div class="space-y-1.5 text-xs pt-3 border-t border-[#E6DCCF] text-[#2B2118]">
            <div class="flex justify-between">
                <span class="text-stone-500">Subtotal:</span>
                <span class="font-mono">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Service (5%):</span>
                <span class="font-mono text-[#805A12]">Rp {{ number_format($order->service, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-stone-500">Pajak (10%):</span>
                <span class="font-mono text-[#805A12]">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-base font-bold text-kopi pt-2 border-t border-[#E6DCCF]">
                <span>Total:</span>
                <span class="font-mono">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>

            @if($order->payment_method === 'tunai')
            <div class="flex justify-between text-stone-500 pt-1">
                <span>Tunai:</span>
                <span class="font-mono">Rp 120.000</span>
            </div>
            <div class="flex justify-between text-emerald-700 font-bold">
                <span>Kembalian:</span>
                <span class="font-mono">Rp 4.500</span>
            </div>
            @endif
        </div>

        <!-- Footer Struk -->
        <div class="text-center pt-3 border-t border-[#E6DCCF] text-[11px] text-stone-400 font-normal">
            <p>Terima kasih atas kunjungan Anda.</p>
            <p>Sampai jumpa di senja berikutnya.</p>
        </div>
    </div>
</div>
@endsection

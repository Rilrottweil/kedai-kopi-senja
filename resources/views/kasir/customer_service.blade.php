@extends('layouts.kasir')

@section('title', 'Layanan Pelanggan - Reset Password')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-6">
    <div class="pb-5 border-b border-[#E6DCCF]">
        <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">LAYANAN KONSUMEN (BUTIR WAJIB 13)</span>
        <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Reset Kata Sandi Pelanggan</h2>
        <p class="text-xs text-stone-500 font-normal">Cari nomor handphone pelanggan yang lupa sandi untuk menerbitkan sandi sementara.</p>
    </div>

    <!-- Alert Password Sementara Baru Dibuat -->
    @if(session('temp_password'))
    <div class="p-5 bg-amber-50/90 border border-dashed border-[#805A12] rounded-2xl max-w-xl text-center space-y-2">
        <p class="text-[10px] font-bold text-[#805A12] uppercase tracking-wider">Kata Sandi Sementara Berhasil Dibuat:</p>
        <div class="text-2xl font-mono font-bold text-kopi tracking-widest bg-white py-2 px-5 rounded-xl border border-amber-200 inline-block shadow-sm">
            {{ session('temp_password') }}
        </div>
        <p class="text-xs text-amber-900 font-normal">
            Sampaikan kode di atas ke pelanggan. Pelanggan <strong class="font-semibold">wajib menggantinya</strong> saat login berikutnya di aplikasi APK (Gate <code class="bg-amber-100 px-1 py-0.5 rounded text-[11px]">must_change_password</code>).
        </p>
    </div>
    @endif

    <div class="max-w-xl bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm space-y-4">
        <!-- Form Cari Nomor HP -->
        <form method="GET" action="{{ route('kasir.customer') }}" class="space-y-3">
            <label class="block text-xs font-semibold text-[#2B2118]">Nomor Handphone Pelanggan:</label>
            <div class="flex gap-2">
                <input type="text" name="phone" value="{{ request('phone', '081234567890') }}" placeholder="Contoh: 081234567890" 
                       class="flex-1 bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3.5 py-2 text-xs text-[#2B2118] focus:outline-none focus:border-kopi font-mono">
                <button type="submit" class="bg-kopi hover:bg-kopi-dark text-white px-5 py-2 rounded-xl text-xs font-semibold transition shadow-sm inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <span>Cari Akun</span>
                </button>
            </div>
        </form>

        <!-- Hasil Pencarian Akun Pelanggan -->
        @if($customer)
        <div class="mt-4 pt-4 border-t border-[#E6DCCF] space-y-3">
            <div class="bg-[#FAF7F2] p-4 rounded-xl border border-[#E6DCCF] flex justify-between items-center">
                <div>
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200/80 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Akun Ditemukan
                    </span>
                    <h4 class="font-bold text-sm text-[#2B2118] mt-1">{{ $customer->name }}</h4>
                    <p class="text-xs text-stone-500 font-mono mt-0.5 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                        <span>{{ $customer->phone }}</span>
                        <span class="text-stone-300">·</span>
                        <span>{{ $customer->email }}</span>
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('kasir.customer.reset', $customer->id) }}" onsubmit="return confirm('Reset kata sandi pelanggan {{ $customer->name }}?')">
                @csrf
                <button type="submit" class="w-full bg-[#805A12] hover:bg-[#6A490E] text-white py-2.5 rounded-xl text-xs font-semibold transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                    <span>Terbitkan Kata Sandi Sementara</span>
                </button>
            </form>
        </div>
        @elseif(request('phone'))
        <div class="mt-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-medium flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
            <span>Pelanggan dengan nomor handphone "{{ request('phone') }}" tidak ditemukan.</span>
        </div>
        @endif
    </div>
</div>
@endsection

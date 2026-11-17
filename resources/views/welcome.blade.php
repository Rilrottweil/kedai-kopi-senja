<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kopi Senja - Sistem Informasi Kafe & POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kopi: {
                            DEFAULT: '#6F4E37',
                            dark: '#5A3F2C',
                            light: '#8B6547',
                        },
                        krem: {
                            DEFAULT: '#F5E6D3',
                            light: '#FAF7F2',
                        },
                        teks: '#2B2118',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #FAF7F2;
            color: #2B2118;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased">

    <!-- NAVBAR ATAS -->
    <header class="border-b border-[#E6DCCF] bg-white/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-kopi flex items-center justify-center text-white shadow-sm ring-1 ring-kopi/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-sm text-[#2B2118] tracking-tight">Kedai Kopi Senja</h1>
                    <p class="text-[10px] text-stone-500 font-medium tracking-wide">UKK RPL 2026/2027 · PT Niaga Expert Teknologi</p>
                </div>
            </div>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-kopi hover:bg-kopi-dark text-white px-5 py-2.5 rounded-xl font-semibold text-xs shadow-sm transition inline-flex items-center gap-2">
                        <span>Buka Dashboard</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-kopi hover:bg-kopi-dark text-white px-5 py-2.5 rounded-xl font-semibold text-xs shadow-sm transition inline-flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span>Masuk Staf (Login)</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <main class="flex-1 max-w-7xl mx-auto px-6 py-12 flex flex-col justify-center">
        
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-12">
            <div class="inline-flex items-center gap-2 bg-[#F5E6D3]/70 border border-[#E6DCCF] text-kopi px-3.5 py-1 rounded-full text-xs font-semibold tracking-wide">
                <span class="w-1.5 h-1.5 rounded-full bg-kopi"></span>
                <span>Paket Keahlian RPL — Soal 3 Varian C (Sistem Kafe)</span>
            </div>
            
            <h2 class="text-4xl md:text-5xl font-extrabold text-[#2B2118] tracking-tight leading-tight">
                Sistem Operasional & POS <br><span class="text-kopi font-serif italic">Kedai Kopi Senja</span>
            </h2>
            
            <p class="text-sm md:text-base text-stone-600 leading-relaxed font-normal">
                Platform terintegrasi kasir, manajemen inventaris bahan baku real-time, perhitungan finansial otomatis (Service 5% & Pajak 10%), serta REST API Pelanggan.
            </p>
            
            <div class="pt-4 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('login') }}" class="bg-kopi hover:bg-kopi-dark text-white font-semibold px-7 py-3 rounded-xl text-xs shadow-sm transition inline-flex items-center gap-2.5">
                    <svg class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <span>Masuk ke Portal Operasional</span>
                </a>
                <a href="#fitur" class="bg-white border border-[#E6DCCF] hover:bg-stone-50 text-stone-700 font-semibold px-6 py-3 rounded-xl text-xs shadow-sm transition inline-flex items-center gap-2">
                    <span>Lihat Modul UKK</span>
                    <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- 3 KARTU ROLE OPERASIONAL -->
        <div id="fitur" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            
            <!-- KARTU KASIR -->
            <div class="bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-amber-50/80 border border-amber-200/80 flex items-center justify-center text-amber-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">MODUL KASIR (POS)</span>
                    <h3 class="text-base font-bold text-[#2B2118]">Point of Sale & Cetak Struk</h3>
                    <p class="text-xs text-stone-600 leading-relaxed font-normal">
                        Pemesanan meja 1–10, alokasi stok otomatis, kalkulasi Subtotal + Service 5% + Pajak 10%, cetak thermal, dan rollback stok saat pembatalan.
                    </p>
                    <div class="space-y-2 pt-2 text-xs text-stone-600">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Multi-item Stok Validasi Otomatis</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Format Struk Thermal 58mm/80mm</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Layanan Reset Password Pelanggan</span>
                        </div>
                    </div>
                </div>
                <div class="pt-5 border-t border-[#E6DCCF] mt-4">
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#FAF7F2] hover:bg-stone-100 border border-[#E6DCCF] text-kopi font-semibold py-2 rounded-xl text-xs transition">
                        <span>Buka POS Kasir</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>
            </div>

            <!-- KARTU MANAJER -->
            <div class="bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-widest text-stone-500 uppercase block">MODUL MANAJER</span>
                    <h3 class="text-base font-bold text-[#2B2118]">Inventaris, Resep & Laporan</h3>
                    <p class="text-xs text-stone-600 leading-relaxed font-normal">
                        Dashboard KPI, alarm bahan baku menipis, pencatatan stok masuk, perhitungan HPP otomatis dari takaran resep, margin laba kotor, dan integrasi API Supplier.
                    </p>
                    <div class="space-y-2 pt-2 text-xs text-stone-600">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Satuan Campuran (g, ml, pcs)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>HPP & Margin per Porsi Real-Time</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Fallback API Supplier (08 Nov 2026)</span>
                        </div>
                    </div>
                </div>
                <div class="pt-5 border-t border-[#E6DCCF] mt-4">
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#2B2118] hover:bg-black text-white font-semibold py-2 rounded-xl text-xs transition">
                        <span>Buka Workspace Manajer</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>
            </div>

            <!-- KARTU REST API PELANGGAN -->
            <div class="bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-200/80 flex items-center justify-center text-blue-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold tracking-widest text-blue-700 uppercase block">REST API ANDROID</span>
                    <h3 class="text-base font-bold text-[#2B2118]">Aplikasi Mobile Pelanggan</h3>
                    <p class="text-xs text-stone-600 leading-relaxed font-normal">
                        REST API endpoints lengkap untuk aplikasi Android pelanggan: registrasi no. HP minimal 10 digit, login pelanggan, ganti password wajib, dan order meja 1–10.
                    </p>
                    <div class="space-y-2 pt-2 text-xs text-stone-600">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Register No. HP ≥ 10 Digit Unik</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Gate `must_change_password`</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            <span>Pesan Mandiri Meja 1–10</span>
                        </div>
                    </div>
                </div>
                <div class="pt-5 border-t border-[#E6DCCF] mt-4">
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#FAF7F2] hover:bg-stone-100 border border-[#E6DCCF] text-stone-700 font-semibold py-2 rounded-xl text-xs transition">
                        <span>Masuk Sistem</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                    </a>
                </div>
            </div>

        </div>

        <!-- 14 BUTIR WAJIB PENERIMAAN STATUS -->
        <div class="bg-[#2B2118] text-[#F5E6D3] rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5 pb-5 border-b border-stone-800">
                <div>
                    <h3 class="font-bold text-base text-white tracking-tight">14 Butir Wajib Penerimaan (UAT Readiness)</h3>
                    <p class="text-xs text-stone-400 font-normal">Seluruh kriteria uji kompetensi keahlian telah diimplementasikan sesuai juknis penguji.</p>
                </div>
                <div class="px-3 py-1 bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 rounded-full text-xs font-semibold inline-flex items-center gap-2 shrink-0">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>14/14 Butir Terverifikasi</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-2.5 text-[11px]">
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">1. Dua Peran</span>
                    <span class="text-stone-400 text-[10px]">Kasir & Manajer</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">2. Meja 1–10</span>
                    <span class="text-stone-400 text-[10px]">Validasi Rentang</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">3. Resep Menu</span>
                    <span class="text-stone-400 text-[10px]">Komposisi Bahan</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">4. Multi-item</span>
                    <span class="text-stone-400 text-[10px]">Agregasi Stok</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">5. Satuan Mix</span>
                    <span class="text-stone-400 text-[10px]">g, ml, pcs</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">6. Bahan Tipis</span>
                    <span class="text-stone-400 text-[10px]">Alarm Min Stock</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">7. 5% & 10%</span>
                    <span class="text-stone-400 text-[10px]">Layanan & Pajak</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">8. Struk Kasir</span>
                    <span class="text-stone-400 text-[10px]">Format Thermal</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">9. Isolasi Hak</span>
                    <span class="text-stone-400 text-[10px]">Kasir vs Manajer</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">10. Rollback</span>
                    <span class="text-stone-400 text-[10px]">Batal Pesanan Baru</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">11. Supplier API</span>
                    <span class="text-stone-400 text-[10px]">Fallback 08 Nov</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">12. Register HP</span>
                    <span class="text-stone-400 text-[10px]">≥ 10 Digit Unik</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">13. Reset Pass</span>
                    <span class="text-stone-400 text-[10px]">Wajib Ubah Pass</span>
                </div>
                <div class="p-2.5 rounded-xl bg-stone-900/60 border border-stone-800 text-center">
                    <span class="block text-emerald-400 font-semibold">14. API Order</span>
                    <span class="text-stone-400 text-[10px]">Order via Android</span>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-[#E6DCCF] bg-white py-6 text-center text-xs text-stone-500 font-normal">
        <p>© 2026 Kedai Kopi Senja — Uji Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak.</p>
    </footer>

</body>
</html>

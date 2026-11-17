<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Sistem - Kedai Kopi Senja</title>
    <!-- Tailwind CSS CDN -->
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
<body class="min-h-screen flex flex-col md:flex-row antialiased">

    <!-- PANEL KIRI: BRANDING & CERITA KEDAI (50%) -->
    <div class="hidden md:flex md:w-1/2 bg-kopi text-white p-12 flex-col justify-between relative overflow-hidden select-none">
        <!-- Subtle Background Glow -->
        <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -top-20 w-80 h-80 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Header Brand -->
        <div class="flex items-center gap-3 relative z-10">
            <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center border border-white/20 shadow-sm text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg tracking-tight text-white leading-tight">Kedai Kopi Senja</h1>
                <p class="text-[10px] text-krem/80 tracking-widest uppercase font-semibold">Sistem Kasir & Manajemen</p>
            </div>
        </div>

        <!-- Storytelling -->
        <div class="space-y-4 max-w-md relative z-10 my-auto">
            <span class="text-[11px] font-semibold bg-white/10 text-krem px-3 py-1 rounded-full border border-white/15 inline-block tracking-wide">
                UJI KOMPETENSI KEAHLIAN RPL 2026/2027
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-white leading-tight tracking-tight">
                Setiap pesanan,<br>awal cerita hangat.
            </h2>
            <p class="text-xs md:text-sm text-krem/80 leading-relaxed font-normal">
                Ruang pelayanan terpadu untuk kasir dan manajer kedai. Menghubungkan pesanan pelanggan, racikan barista, hingga laporan keuangan dalam satu kesatuan sistem.
            </p>
        </div>

        <!-- Footer Info -->
        <div class="text-[11px] text-krem/60 relative z-10 border-t border-white/15 pt-4 flex justify-between items-center font-normal">
            <span>SMKN 1 Katapang × PT Niaga Expert Teknologi</span>
            <span class="font-mono">Soal 3 · Varian C</span>
        </div>
    </div>

    <!-- PANEL KANAN: FORM LOGIN STAF (50%) -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-[#FAF7F2]">
        <div class="w-full max-w-md space-y-6">

            <!-- Mobile Only Brand Header -->
            <div class="text-center md:hidden mb-6">
                <div class="w-12 h-12 rounded-xl bg-kopi text-white flex items-center justify-center mx-auto mb-2 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                    </svg>
                </div>
                <h1 class="font-bold text-lg text-[#2B2118]">Kedai Kopi Senja</h1>
                <p class="text-[11px] text-[#805A12] font-semibold uppercase tracking-wider">Point of Sale & Manajemen</p>
            </div>

            <!-- Header Form -->
            <div>
                <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Selamat Datang Kembali</h2>
                <p class="text-xs text-stone-500 mt-1 font-normal">Masuk dengan akun staf Anda untuk mulai bertugas.</p>
            </div>

            <!-- Tombol Quick-Fill Akun Demo -->
            <div class="bg-white p-3.5 rounded-2xl border border-[#E6DCCF] space-y-2.5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold text-[#805A12] uppercase tracking-wider block">Pintasan Akun Demo (UAT)</span>
                    <span class="text-[10px] text-stone-400 font-mono">1-Klik Isi</span>
                </div>
                
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillAccount('kasir@senja.test', 'password123')" 
                            class="bg-[#FAF7F2] hover:bg-[#F5E6D3]/60 border border-[#E6DCCF] p-2.5 rounded-xl text-xs font-semibold text-[#2B2118] transition text-left flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div>
                            <p class="leading-tight font-bold">kasir01</p>
                            <span class="text-[10px] text-stone-500 font-normal font-mono">kasir@senja.test</span>
                        </div>
                    </button>

                    <button type="button" onclick="fillAccount('manajer@senja.test', 'password123')" 
                            class="bg-[#FAF7F2] hover:bg-[#F5E6D3]/60 border border-[#E6DCCF] p-2.5 rounded-xl text-xs font-semibold text-[#2B2118] transition text-left flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg bg-stone-200 text-stone-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div>
                            <p class="leading-tight font-bold">Manajer</p>
                            <span class="text-[10px] text-stone-500 font-normal font-mono">manajer@senja.test</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Form Autentikasi -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Input Email / Username -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#2B2118] mb-1">Email / Username Staf</label>
                    <input type="email" id="email" name="email" value="{{ old('email', 'kasir@senja.test') }}" required autofocus
                           class="w-full bg-white border border-[#E6DCCF] rounded-xl px-3.5 py-2.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi shadow-sm transition">
                    @error('email')
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="text-xs font-semibold text-[#2B2118]">Kata Sandi</label>
                        <button type="button" onclick="togglePasswordVisibility()" class="text-[11px] font-semibold text-kopi hover:underline">
                            <span id="eye-label">Lihat Sandi</span>
                        </button>
                    </div>
                    <input type="password" id="password" name="password" value="password123" required
                           class="w-full bg-white border border-[#E6DCCF] rounded-xl px-3.5 py-2.5 text-xs text-[#2B2118] focus:outline-none focus:border-kopi shadow-sm transition">
                    @error('password')
                        <p class="text-rose-600 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Info Role -->
                <div class="flex items-center justify-between text-xs text-stone-500 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" checked class="rounded border-[#E6DCCF] text-kopi focus:ring-kopi">
                        <span class="text-xs">Ingat saya</span>
                    </label>
                    <span class="text-[11px] text-[#805A12] font-medium">Otomatis alihkan peran</span>
                </div>

                <!-- Tombol Submit Masuk -->
                <button type="submit" 
                        class="w-full bg-kopi hover:bg-kopi-dark text-white py-2.5 rounded-xl font-semibold text-xs transition shadow-sm flex items-center justify-center gap-2 mt-2">
                    <span>Masuk ke Sistem</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <div class="text-center pt-2">
                <p class="text-xs text-stone-500 font-normal">
                    Akses khusus staf. Mengalami kendala masuk? <span class="font-semibold text-[#2B2118]">Hubungi Manajer</span>.
                </p>
            </div>
        </div>
    </div>

    <!-- Script Tombol Cepat -->
    <script>
        function fillAccount(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const label = document.getElementById('eye-label');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                label.innerText = 'Sembunyikan';
            } else {
                passInput.type = 'password';
                label.innerText = 'Lihat Sandi';
            }
        }
    </script>
</body>
</html>

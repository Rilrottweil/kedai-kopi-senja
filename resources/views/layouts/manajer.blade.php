<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Kopi Senja - Manajer Workspace')</title>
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
</head>
<body class="min-h-screen flex bg-[#FAF7F2] text-[#2B2118] antialiased">

    <!-- SIDEBAR MANAJER -->
    <aside class="w-64 bg-[#231A13] text-white border-r border-stone-800 flex flex-col justify-between p-5 shrink-0 select-none">
        <div>
            <!-- BRANDING -->
            <div class="flex items-center gap-3 pb-6 border-b border-stone-800">
                <div class="w-10 h-10 rounded-xl bg-kopi flex items-center justify-center text-white shadow-sm ring-1 ring-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-sm text-[#F5E6D3] tracking-tight leading-tight">Kedai Kopi Senja</h1>
                    <span class="inline-block text-[9px] font-semibold text-stone-400 tracking-wider uppercase">Manager Workspace</span>
                </div>
            </div>

            <!-- NAVIGATION -->
            <div class="mt-6">
                <span class="text-[10px] font-bold tracking-widest text-stone-400 uppercase block mb-3 px-1">Menu Utama</span>
                <nav class="space-y-1 text-xs font-semibold">
                    <a href="{{ route('manajer.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.dashboard') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <rect x="3" y="3" width="7" height="9" rx="1"/>
                            <rect x="14" y="3" width="7" height="5" rx="1"/>
                            <rect x="14" y="12" width="7" height="9" rx="1"/>
                            <rect x="3" y="16" width="7" height="5" rx="1"/>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('manajer.ingredients') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.ingredients') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Kelola Bahan
                    </a>

                    <a href="{{ route('manajer.data-awal') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.data-awal*') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4.5 15.75v2.5A1.75 1.75 0 006.25 20h11.5a1.75 1.75 0 001.75-1.75v-2.5" />
                        </svg>
                        Impor Data CSV
                    </a>

                    <a href="{{ route('manajer.stock_in') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.stock_in') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Stok Masuk
                    </a>

                    <a href="{{ route('manajer.menus') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.menus*') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                        Menu & Resep
                    </a>

                    <a href="{{ route('manajer.reports') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('manajer.reports') ? 'bg-kopi text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800/80 hover:text-white' }}">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        Laporan Penjualan
                    </a>
                </nav>
            </div>
        </div>

        <!-- PROFILE & LOGOUT -->
        <div class="pt-4 border-t border-stone-800 space-y-3">
            <div class="bg-stone-900/60 p-3 rounded-xl border border-stone-800 text-xs">
                <p class="font-bold text-[#F5E6D3]">{{ Auth::user()->name ?? 'Rani Manajer' }}</p>
                <p class="text-stone-400 text-[11px]">Owner & Manajer Kedai</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-rose-300 hover:text-rose-200 hover:bg-stone-800/70 rounded-xl transition">
                    <svg class="w-4 h-4 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 overflow-y-auto">
        @if(session('success'))
            <div class="m-8 mb-0 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-xs font-medium flex items-center gap-3">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('warning'))
            <div class="m-8 mb-0 p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl text-xs font-medium flex items-center gap-3">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="m-8 mb-0 p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-xs font-medium flex items-center gap-3">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

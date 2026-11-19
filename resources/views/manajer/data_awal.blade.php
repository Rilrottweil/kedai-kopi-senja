@extends('layouts.manajer')

@section('title', 'Impor Data Awal - Kedai Kopi Senja')

@section('content')
<div class="p-8 max-w-5xl mx-auto space-y-6">
    <div class="pb-5 border-b border-[#E6DCCF]">
        <span class="text-[10px] font-bold tracking-widest text-[#805A12] uppercase block">IMPORT DATA AWAL</span>
        <h2 class="text-2xl font-bold text-[#2B2118] tracking-tight">Impor CSV Data Kafe</h2>
        <p class="text-xs text-stone-500 mt-1">Unggah satu CSV setiap kali. Impor menu dan bahan sebelum mengimpor resep.</p>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-xs">
            <p class="font-semibold">File tidak dapat diproses:</p>
            <ul class="list-disc ml-5 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-[#E6DCCF] rounded-2xl p-6 shadow-sm">
        <form method="POST" action="{{ route('manajer.data-awal.import') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="dataset" class="block text-xs font-semibold mb-1">Jenis data</label>
                <select id="dataset" name="dataset" required class="w-full sm:w-96 bg-[#FAF7F2] border border-[#E6DCCF] rounded-xl px-3 py-2 text-sm">
                    <option value="menu" @selected(old('dataset') === 'menu')>Menu (menu.csv)</option>
                    <option value="bahan" @selected(old('dataset') === 'bahan')>Bahan baku (bahan.csv)</option>
                    <option value="resep" @selected(old('dataset') === 'resep')>Resep (resep.csv)</option>
                </select>
            </div>
            <div>
                <label for="csv_file" class="block text-xs font-semibold mb-1">File CSV</label>
                <input id="csv_file" type="file" name="csv_file" accept=".csv,text/csv" required class="block w-full text-sm text-stone-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FAF7F2] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-kopi">
                <p class="text-[11px] text-stone-500 mt-1">Maksimal 10 MB. Angka harus memakai titik desimal dan tanpa pemisah ribuan.</p>
            </div>
            <button type="submit" class="bg-kopi hover:bg-kopi-dark text-white px-5 py-2.5 rounded-xl font-semibold text-xs transition">
                Mulai Impor
            </button>
        </form>
    </div>

    @if (session('import_report'))
        @php($report = session('import_report'))
        <section class="bg-white border border-[#E6DCCF] rounded-2xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E6DCCF] bg-[#FAF7F2]">
                <h3 class="font-bold text-sm">Laporan Impor</h3>
                <p class="text-xs text-stone-600 mt-1">
                    Baris data: {{ $report['total_rows'] }} · Berhasil: {{ $report['imported'] }} · Dilewati: {{ $report['skipped'] }}
                </p>
            </div>
            @if ($report['errors'] !== [])
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-stone-600 border-b border-[#E6DCCF]">
                            <tr>
                                <th class="p-3">Baris CSV</th>
                                <th class="p-3">Alasan dilewati</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E6DCCF]">
                            @foreach ($report['errors'] as $error)
                                <tr>
                                    <td class="p-3 font-mono">{{ $error['row'] }}</td>
                                    <td class="p-3">{{ $error['reason'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="p-5 text-xs text-emerald-800">Semua baris data berhasil diimpor.</p>
            @endif
        </section>
    @endif

    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-900">
        Setelah menu, bahan, dan resep selesai diimpor, jalankan
        <code class="font-mono">php artisan db:seed --class=SeedStokDemoSeeder</code>
        untuk menerapkan stok demo Susu UHT.
    </div>
</div>
@endsection

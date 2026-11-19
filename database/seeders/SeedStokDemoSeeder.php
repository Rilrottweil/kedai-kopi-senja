<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;
use RuntimeException;

class SeedStokDemoSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/csv/seed_stok_demo.csv');

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("File stok demo tidak ditemukan atau tidak dapat dibaca: {$path}");
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("File stok demo gagal dibuka: {$path}");
        }

        try {
            $header = fgetcsv($handle, null, ',', '"', '');

            if ($header === false) {
                throw new RuntimeException('File stok demo kosong.');
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            $positions = array_flip(array_map(static fn ($column): string => trim((string) $column), $header));

            if (! isset($positions['nama_bahan'], $positions['jumlah'], $positions['satuan'])) {
                throw new RuntimeException('Header stok demo wajib memuat nama_bahan, jumlah, dan satuan.');
            }

            while (($row = fgetcsv($handle, null, ',', '"', '')) !== false) {
                $name = trim((string) ($row[$positions['nama_bahan']] ?? ''));
                $amount = trim((string) ($row[$positions['jumlah']] ?? ''));
                $sourceUnit = strtolower(trim((string) ($row[$positions['satuan']] ?? '')));

                if ($name === '' || ! preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/', $amount)) {
                    throw new RuntimeException('Baris stok demo memiliki nama atau angka jumlah yang tidak valid.');
                }

                $nameKey = $this->nameKey($name);
                $ingredient = Ingredient::query()->where('name_key', $nameKey)->first();

                if (! $ingredient) {
                    throw new RuntimeException("Bahan '{$name}' belum diimpor. Jalankan seeder stok demo setelah impor data awal.");
                }

                $sourceBaseUnit = $this->baseUnit($sourceUnit);
                $targetBaseUnit = $this->baseUnit($ingredient->unit);

                if ($sourceBaseUnit === null || $sourceBaseUnit !== $targetBaseUnit) {
                    throw new RuntimeException("Satuan stok demo '{$sourceUnit}' tidak cocok dengan satuan bahan '{$ingredient->unit}'.");
                }

                // CSV dapat memakai liter sementara stok aplikasi disimpan dalam ml.
                $stock = (float) $amount * ($sourceUnit === 'kg' || $sourceUnit === 'liter' ? 1000 : 1);
                $stock = $ingredient->unit === 'liter' || $ingredient->unit === 'kg' ? $stock / 1000 : $stock;

                Ingredient::query()->updateOrCreate(
                    ['name_key' => $nameKey],
                    [
                        'name' => $ingredient->name,
                        'unit' => $ingredient->unit,
                        'stock' => number_format($stock, 3, '.', ''),
                    ]
                );
            }
        } finally {
            fclose($handle);
        }
    }

    private function nameKey(string $name): string
    {
        return strtolower(trim((string) preg_replace('/[^A-Za-z0-9]/', '_', trim($name)), '_'));
    }

    private function baseUnit(string $unit): ?string
    {
        return match ($unit) {
            'kg', 'g' => 'g',
            'liter', 'l', 'ml' => 'ml',
            'pcs' => 'pcs',
            default => null,
        };
    }
}

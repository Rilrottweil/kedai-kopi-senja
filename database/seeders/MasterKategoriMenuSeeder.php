<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use Illuminate\Database\Seeder;
use RuntimeException;

class MasterKategoriMenuSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/csv/master_kategori_menu.csv');

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("File master kategori tidak ditemukan atau tidak dapat dibaca: {$path}");
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("File master kategori gagal dibuka: {$path}");
        }

        try {
            $header = fgetcsv($handle, null, ',', '"', '');

            if ($header === false) {
                throw new RuntimeException('File master kategori kosong.');
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            $positions = array_flip(array_map(static fn ($column): string => trim((string) $column), $header));

            if (! isset($positions['kode_kategori'], $positions['nama_kategori'])) {
                throw new RuntimeException('Header master kategori wajib memuat kode_kategori dan nama_kategori.');
            }

            while (($row = fgetcsv($handle, null, ',', '"', '')) !== false) {
                if (! isset($row[$positions['kode_kategori']], $row[$positions['nama_kategori']])) {
                    continue;
                }

                $code = trim((string) $row[$positions['kode_kategori']]);
                $name = trim((string) $row[$positions['nama_kategori']]);

                if ($code === '' || $name === '') {
                    continue;
                }

                KategoriMenu::query()->updateOrCreate(
                    ['nama_kategori' => $name],
                    ['kode_kategori' => $code]
                );
            }
        } finally {
            fclose($handle);
        }
    }
}

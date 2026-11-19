<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\RecipeItem;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;

class CsvImportService
{
    private const DATASETS = [
        'menu' => ['kode', 'nama_menu', 'kategori', 'harga_jual'],
        'bahan' => ['kode', 'nama_bahan', 'stok_awal', 'satuan', 'harga_per_satuan'],
        'resep' => ['kode_menu', 'nama_bahan', 'takaran', 'satuan'],
    ];

    /**
     * @return array{total_rows: int, imported: int, skipped: int, errors: list<array{row: int, reason: string}>}
     */
    public function import(string $dataset, string $path): array
    {
        if (! isset(self::DATASETS[$dataset])) {
            throw new InvalidArgumentException('Jenis data CSV tidak didukung.');
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $report = ['total_rows' => 0, 'imported' => 0, 'skipped' => 0, 'errors' => []];

        try {
            $header = fgetcsv($handle, null, ',', '"', '');

            if ($header === false) {
                return $this->skipHeader($report, 'File CSV kosong.');
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            $header = array_map(static fn ($column): string => strtolower(trim((string) $column)), $header);
            $missingColumns = array_diff(self::DATASETS[$dataset], $header);

            if ($missingColumns !== [] || count($header) !== count(array_unique($header))) {
                $reason = $missingColumns === []
                    ? 'Header CSV berisi nama kolom yang duplikat.'
                    : 'Header CSV tidak lengkap. Kolom wajib: '.implode(', ', self::DATASETS[$dataset]).'.';

                return $this->skipHeader($report, $reason);
            }

            $positions = array_flip($header);
            $seen = [];
            $rowNumber = 1;

            while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
                $rowNumber++;
                $report['total_rows']++;

                if (count($values) === 1 && trim((string) $values[0]) === '') {
                    $this->addSkippedRow($report, $rowNumber, 'Baris CSV kosong.');

                    continue;
                }

                if (count($values) !== count($header)) {
                    $this->addSkippedRow($report, $rowNumber, 'Jumlah kolom pada baris tidak sesuai dengan header.');

                    continue;
                }

                $row = [];

                foreach (self::DATASETS[$dataset] as $column) {
                    $row[$column] = trim((string) $values[$positions[$column]]);
                }

                try {
                    $reason = match ($dataset) {
                        'menu' => $this->importMenu($row, $seen),
                        'bahan' => $this->importIngredient($row, $seen),
                        'resep' => $this->importRecipe($row, $seen),
                    };
                } catch (QueryException $exception) {
                    Log::warning('A CSV import row could not be saved.', [
                        'dataset' => $dataset,
                        'row' => $rowNumber,
                        'exception' => $exception->getMessage(),
                    ]);
                    $reason = 'Konflik data saat menyimpan baris (kemungkinan data duplikat).';
                }

                if ($reason !== null) {
                    $this->addSkippedRow($report, $rowNumber, $reason);

                    continue;
                }

                $report['imported']++;
            }

            $report['skipped'] = count($report['errors']);

            return $report;
        } finally {
            fclose($handle);
        }
    }

    /**
     * @param  array<string, string>  $row
     * @param  array<string, bool>  $seen
     */
    private function importMenu(array $row, array &$seen): ?string
    {
        $code = $row['kode'];
        $name = $row['nama_menu'];
        $category = $row['kategori'];
        $price = $row['harga_jual'];
        $identity = strtolower($code);
        $nameIdentity = strtolower($name);

        if ($code === '' || $name === '' || $category === '' || $price === '') {
            return 'Kode, nama menu, kategori, dan harga jual wajib diisi.';
        }

        if (! preg_match('/\A[0-9]+\z/', $price) || (int) $price < 1 || (int) $price > 4294967295) {
            return 'Harga jual harus bilangan bulat positif tanpa pemisah ribuan.';
        }

        if (isset($seen['code:'.$identity]) || isset($seen['name:'.$nameIdentity])) {
            return 'Menu duplikat pada file CSV (kode atau nama menu sudah digunakan).';
        }

        $categoryExists = DB::table('kategori_menus')
            ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($category)])
            ->exists();

        if (! $categoryExists) {
            return "Kategori '{$category}' tidak ditemukan di master kategori.";
        }

        if (Menu::query()->whereRaw('LOWER(code) = ?', [$identity])->exists()) {
            return 'Menu dengan kode atau nama tersebut sudah ada di database.';
        }

        // Legacy DemoSeeder records have no CSV code, so adopt them by their stable name.
        $existingMenu = Menu::query()->whereRaw('LOWER(name) = ?', [$nameIdentity])->first();

        if ($existingMenu?->code !== null) {
            return 'Menu dengan kode atau nama tersebut sudah ada di database.';
        }

        DB::transaction(function () use ($existingMenu, $code, $name, $category, $price): void {
            $attributes = [
                'code' => $code,
                'name' => $name,
                'category' => $category,
                'price' => (int) $price,
                'is_active' => true,
            ];

            if ($existingMenu) {
                $existingMenu->update($attributes);

                return;
            }

            Menu::query()->create($attributes);
        });

        $seen['code:'.$identity] = true;
        $seen['name:'.$nameIdentity] = true;

        return null;
    }

    /**
     * @param  array<string, string>  $row
     * @param  array<string, bool>  $seen
     */
    private function importIngredient(array $row, array &$seen): ?string
    {
        $code = $row['kode'];
        $name = $row['nama_bahan'];
        $stock = $row['stok_awal'];
        $sourceUnit = strtolower($row['satuan']);
        $unitPrice = $row['harga_per_satuan'];

        if ($code === '' || $name === '' || $stock === '' || $sourceUnit === '' || $unitPrice === '') {
            return 'Kode, nama bahan, stok awal, satuan, dan harga per satuan wajib diisi.';
        }

        if (! $this->isNonNegativeDecimal($stock) || ! $this->isNonNegativeDecimal($unitPrice)) {
            return 'Stok dan harga harus angka non-negatif dengan titik sebagai pemisah desimal.';
        }

        $unit = $this->baseUnit($sourceUnit);

        if ($unit === null) {
            return "Satuan '{$sourceUnit}' tidak didukung (gunakan kg/g, liter/ml, atau pcs).";
        }

        $nameKey = $this->nameKey($name);
        $identity = strtolower($code);

        if ($nameKey === '') {
            return 'Nama bahan tidak menghasilkan kunci yang valid.';
        }

        if (isset($seen['code:'.$identity]) || isset($seen['name:'.$nameKey])) {
            return 'Bahan duplikat pada file CSV (kode atau nama bahan sudah digunakan).';
        }

        if (Ingredient::query()->whereRaw('LOWER(code) = ?', [$identity])->exists()) {
            return 'Bahan dengan nama tersebut sudah ada di database.';
        }

        // Legacy demo ingredients have no CSV code; update those once rather than duplicating them.
        $existingIngredient = Ingredient::query()->where('name_key', $nameKey)->first();

        if ($existingIngredient?->code !== null) {
            return 'Bahan dengan nama tersebut sudah ada di database.';
        }

        $stockValue = (float) $stock * (in_array($sourceUnit, ['kg', 'liter', 'l'], true) ? 1000 : 1);
        $priceValue = (float) $unitPrice / (in_array($sourceUnit, ['kg', 'liter', 'l'], true) ? 1000 : 1);

        if ($stockValue > 999999999.999 || $priceValue > 9999999999.9999) {
            return 'Nilai stok atau harga melebihi kapasitas kolom database.';
        }

        DB::transaction(function () use ($existingIngredient, $code, $name, $nameKey, $unit, $stockValue, $priceValue): void {
            $attributes = [
                'code' => $code,
                'name' => $name,
                'name_key' => $nameKey,
                'unit' => $unit,
                'stock' => number_format($stockValue, 3, '.', ''),
                'min_stock' => 0,
                'price_per_unit' => number_format($priceValue, 4, '.', ''),
            ];

            if ($existingIngredient) {
                unset($attributes['min_stock']);
                $existingIngredient->update($attributes);

                return;
            }

            Ingredient::query()->create($attributes);
        });

        $seen['code:'.$identity] = true;
        $seen['name:'.$nameKey] = true;

        return null;
    }

    /**
     * @param  array<string, string>  $row
     * @param  array<string, bool>  $seen
     */
    private function importRecipe(array $row, array &$seen): ?string
    {
        $menuCode = $row['kode_menu'];
        $ingredientName = $row['nama_bahan'];
        $quantity = $row['takaran'];
        $sourceUnit = strtolower($row['satuan']);

        if ($menuCode === '' || $ingredientName === '' || $quantity === '' || $sourceUnit === '') {
            return 'Kode menu, nama bahan, takaran, dan satuan wajib diisi.';
        }

        if (! $this->isNonNegativeDecimal($quantity) || (float) $quantity <= 0) {
            return 'Takaran harus angka positif dengan titik sebagai pemisah desimal.';
        }

        $menu = Menu::query()->where('code', $menuCode)->first();

        if (! $menu) {
            return "Menu dengan kode '{$menuCode}' belum diimpor.";
        }

        $ingredient = Ingredient::query()->where('name_key', $this->nameKey($ingredientName))->first();

        if (! $ingredient) {
            return "Bahan '{$ingredientName}' belum diimpor atau namanya tidak cocok.";
        }

        $unit = $this->baseUnit($sourceUnit);

        if ($unit === null || $unit !== $ingredient->unit) {
            return "Satuan '{$sourceUnit}' tidak sesuai dengan satuan dasar bahan ({$ingredient->unit}).";
        }

        $quantityValue = (float) $quantity * (in_array($sourceUnit, ['kg', 'liter', 'l'], true) ? 1000 : 1);

        if ($quantityValue > 999999999.999) {
            return 'Takaran melebihi kapasitas kolom database.';
        }

        $identity = $menu->id.':'.$ingredient->id;

        if (isset($seen[$identity])) {
            return 'Kombinasi menu dan bahan duplikat pada file CSV.';
        }

        if (RecipeItem::query()->where('menu_id', $menu->id)->where('ingredient_id', $ingredient->id)->exists()) {
            return 'Resep untuk kombinasi menu dan bahan tersebut sudah ada di database.';
        }

        DB::transaction(function () use ($menu, $ingredient, $quantityValue): void {
            RecipeItem::query()->create([
                'menu_id' => $menu->id,
                'ingredient_id' => $ingredient->id,
                'quantity' => number_format($quantityValue, 3, '.', ''),
            ]);
        });

        $seen[$identity] = true;

        return null;
    }

    private function isNonNegativeDecimal(string $value): bool
    {
        return preg_match('/\A[0-9]+(?:\.[0-9]+)?\z/', $value) === 1;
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

    private function nameKey(string $name): string
    {
        return strtolower(trim((string) preg_replace('/[^A-Za-z0-9]/', '_', trim($name)), '_'));
    }

    /**
     * @param  array{total_rows: int, imported: int, skipped: int, errors: list<array{row: int, reason: string}>}  $report
     * @return array{total_rows: int, imported: int, skipped: int, errors: list<array{row: int, reason: string}>}
     */
    private function skipHeader(array $report, string $reason): array
    {
        $report['total_rows'] = 1;
        $report['skipped'] = 1;
        $report['errors'][] = ['row' => 1, 'reason' => $reason];

        return $report;
    }

    /**
     * @param  array{total_rows: int, imported: int, skipped: int, errors: list<array{row: int, reason: string}>}  $report
     */
    private function addSkippedRow(array &$report, int $rowNumber, string $reason): void
    {
        $report['errors'][] = ['row' => $rowNumber, 'reason' => $reason];
        $report['skipped']++;
    }
}

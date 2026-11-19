<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\RecipeItem;
use App\Models\User;
use Database\Seeders\MasterKategoriMenuSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DataAwalImportControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_manager_imports_valid_menu_rows_and_receives_skip_reasons(): void
    {
        $this->seed(MasterKategoriMenuSeeder::class);
        $this->seed(MasterKategoriMenuSeeder::class);
        $manager = User::factory()->create(['role' => 'manajer']);
        Menu::query()->create([
            'name' => 'Espresso',
            'category' => 'Kopi',
            'price' => 18000,
        ]);
        $csv = UploadedFile::fake()->createWithContent('menu.csv', implode("\n", [
            'kode,nama_menu,kategori,harga_jual',
            'MNU-901,Kopi Pagi,Minuman,18000',
            'MNU-901,Kopi Duplikat,Minuman,20000',
            ',Menu Tanpa Kode,Minuman,12000',
            'MNU-902,Menu Harga Salah,Minuman,"1,800"',
            'MNU-903,Teh Sore,Minuman,15000',
            'MNU-904,Espresso,Minuman,18000',
        ]));

        $response = $this->actingAs($manager)
            ->from(route('manajer.data-awal'))
            ->post(route('manajer.data-awal.import'), [
                'dataset' => 'menu',
                'csv_file' => $csv,
            ]);

        $response->assertRedirect(route('manajer.data-awal'))
            ->assertSessionHas('import_report', static fn (array $report): bool => $report['total_rows'] === 6
                && $report['imported'] === 3
                && $report['skipped'] === 3
                && array_column($report['errors'], 'row') === [3, 4, 5]);

        $this->assertDatabaseHas('menus', ['code' => 'MNU-901', 'name' => 'Kopi Pagi', 'price' => 18000]);
        $this->assertDatabaseHas('menus', ['code' => 'MNU-903', 'name' => 'Teh Sore']);
        $this->assertDatabaseHas('menus', ['code' => 'MNU-904', 'name' => 'Espresso', 'category' => 'Minuman']);
        $this->assertDatabaseCount('menus', 3);
    }

    public function test_manager_imports_ingredient_stock_and_price_in_base_units(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);
        Ingredient::query()->create([
            'name' => 'Susu UHT',
            'name_key' => 'susu_uht',
            'unit' => 'ml',
            'stock' => 300,
            'min_stock' => 500,
            'price_per_unit' => 24,
        ]);
        $csv = UploadedFile::fake()->createWithContent('bahan.csv', implode("\n", [
            'kode,nama_bahan,stok_awal,satuan,harga_per_satuan',
            'BHN-901,Susu UHT,20,liter,18000',
        ]));

        $response = $this->actingAs($manager)
            ->from(route('manajer.data-awal'))
            ->post(route('manajer.data-awal.import'), [
                'dataset' => 'bahan',
                'csv_file' => $csv,
            ]);

        $response->assertRedirect(route('manajer.data-awal'))
            ->assertSessionHas('import_report.imported', 1);

        $ingredient = Ingredient::query()->where('name_key', 'susu_uht')->firstOrFail();

        $this->assertSame('ml', $ingredient->unit);
        $this->assertSame('BHN-901', $ingredient->code);
        $this->assertSame('20000.000', $ingredient->stock);
        $this->assertSame('18.0000', $ingredient->price_per_unit);
    }

    public function test_recipe_import_resolves_menu_code_and_normalizes_units(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);
        $menu = Menu::query()->create([
            'code' => 'MNU-801',
            'name' => 'Espresso',
            'category' => 'Minuman',
            'price' => 18000,
        ]);
        $ingredient = Ingredient::query()->create([
            'name' => 'Biji kopi arabika',
            'name_key' => 'biji_kopi_arabika',
            'unit' => 'g',
            'stock' => 5000,
            'min_stock' => 0,
            'price_per_unit' => 180,
        ]);
        $csv = UploadedFile::fake()->createWithContent('resep.csv', implode("\n", [
            'kode_menu,nama_bahan,takaran,satuan',
            'MNU-801,Biji kopi arabika,0.018,kg',
            'MNU-801,Biji kopi arabika,0.018,kg',
            'MNU-801,Biji kopi arabika,format-salah,g',
        ]));

        $response = $this->actingAs($manager)
            ->from(route('manajer.data-awal'))
            ->post(route('manajer.data-awal.import'), [
                'dataset' => 'resep',
                'csv_file' => $csv,
            ]);

        $response->assertRedirect(route('manajer.data-awal'))
            ->assertSessionHas('import_report', static fn (array $report): bool => $report['imported'] === 1
                && $report['skipped'] === 2);

        $recipe = RecipeItem::query()->where('menu_id', $menu->id)->where('ingredient_id', $ingredient->id)->firstOrFail();

        $this->assertSame('18.000', $recipe->quantity);
        $this->assertDatabaseCount('recipe_items', 1);
    }

    public function test_non_manager_cannot_open_the_csv_import_page(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($cashier)
            ->get(route('manajer.data-awal'))
            ->assertForbidden();
    }

    public function test_manager_can_view_the_csv_import_form(): void
    {
        $manager = User::factory()->create(['role' => 'manajer']);

        $this->actingAs($manager)
            ->get(route('manajer.data-awal'))
            ->assertOk()
            ->assertSee('Impor CSV Data Kafe');
    }
}

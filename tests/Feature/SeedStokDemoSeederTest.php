<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use Database\Seeders\SeedStokDemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class SeedStokDemoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_seeder_sets_imported_uht_stock_to_300_milliliters_idempotently(): void
    {
        Ingredient::query()->create([
            'name' => 'Susu UHT',
            'name_key' => 'susu_uht',
            'unit' => 'ml',
            'stock' => 20000,
            'min_stock' => 0,
            'price_per_unit' => 18,
        ]);

        $seeder = new SeedStokDemoSeeder;
        $seeder->run();
        $seeder->run();

        $this->assertSame('300.000', Ingredient::query()->where('name_key', 'susu_uht')->firstOrFail()->stock);
        $this->assertDatabaseCount('ingredients', 1);
    }

    public function test_demo_seeder_requires_initial_data_to_be_imported_first(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('belum diimpor');

        (new SeedStokDemoSeeder)->run();
    }
}

<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RecipeItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SEED PENGGUNA (Kasir, Manajer, Pelanggan)
        $kasir = User::updateOrCreate(
            ['username' => 'kasir01'],
            [
                'name' => 'kasir01',
                'email' => 'kasir@senja.test',
                'phone' => '081200000001',
                'role' => 'kasir',
                'password' => Hash::make('password123'),
                'must_change_password' => false,
            ]
        );

        $manajer = User::updateOrCreate(
            ['username' => 'rani.manajer'],
            [
                'name' => 'Rani Manajer',
                'email' => 'manajer@senja.test',
                'phone' => '081200000002',
                'role' => 'manajer',
                'password' => Hash::make('password123'),
                'must_change_password' => false,
            ]
        );

        $pelanggan = User::updateOrCreate(
            ['phone' => '081234567890'],
            [
                'name' => 'Sinta Permata',
                'username' => 'sinta',
                'email' => 'sinta@gmail.com',
                'role' => 'pelanggan',
                'password' => Hash::make('password123'),
                'must_change_password' => false,
            ]
        );

        // 2. SEED BAHAN BAKU (Sesuai Aturan UKK & Mockup Manajer)
        // Catatan: Susu UHT diatur 300 ml (0.3 Liter) persis sesuai instruksi seeder demo soal UKK!
        $susu = Ingredient::updateOrCreate(
            ['name_key' => 'susu_uht'],
            [
                'name' => 'Susu UHT',
                'unit' => 'ml',
                'stock' => 300,        // 300 ml (Kondisi Demo UKK)
                'min_stock' => 500,    // Menipis!
                'price_per_unit' => 24, // Rp24.000 / liter
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        $kopi = Ingredient::updateOrCreate(
            ['name_key' => 'biji_kopi_arabika'],
            [
                'name' => 'Biji Kopi Arabika',
                'unit' => 'g',
                'stock' => 180,        // 180 g
                'min_stock' => 250,    // Menipis!
                'price_per_unit' => 175, // Rp175.000 / kg
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        $cokelat = Ingredient::updateOrCreate(
            ['name_key' => 'bubuk_cokelat'],
            [
                'name' => 'Bubuk Cokelat',
                'unit' => 'g',
                'stock' => 80,         // 80 g (Kurang dari kebutuhan resep 100g -> Otomatis Habis)
                'min_stock' => 200,    // Menipis!
                'price_per_unit' => 95,
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        $sirup = Ingredient::updateOrCreate(
            ['name_key' => 'sirup_karamel'],
            [
                'name' => 'Sirup Karamel',
                'unit' => 'ml',
                'stock' => 750,
                'min_stock' => 300,
                'price_per_unit' => 68,
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        $gula = Ingredient::updateOrCreate(
            ['name_key' => 'gula_aren'],
            [
                'name' => 'Gula Aren',
                'unit' => 'g',
                'stock' => 1200,
                'min_stock' => 400,
                'price_per_unit' => 42,
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        $gelas = Ingredient::updateOrCreate(
            ['name_key' => 'gelas_takeaway'],
            [
                'name' => 'Gelas Takeaway',
                'unit' => 'pcs',
                'stock' => 86,
                'min_stock' => 30,
                'price_per_unit' => 1800,
                'price_updated_at' => '2026-11-08 10:00:00',
            ]
        );

        // 3. SEED MENU & RESEP
        // Menu 1: Kopi Susu Senja
        $menuKopiSusu = Menu::updateOrCreate(
            ['name' => 'Kopi Susu Senja'],
            ['category' => 'Kopi', 'price' => 24000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuKopiSusu->id, 'ingredient_id' => $kopi->id], ['quantity' => 18]);
        RecipeItem::updateOrCreate(['menu_id' => $menuKopiSusu->id, 'ingredient_id' => $susu->id], ['quantity' => 150]);
        RecipeItem::updateOrCreate(['menu_id' => $menuKopiSusu->id, 'ingredient_id' => $gula->id], ['quantity' => 20]);
        RecipeItem::updateOrCreate(['menu_id' => $menuKopiSusu->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // Menu 2: Matcha Latte
        $menuMatcha = Menu::updateOrCreate(
            ['name' => 'Matcha Latte'],
            ['category' => 'Nonkopi', 'price' => 26000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuMatcha->id, 'ingredient_id' => $susu->id], ['quantity' => 150]);
        RecipeItem::updateOrCreate(['menu_id' => $menuMatcha->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // Menu 3: Espresso
        $menuEspresso = Menu::updateOrCreate(
            ['name' => 'Espresso'],
            ['category' => 'Kopi', 'price' => 18000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuEspresso->id, 'ingredient_id' => $kopi->id], ['quantity' => 18]);
        RecipeItem::updateOrCreate(['menu_id' => $menuEspresso->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // Menu 4: Iced Americano
        $menuAmericano = Menu::updateOrCreate(
            ['name' => 'Iced Americano'],
            ['category' => 'Kopi', 'price' => 22000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuAmericano->id, 'ingredient_id' => $kopi->id], ['quantity' => 18]);
        RecipeItem::updateOrCreate(['menu_id' => $menuAmericano->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // Menu 5: Butter Croissant (Makanan)
        $menuCroissant = Menu::updateOrCreate(
            ['name' => 'Butter Croissant'],
            ['category' => 'Makanan', 'price' => 28000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuCroissant->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // Menu 6: Cokelat Hangat (Status Otomatis Habis karena butuh 100g cokelat, stok hanya 80g)
        $menuCokelat = Menu::updateOrCreate(
            ['name' => 'Cokelat Hangat'],
            ['category' => 'Nonkopi', 'price' => 25000, 'is_active' => true]
        );
        RecipeItem::updateOrCreate(['menu_id' => $menuCokelat->id, 'ingredient_id' => $cokelat->id], ['quantity' => 100]);
        RecipeItem::updateOrCreate(['menu_id' => $menuCokelat->id, 'ingredient_id' => $susu->id], ['quantity' => 150]);
        RecipeItem::updateOrCreate(['menu_id' => $menuCokelat->id, 'ingredient_id' => $gelas->id], ['quantity' => 1]);

        // 4. SEED PESANAN AWAL DEMO (Sesuai Mockup Daftar Pesanan)
        // Pesanan 1: Selesai (#PS-0242)
        $orderSelesai = Order::updateOrCreate(
            ['code' => '#PS-0242'],
            [
                'customer_id' => $pelanggan->id,
                'cashier_id' => $kasir->id,
                'source' => 'kasir',
                'table_number' => 4,
                'payment_method' => 'tunai',
                'status' => 'selesai',
                'subtotal' => 100000,
                'service' => 5000,
                'tax' => 10500,
                'total' => 115500,
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $orderSelesai->id, 'menu_id' => $menuKopiSusu->id],
            ['menu_name' => 'Kopi Susu Senja', 'price' => 24000, 'quantity' => 2]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $orderSelesai->id, 'menu_id' => $menuMatcha->id],
            ['menu_name' => 'Matcha Latte', 'price' => 26000, 'quantity' => 2]
        );

        // Pesanan 2: Diproses (#PS-0243)
        $orderProses = Order::updateOrCreate(
            ['code' => '#PS-0243'],
            [
                'customer_id' => $pelanggan->id,
                'cashier_id' => $kasir->id,
                'source' => 'kasir',
                'table_number' => 7,
                'payment_method' => 'tunai',
                'status' => 'diproses',
                'subtotal' => 48000,
                'service' => 2400,
                'tax' => 5040,
                'total' => 55440,
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $orderProses->id, 'menu_id' => $menuKopiSusu->id],
            ['menu_name' => 'Kopi Susu Senja', 'price' => 24000, 'quantity' => 2]
        );

        // Pesanan 3: Baru (#PS-0244)
        $orderBaru = Order::updateOrCreate(
            ['code' => '#PS-0244'],
            [
                'customer_id' => $pelanggan->id,
                'cashier_id' => $kasir->id,
                'source' => 'kasir',
                'table_number' => 2,
                'payment_method' => 'qris',
                'status' => 'baru',
                'subtotal' => 20000,
                'service' => 1000,
                'tax' => 2100,
                'total' => 23100,
            ]
        );
        OrderItem::updateOrCreate(
            ['order_id' => $orderBaru->id, 'menu_id' => $menuAmericano->id],
            ['menu_name' => 'Iced Americano', 'price' => 20000, 'quantity' => 1]
        );
    }
}
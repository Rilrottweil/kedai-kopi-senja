<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Membuat Pesanan Baru (Kasir & Pelanggan APK)
     * Memenuhi UC04, UC16 (Validasi Stok), UC17 (Hitung Biaya)
     */
    public function createOrder(array $data, ?User $actor = null): Order
    {
        // 1. Validasi Meja (Rentang 1-10)
        $tableNumber = (int) ($data['table_number'] ?? 0);
        if ($tableNumber < 1 || $tableNumber > 10) {
            throw new Exception("Nomor meja tidak valid. Pilihan meja harus antara 1 sampai 10.");
        }

        // 2. Validasi Batasan Pelanggan: Hanya boleh punya 1 pesanan status 'baru'
        if ($actor && $actor->isPelanggan()) {
            $hasActiveNewOrder = Order::where('customer_id', $actor->id)
                ->where('status', 'baru')
                ->exists();

            if ($hasActiveNewOrder) {
                throw new Exception("Anda masih memiliki pesanan aktif berstatus Baru. Harap selesaikan pesanan sebelumnya terlebih dahulu.");
            }
        }

        $items = $data['items'] ?? [];
        if (empty($items)) {
            throw new Exception("Keranjang pesanan masih kosong.");
        }

        // 3. Validasi Menu & Hitung Kebutuhan Bahan Gabungan (Butir Inti 4)
        $totalIngredientNeeds = []; // [ingredient_id => ['name' => ..., 'needed' => ..., 'unit' => ...]]
        $menuSnapshots = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $menuId = $item['menu_id'];
            $qty = (int) $item['quantity'];

            if ($qty <= 0) continue;

            $menu = Menu::with('recipeItems.ingredient')->find($menuId);

            if (!$menu) {
                throw new Exception("Menu dengan ID #{$menuId} tidak ditemukan.");
            }

            // UC16: Menu harus aktif dan memiliki resep
            if (!$menu->is_active) {
                throw new Exception("Menu '{$menu->name}' sedang dinonaktifkan dan tidak dapat dipesan.");
            }

            if ($menu->recipeItems->isEmpty()) {
                throw new Exception("Menu '{$menu->name}' belum memiliki komposisi resep dan tidak dapat dipesan.");
            }

            $itemSubtotal = $menu->price * $qty;
            $subtotal += $itemSubtotal;

            $menuSnapshots[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $qty,
                'menu_model' => $menu,
            ];

            // Akumulasi kebutuhan bahan gabungan seluruh item
            foreach ($menu->recipeItems as $recipe) {
                $ingId = $recipe->ingredient_id;
                $needed = (float) $recipe->quantity * $qty;

                if (!isset($totalIngredientNeeds[$ingId])) {
                    $totalIngredientNeeds[$ingId] = [
                        'ingredient' => $recipe->ingredient,
                        'name' => $recipe->ingredient->name,
                        'unit' => $recipe->ingredient->unit,
                        'total_needed' => 0,
                    ];
                }

                $totalIngredientNeeds[$ingId]['total_needed'] += $needed;
            }
        }

        // 4. Periksa Apakah Stok Mencukupi untuk Semua Bahan Gabungan
        foreach ($totalIngredientNeeds as $need) {
            $ingredient = $need['ingredient'];
            $availableStock = (float) $ingredient->stock;
            $required = $need['total_needed'];

            if ($availableStock < $required) {
                $shortage = $required - $availableStock;
                // Format angka rapi: hilangkan desimal nol jika bilangan bulat
                $shortageStr = rtrim(rtrim(number_format($shortage, 2, '.', ''), '0'), '.');
                throw new Exception("Stok tidak cukup: {$need['name']} (kurang {$shortageStr} {$need['unit']}).");
            }
        }

        // 5. Kalkulasi Finansial Sesuai Rumus UKK (Butir Inti 7)
        // Service = 5% dari subtotal
        $service = (int) round($subtotal * 0.05);
        // Pajak = 10% dari (subtotal + service)
        $tax = (int) round(($subtotal + $service) * 0.10);
        $total = $subtotal + $service + $tax;

        // 6. Simpan Transaksi & Potong Stok secara Atomik (Database Transaction)
        return DB::transaction(function () use ($actor, $data, $tableNumber, $subtotal, $service, $tax, $total, $menuSnapshots, $totalIngredientNeeds) {
            // Generate Kode Pesanan (#PS-XXXX)
            $orderCount = Order::count() + 245; // Mengikuti penomoran unik demo
            $orderCode = '#PS-' . str_pad($orderCount, 4, '0', STR_PAD_LEFT);

            $source = ($actor && $actor->isPelanggan()) ? 'apk' : 'kasir';
            $cashierId = ($source === 'kasir' && $actor) ? $actor->id : null;
            $customerId = ($source === 'apk' && $actor) ? $actor->id : ($data['customer_id'] ?? null);

            $order = Order::create([
                'code' => $orderCode,
                'customer_id' => $customerId,
                'cashier_id' => $cashierId,
                'source' => $source,
                'table_number' => $tableNumber,
                'payment_method' => $data['payment_method'] ?? 'tunai',
                'status' => 'baru',
                'subtotal' => $subtotal,
                'service' => $service,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Simpan Item Snapshot
            foreach ($menuSnapshots as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'menu_name' => $item['menu_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }

            // Kurangi Stok Bahan Baku Sesuai Takaran Resep x Jumlah Porsi
            foreach ($totalIngredientNeeds as $need) {
                $ingredient = $need['ingredient'];
                $ingredient->decrement('stock', $need['total_needed']);
            }

            return $order->load('items');
        });
    }

    /**
     * Mengubah Status Pesanan Secara Berurutan (UC06)
     * Alur Wajib: baru -> diproses -> selesai
     */
    public function updateOrderStatus(Order $order, string $newStatus, User $actor): Order
    {
        if (!$actor->isKasir()) {
            throw new Exception("Hanya kasir yang memiliki hak akses untuk mengubah status pesanan.");
        }

        $validTransitions = [
            'baru' => 'diproses',
            'diproses' => 'selesai',
        ];

        if (!isset($validTransitions[$order->status]) || $validTransitions[$order->status] !== $newStatus) {
            throw new Exception("Perubahan status tidak valid. Alur harus berurutan: Baru → Diproses → Selesai.");
        }

        $order->update(['status' => $newStatus]);
        return $order;
    }

    /**
     * Membatalkan Pesanan (UC07)
     * Hanya saat status 'baru', hanya oleh kasir, dan stok kembali otomatis
     */
    public function cancelOrder(Order $order, User $actor): Order
    {
        if (!$actor->isKasir()) {
            throw new Exception("Hanya kasir yang memiliki hak akses untuk membatalkan pesanan.");
        }

        if ($order->status !== 'baru') {
            throw new Exception("Pesanan yang sudah diproses atau selesai tidak dapat dibatalkan.");
        }

        return DB::transaction(function () use ($order) {
            // Kembalikan Stok Bahan yang Telah Dialokasikan
            $order->load('items.menu.recipeItems.ingredient');

            foreach ($order->items as $item) {
                if ($item->menu) {
                    foreach ($item->menu->recipeItems as $recipe) {
                        $returnedQty = (float) $recipe->quantity * $item->quantity;
                        $recipe->ingredient->increment('stock', $returnedQty);
                    }
                }
            }

            $order->update(['status' => 'batal']);
            return $order;
        });
    }
}
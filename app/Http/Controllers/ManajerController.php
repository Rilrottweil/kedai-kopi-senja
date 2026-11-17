<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RecipeItem;
use App\Models\StockIn;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ManajerController extends Controller
{
    /**
     * Dashboard Operasional Manajer - Sesuai Mockup Gambar 4
     */
    public function dashboard()
    {
        // 1. KPI Cards
        $lowStockCount = Ingredient::whereColumn('stock', '<=', 'min_stock')->count();
        $menus = Menu::with('recipeItems.ingredient')->get();
        $outOfStockCount = $menus->filter(fn($menu) => !$menu->isAvailable())->count();
        $ordersTodayCount = Order::whereDate('created_at', today())->count();

        // 2. Daftar Bahan Baku
        $ingredients = Ingredient::orderByRaw('stock <= min_stock DESC')->get();

        return view('manajer.dashboard', compact(
            'lowStockCount',
            'outOfStockCount',
            'ordersTodayCount',
            'ingredients'
        ));
    }

    /**
     * Kelola Bahan & Batas Minimum (UC09)
     */
    public function ingredients()
    {
        $ingredients = Ingredient::orderBy('name')->get();
        return view('manajer.bahan', compact('ingredients'));
    }

    public function storeIngredient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'unit' => 'required|in:g,ml,pcs',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $nameKey = strtolower(trim(preg_replace('/[^A-Za-z0-9]/', '_', $request->name)));

        if (Ingredient::where('name_key', $nameKey)->exists()) {
            return back()->with('error', "Bahan dengan nama tersebut sudah ada (nama tidak boleh ganda).");
        }

        Ingredient::create([
            'name' => $request->name,
            'name_key' => $nameKey,
            'unit' => $request->unit,
            'stock' => 0,
            'min_stock' => $request->min_stock,
            'price_per_unit' => 0,
        ]);

        return back()->with('success', "Bahan baru berhasil ditambahkan!");
    }

    public function updateMinStock(Request $request, $id)
    {
        $request->validate(['min_stock' => 'required|numeric|min:0']);
        $ingredient = Ingredient::findOrFail($id);
        $ingredient->update(['min_stock' => $request->min_stock]);

        return back()->with('success', "Batas minimum {$ingredient->name} berhasil diperbarui.");
    }

    /**
     * Catat Stok Masuk (UC12)
     */
    public function stockIn()
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $stockIns = StockIn::with(['ingredient', 'creator'])->latest()->paginate(10);

        return view('manajer.stok_masuk', compact('ingredients', 'stockIns'));
    }

    public function storeStockIn(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $ingredient = Ingredient::findOrFail($request->ingredient_id);
        
        StockIn::create([
            'date' => $request->date,
            'ingredient_id' => $ingredient->id,
            'quantity' => $request->quantity,
            'created_by' => Auth::id(),
        ]);

        $ingredient->increment('stock', $request->quantity);

        return back()->with('success', "Stok {$ingredient->name} bertambah sebesar {$request->quantity} {$ingredient->unit}!");
    }

    /**
     * Integrasi Layanan Supplier (UC15 & Butir Wajib 11)
     */
    public function syncSupplier()
    {
        $supplierUrl = env('SUPPLIER_API_URL', 'http://127.0.0.1:9999/api/prices');
        $apiKey = env('SUPPLIER_API_KEY', 'dummy-key');

        try {
            // Simulasi panggilan API ke layanan Supplier
            $response = Http::timeout(3)->withHeaders(['X-API-KEY' => $apiKey])->get($supplierUrl);

            if ($response->successful()) {
                $prices = $response->json('data') ?? [];
                foreach ($prices as $item) {
                    Ingredient::where('name_key', $item['name_key'])->update([
                        'price_per_unit' => $item['price_per_unit'],
                        'price_updated_at' => now(),
                    ]);
                }
                return back()->with('success', "Harga bahan baku berhasil disinkronisasi dari layanan Supplier!");
            }
            throw new Exception("Layanan Supplier mengembalikan respon error.");
        } catch (Exception $e) {
            // Fallback: Sesuai aturan soal UKK Halaman 9 & Butir 11
            return back()->with('warning', "Layanan Supplier tidak dapat dihubungi. Sistem tetap berjalan normal menggunakan harga tersimpan terakhir (08 November 2026).");
        }
    }

    /**
     * Kelola Menu & Komposisi Resep (UC10 & UC11)
     */
    public function menus()
    {
        $menus = Menu::with('recipeItems.ingredient')->orderBy('category')->orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('manajer.menu', compact('menus', 'ingredients'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:menus,name',
            'category' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
        ]);

        Menu::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'is_active' => true,
        ]);

        return back()->with('success', "Menu '{$request->name}' berhasil dibuat! Silakan atur komposisi resep bahan bakunya.");
    }

    public function toggleMenuStatus($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => !$menu->is_active]);

        $statusStr = $menu->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Menu {$menu->name} berhasil {$statusStr}.");
    }

    public function updateRecipe(Request $request, $id)
    {
        $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity' => 'required|numeric|min:0.001',
        ]);

        $menu = Menu::findOrFail($id);

        RecipeItem::updateOrCreate(
            [
                'menu_id' => $menu->id,
                'ingredient_id' => $request->ingredient_id,
            ],
            [
                'quantity' => $request->quantity,
            ]
        );

        return back()->with('success', "Komposisi bahan untuk '{$menu->name}' berhasil diperbarui!");
    }

    public function destroyRecipeItem($menuId, $recipeId)
    {
        $recipe = RecipeItem::where('menu_id', $menuId)->where('id', $recipeId)->firstOrFail();
        $recipe->delete();

        return back()->with('success', "Bahan resep berhasil dihapus dari menu.");
    }

    /**
     * Laporan Penjualan & Margin (UC13 & UC14)
     */
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // Ambil pesanan selesai pada rentang tanggal
        $orders = Order::where('status', 'selesai')
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ])
            ->with(['items.menu.recipeItems.ingredient', 'cashier'])
            ->get();

        $totalOmzet = $orders->sum('total');
        $totalSubtotal = $orders->sum('subtotal');
        $totalService = $orders->sum('service');
        $totalTax = $orders->sum('tax');

        // Hitung penjualan per menu & HPP
        $menuReports = [];
        $totalHpp = 0;

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $menuId = $item->menu_id;
                $menuName = $item->menu ? $item->menu->name : ($item->menu_name ?? 'Menu Dihapus');
                $category = $item->menu ? $item->menu->category : 'Lainnya';
                $hppPerUnit = $item->menu ? $item->menu->hpp : 0;
                $itemHpp = $hppPerUnit * $item->quantity;
                $itemSubtotal = $item->price * $item->quantity;

                $totalHpp += $itemHpp;

                if (!isset($menuReports[$menuId])) {
                    $menuReports[$menuId] = [
                        'name' => $menuName,
                        'category' => $category,
                        'price' => $item->price,
                        'qty_sold' => 0,
                        'total_sales' => 0,
                        'hpp_per_unit' => $hppPerUnit,
                        'total_hpp' => 0,
                        'margin_rp' => 0,
                        'margin_pct' => 0,
                    ];
                }

                $menuReports[$menuId]['qty_sold'] += $item->quantity;
                $menuReports[$menuId]['total_sales'] += $itemSubtotal;
                $menuReports[$menuId]['total_hpp'] += $itemHpp;
            }
        }

        // Hitung margin per menu
        foreach ($menuReports as &$rep) {
            $rep['margin_rp'] = $rep['total_sales'] - $rep['total_hpp'];
            $rep['margin_pct'] = $rep['total_sales'] > 0 ? round(($rep['margin_rp'] / $rep['total_sales']) * 100, 1) : 0;
        }
        unset($rep);

        // Urutkan berdasarkan omzet tertinggi
        usort($menuReports, fn($a, $b) => $b['total_sales'] <=> $a['total_sales']);

        $totalGrossProfit = $totalSubtotal - $totalHpp;
        $overallMarginPct = $totalSubtotal > 0 ? round(($totalGrossProfit / $totalSubtotal) * 100, 1) : 0;

        return view('manajer.laporan', compact(
            'startDate',
            'endDate',
            'orders',
            'totalOmzet',
            'totalSubtotal',
            'totalService',
            'totalTax',
            'totalHpp',
            'totalGrossProfit',
            'overallMarginPct',
            'menuReports'
        ));
    }
}

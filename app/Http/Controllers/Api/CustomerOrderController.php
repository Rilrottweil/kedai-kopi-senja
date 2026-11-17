<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Ambil Daftar Menu Aktif & Ketersediaan Stok (Butir Wajib 14)
     */
    public function menus(): JsonResponse
    {
        $menus = Menu::with('recipeItems.ingredient')
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->map(function ($menu) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'category' => $menu->category,
                    'price' => $menu->price,
                    'formatted_price' => 'Rp ' . number_format($menu->price, 0, ',', '.'),
                    'is_available' => $menu->isAvailable(),
                    'status_label' => $menu->isAvailable() ? 'Tersedia' : 'Stok Habis',
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $menus,
        ]);
    }

    /**
     * Buat Pesanan Mandiri Pelanggan (Butir Wajib 14)
     * Validasi nomor meja 1-10, multi-item stok deduksi, dan gate must_change_password.
     */
    public function storeOrder(Request $request): JsonResponse
    {
        $user = $request->attributes->get('auth_user');

        // Pemeriksaan Butir Wajib 13: Akun dengan must_change_password DIBLOKIR dari membuat pesanan
        if ($user->must_change_password) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password akun Anda telah di-reset oleh Kasir. Anda WAJIB mengubah password terlebih dahulu melalui endpoint /api/customer/change-password sebelum dapat melakukan pemesanan (Butir Wajib 13).',
                'must_change_password' => true,
            ], 403);
        }

        $request->validate([
            'table_number' => 'required|integer|min:1|max:10',
            'payment_method' => 'nullable|in:tunai,qris',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'table_number.min' => 'Nomor meja minimal adalah Meja 1 (Butir Wajib 2).',
            'table_number.max' => 'Nomor meja maksimal adalah Meja 10 (Butir Wajib 2).',
            'items.required' => 'Keranjang pesanan tidak boleh kosong.',
        ]);

        $payload = [
            'table_number' => $request->table_number,
            'payment_method' => $request->payment_method ?? 'qris',
            'items' => $request->items,
            'customer_id' => $user->id,
        ];

        try {
            $order = $this->orderService->createOrder($payload, $user);

            return response()->json([
                'status' => 'success',
                'message' => "Pesanan {$order->code} berhasil dibuat! Stok bahan baku telah dialokasikan.",
                'data' => [
                    'order' => [
                        'id' => $order->id,
                        'code' => $order->code,
                        'table_number' => $order->table_number,
                        'status' => $order->status,
                        'payment_method' => $order->payment_method,
                        'subtotal' => $order->subtotal,
                        'service_5_pct' => $order->service,
                        'tax_10_pct' => $order->tax,
                        'total' => $order->total,
                        'created_at' => $order->created_at->toIso8601String(),
                        'items' => $order->items->map(fn($item) => [
                            'menu_name' => $item->menu_name,
                            'price' => $item->price,
                            'quantity' => $item->quantity,
                            'subtotal' => $item->price * $item->quantity,
                        ]),
                    ]
                ]
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Riwayat Pesanan Pelanggan (Butir Wajib 14)
     */
    public function myOrders(Request $request): JsonResponse
    {
        $user = $request->attributes->get('auth_user');

        $orders = Order::where('customer_id', $user->id)
            ->with('items')
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'code' => $order->code,
                    'table_number' => $order->table_number,
                    'status' => $order->status,
                    'total' => $order->total,
                    'created_at' => $order->created_at->format('d/m/Y H:i'),
                    'items_count' => $order->items->sum('quantity'),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    /**
     * Detail Pesanan / Struk Digital Pelanggan
     */
    public function showOrder(Request $request, $id): JsonResponse
    {
        $user = $request->attributes->get('auth_user');

        $order = Order::where('customer_id', $user->id)
            ->where('id', $id)
            ->with(['items'])
            ->first();

        if (!$order) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesanan tidak ditemukan atau bukan milik Anda.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $order->id,
                'code' => $order->code,
                'table_number' => $order->table_number,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'subtotal' => $order->subtotal,
                'service' => $order->service,
                'tax' => $order->tax,
                'total' => $order->total,
                'created_at' => $order->created_at->format('d M Y, H:i'),
                'items' => $order->items->map(fn($item) => [
                    'menu_name' => $item->menu_name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity,
                ]),
            ],
        ]);
    }
}

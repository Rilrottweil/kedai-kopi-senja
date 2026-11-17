<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Halaman Utama POS Kasir (Buat Pesanan) - Sesuai Mockup Gambar 2
     */
    public function pos(Request $request)
    {
        $category = $request->query('category', 'all');

        $query = Menu::with('recipeItems.ingredient')->where('is_active', true);
        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $menus = $query->get()->map(function ($menu) {
            $menu->available = $menu->isAvailable();
            return $menu;
        });

        return view('kasir.pos', compact('menus', 'category'));
    }

    /**
     * Proses Pembuatan Pesanan dari Keranjang POS
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:tunai,qris',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'cash_amount' => 'nullable|numeric',
        ]);

        try {
            $order = $this->orderService->createOrder($request->all(), Auth::user());

            return redirect()->route('kasir.orders.struk', $order->id)
                ->with('success', "Pesanan {$order->code} berhasil dibuat! Stok bahan otomatis terpotong.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Daftar Pesanan Hari Ini - Sesuai Mockup Gambar 3
     */
    public function orders(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Order::with('items')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15);

        return view('kasir.orders', compact('orders', 'status'));
    }

    /**
     * Detail Struk Pesanan Resmi - Sesuai Mockup Gambar 3 (Kanan)
     */
    public function struk($id)
    {
        $order = Order::with(['items', 'customer', 'cashier'])->findOrFail($id);

        return view('kasir.struk', compact('order'));
    }

    /**
     * Memajukan Status Pesanan: Baru -> Diproses -> Selesai (UC06)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:diproses,selesai']);
        $order = Order::findOrFail($id);

        try {
            $this->orderService->updateOrderStatus($order, $request->status, Auth::user());
            return back()->with('success', "Status pesanan {$order->code} berhasil diubah menjadi: {$request->status}.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Batalkan Pesanan (Hanya saat status Baru - UC07)
     */
    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);

        try {
            $this->orderService->cancelOrder($order, Auth::user());
            return back()->with('success', "Pesanan {$order->code} berhasil dibatalkan. Stok bahan telah dikembalikan ke gudang.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Halaman Layanan Pelanggan (Reset Password - Butir Wajib 12)
     */
    public function customerService(Request $request)
    {
        $phone = $request->query('phone');
        $customer = null;

        if ($phone) {
            $customer = User::where('phone', $phone)->where('role', 'pelanggan')->first();
        }

        return view('kasir.customer_service', compact('customer', 'phone'));
    }

    /**
     * Eksekusi Reset Password Pelanggan Menjadi Sandi Sementara
     */
    public function resetCustomerPassword(Request $request, $id)
    {
        $customer = User::where('id', $id)->where('role', 'pelanggan')->firstOrFail();

        // Generate password sementara unik (misal: SENJA-7821)
        $tempPassword = 'SENJA-' . rand(1000, 9999);

        $customer->update([
            'password' => Hash::make($tempPassword),
            'must_change_password' => true, // Menandai akun WAJIB ganti password saat login berikutnya
        ]);

        return back()->with([
            'success' => "Kata sandi akun {$customer->name} ({$customer->phone}) berhasil direset!",
            'temp_password' => $tempPassword,
        ]);
    }
}
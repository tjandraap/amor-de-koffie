<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontendController extends Controller
{
    public function index()
    {
        $menus = MenuItem::where('is_active', true)->get();
        return view('index', compact('menus'));
    }

    // FUNGSI BARU UNTUK MENYIMPAN PESANAN
    public function checkout(Request $request)
    {
        // Validasi data dari JavaScript
        $validated = $request->validate([
            'customer_name'  => 'required|string',
            'customer_phone' => 'required|string',
            'order_type'     => 'required|string',
            'payment_method' => 'required|string',
            'cart'           => 'required|array|min:1',
            'cart.*.name'    => 'required|string',
            'cart.*.price'   => 'required|integer',
            'cart.*.qty'     => 'required|integer',
        ]);

        DB::beginTransaction();
        try {
            // Hitung subtotal
            $subtotal = 0;
            foreach ($validated['cart'] as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }

            $shippingFee = ($validated['order_type'] === 'Dibawa Pulang') ? 12000 : 0;
            $tax = (int) round($subtotal * 0.1);
            $total = $subtotal + $shippingFee + $tax;

            // Simpan ke tabel orders
            $order = Order::create([
                'invoice_number' => 'AMR-' . random_int(100000, 999999),
                'customer_name'  => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'order_type'     => $validated['order_type'],
                'table_number'   => $validated['order_type'] === 'Makan Di Sini' ? ($request->table_number ?? null) : null,
                'address'        => $validated['order_type'] === 'Dibawa Pulang' ? ($request->address ?? null) : null,
                'subtotal'       => $subtotal,
                'shipping_fee'   => $shippingFee,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => $validated['payment_method'],
                'status'         => 'pending',
            ]);

            // Simpan item-item pesanan ke tabel order_items
            foreach ($validated['cart'] as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'menu_name'  => $item['name'],
                    'menu_price' => $item['price'],
                    'quantity'   => $item['qty'],
                    'subtotal'   => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();

            // Kirim respon sukses ke JavaScript
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'data'    => [
                    'invoice_number' => $order->invoice_number
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan di server: ' . $e->getMessage(),
            ], 500);
        }
    }
}
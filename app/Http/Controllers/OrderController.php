<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // ============================
    // STORE ORDER (USER)
    // ============================
    public function store(Request $request)
    {
        // data dari frontend (JS)
        $items = $request->items;
        $total = $request->total;
        $payment = $request->payment_method;

        if (!$items || count($items) == 0) {
            return response()->json(['error' => 'Keranjang kosong'], 400);
        }

        // Buat kode invoice
        $code = "INV-" . rand(100000, 999999);

        // Simpan order
        $order = Order::create([
            'user_id' => Auth::id(),
            'code' => $code,
            'total' => $total,
            'payment_method' => $payment,
            'status' => 'pending'
        ]);

        // Simpan item satu²
        foreach ($items as $i) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_name' => $i["name"],
                'qty' => $i["qty"],
                'price' => $i["price"],
            ]);
        }

        return response()->json(['success' => true, 'order_code' => $code]);
    }

    // ============================
    // ADMIN — List Orders
    // ============================
    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // ============================
    // ADMIN — Order Detail (AJAX)
    // ============================
    public function show($id)
    {
        $order = Order::with('items', 'user')->findOrFail($id);

        return response()->json([
            'code' => $order->code,
            'user_name' => $order->user->name ?? 'Guest',
            'payment_method' => $order->payment_method,
            'status' => $order->status,
            'total' => $order->total,
            'items' => $order->items
        ]);
    }

    // ============================
    // ADMIN — Update Status
    // ============================
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderAdminController extends Controller
{
    // list semua orders
    public function index()
    {
        // eager load user & items
        $orders = Order::with(['user', 'items'])->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    // detail order (JSON untuk modal)
    public function show($id)
    {
        $order = Order::with(['items'])->findOrFail($id);

        $items = $order->items->map(function($i){
            return [
                'menu_name' => $i->name ?? $i->menu_name ?? 'Item',
                'qty' => $i->qty,
                'price' => $i->price,
                'subtotal' => ($i->qty * $i->price)
            ];
        });

        return response()->json([
            'id' => $order->id,
            'code' => $order->code,
            'user_name' => $order->user->name ?? 'Guest',
            'payment_method' => $order->payment_method,
            'status' => $order->status,
            'total' => number_format($order->total, 0, ',', '.'),
            'items' => $items,
            'created_at' => $order->created_at->format('d M Y H:i')
        ]);
    }

    // update status via AJAX
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true, 'status' => $order->status]);
    }
}

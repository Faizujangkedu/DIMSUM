<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->all();

        // Accept both json and form input
        $items = $data['items'] ?? json_decode($request->getContent(), true)['items'] ?? null;
        if (!$items && $request->has('items')) $items = $request->input('items');

        DB::beginTransaction();
        try {
            $order = Order::create([
                'code' => $data['code'] ?? ('INV-'.mt_rand(100000,999999)),
                'user_id' => Auth::id(),
                'payment_method' => $data['payment_method'] ?? 'UNKNOWN',
                'total' => $data['total'] ?? 0,
                'status' => 'pending',
            ]);

            // items should be array [{id, name, price, qty, image}, ...]
            foreach ($items as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $it['id'] ?? null,
                    'menu_name' => $it['name'] ?? '-',
                    'price' => $it['price'] ?? 0,
                    'qty' => $it['qty'] ?? ($it['quantity'] ?? 1),
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'order_id' => $order->id, 'code' => $order->code], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

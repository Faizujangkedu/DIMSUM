<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
{
    $cart = session()->get('cart', []);

    // Jika item sudah ada, tambahkan qty
    foreach ($cart as &$item) {
        if ($item['id'] == $request->id) {
            $item['qty']++;
            session()->put('cart', $cart);

            return response()->json([
                'status' => 'success',
                'cart_count' => array_sum(array_column($cart, 'qty'))
            ]);
        }
    }

    // Jika belum ada → tambahkan baru
    $cart[] = [
        'id' => $request->id,
        'name' => $request->name,
        'price' => $request->price,
        'image' => $request->image,
        'qty' => 1
    ];

    session()->put('cart', $cart);

    return response()->json([
        'status' => 'success',
        'cart_count' => array_sum(array_column($cart, 'qty'))
    ]);
}
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    // 🏠 DASHBOARD SUMMARY
    public function index()
    {
        $totalMenus = Menu::count();
        $totalOrders = Order::count();
        $totalUsers  = User::where('role', 'user')->count();
        $totalIncome = Order::sum('total');

        $sales = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->take(7)
        ->get();

        $dates = $sales->pluck('date');
        $totals = $sales->pluck('total');

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalOrders',
            'totalUsers',
            'totalIncome',
            'dates',
            'totals'
        ));
    }

    // 🍱 LIST MENU BERDASARKAN KATEGORI
    public function menus(Request $request)
    {
        $category = $request->query('category', 'dimsum'); // default kategori dimsum
        $menus = Menu::where('category', $category)->get();

        return view('admin.menus.index', compact('menus', 'category'));
    }

    // ➕ CREATE MENU
    public function createMenu()
    {
        return view('admin.menus.create');
    }

    // 💾 STORE MENU
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'price' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        // Menyimpan file ke storage/app/public/menus
        $imagePath = $request->file('image')->store('menus', 'public');
    }

    Menu::create([
        'name' => $request->name,
        'category' => $request->category,
        'price' => $request->price,
        'description' => $request->description,
        'image' => $imagePath, // simpan path nya
    ]);

    return redirect()->route('admin.menus')
                     ->with('success', 'Menu berhasil ditambahkan!');
}


    // ✏️ EDIT MENU
    public function editMenu($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menus.edit', compact('menu'));
    }

    // 🔁 UPDATE MENU
    public function updateMenu(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:dimsum,minuman,paket',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'price', 'description', 'category']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menus', ['category' => $menu->category])
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // ❌ DELETE MENU
    public function destroyMenu($id)
    {
        $menu = Menu::findOrFail($id);
        $category = $menu->category;
        $menu->delete();

        return redirect()->route('admin.menus', ['category' => $category])
            ->with('success', 'Menu berhasil dihapus!');
    }

    // 🧾 ORDER MANAGEMENT
    public function orders()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // 🔍 ORDER DETAIL
    public function orderDetail($id)
    {
        $order = Order::with('items.menu')->findOrFail($id);

        return response()->json([
            'code' => $order->code,
            'user_name' => $order->user->name ?? 'Guest',
            'payment_method' => $order->payment_method,
            'total' => 'Rp' . number_format($order->total, 0, ',', '.'),
            'status' => ucfirst($order->status),
            'items' => $order->items->map(function ($item) {
                return [
                    'menu_name' => $item->menu->name,
                    'price' => 'Rp' . number_format($item->price, 0, ',', '.'),
                    'qty' => $item->quantity,
                ];
            }),
        ]);
    }

    // 🔄 UPDATE ORDER STATUS
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json(['success' => true]);
    }
}

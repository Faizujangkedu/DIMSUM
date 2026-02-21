<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    // 📄 Halaman utama user dashboard
   public function index(Request $request)
{
    // Ambil kategori dari query (?category=...)
    $category = $request->get('category', 'dimsum'); // default dimsum

    // Filter menu sesuai kategori
    $menus = Menu::where('category', $category)->get();

    return view('user.dashboard', compact('menus', 'category'));
}


    // 🔍 AJAX Search (tanpa reload)
    public function search(Request $request)
    {
        $query = $request->get('query', '');

        $menus = Menu::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();

        // Return partial view untuk AJAX inject
        return view('user.partials.menu-list', compact('menus'))->render();
    }
}

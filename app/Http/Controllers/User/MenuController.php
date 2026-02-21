<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    /**
     * User dashboard — show menus by category (or all)
     */
    public function index(Request $request)
    {
        $category = $request->query('category', null);

        $query = Menu::query();
        if ($category) {
            $query->where('category', $category);
        }

        // paginate if required; for now all
        $menus = $query->orderBy('name')->get();

        return view('user.dashboard', compact('menus', 'category'));
    }

    /**
     * AJAX search -> return HTML fragment (blade partial)
     * Query param: ?query=... optionally &category=...
     */
    public function search(Request $request)
    {
        $q = $request->query('query', '');
        $category = $request->query('category', null);

        $query = Menu::query();
        if ($category) {
            $query->where('category', $category);
        }
        if ($q !== '') {
            $query->where('name', 'like', "%{$q}%");
        }

        $menus = $query->orderBy('name')->get();

        // return HTML partial (string), JS will insert into DOM
        return view('user._menu_items', compact('menus'))->render();
    }
}

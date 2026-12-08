<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class MenuController extends Controller
{
    public function home()
    {
        $signatures = MenuItem::available()->where('is_signature', true)->whereNotNull('photo')->take(4)->get();

        return view('welcome', compact('signatures'));
    }

    public function index()
    {
        $menu = MenuItem::orderBy('price')->get()->groupBy('category')
            ->sortBy(fn ($items, $cat) => array_search($cat, MenuItem::CATEGORIES));
        $cart = session('cart', []);

        return view('menu', compact('menu', 'cart'));
    }
}

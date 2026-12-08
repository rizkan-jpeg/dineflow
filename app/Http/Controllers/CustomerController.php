<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $next = $user->reservations()->with('table')->where('status', 'confirmed')->whereDate('date', '>=', today())
            ->orderBy('date')->orderBy('time')->get()->first(fn ($r) => $r->startsAt()->isFuture());
        $active = $user->orders()->with('items')->whereIn('status', ['received', 'cooking', 'ready'])->latest()->get();
        $recent = $user->orders()->withCount('items')->latest()->take(5)->get();
        $favourites = MenuItem::available()->where('is_signature', true)->whereNotNull('photo')->take(3)->get();

        return view('dashboard.user', compact('next', 'active', 'recent', 'favourites'));
    }

    public function orders(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load('items');

        return view('orders.show', compact('order'));
    }
}

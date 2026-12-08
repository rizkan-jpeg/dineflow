<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class KitchenController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items', 'user'])->whereIn('status', ['received', 'cooking', 'ready'])->oldest()->get()->groupBy('status');
        $done = Order::where('status', 'completed')->whereDate('updated_at', today())->count();

        return view('admin.kitchen', compact('orders', 'done'));
    }

    public function advance(Order $order)
    {
        $next = Order::FLOW[$order->status] ?? null;
        abort_unless($next, 422, 'Pesanan ini sudah selesai.');
        $order->update(['status' => $next]);

        return back()->with('ok', "{$order->code} → ".Order::STATUSES[$next].'.');
    }
}

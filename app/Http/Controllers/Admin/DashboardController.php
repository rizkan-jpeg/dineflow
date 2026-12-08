<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Order::whereDate('created_at', today())->where('status', '!=', 'cancelled');
        $stats = [
            'revenue' => (clone $today)->sum('total'),
            'orders' => (clone $today)->count(),
            'covers' => Reservation::whereDate('date', today())->whereIn('status', ['confirmed', 'seated', 'completed'])->sum('party_size'),
            'kitchen' => Order::whereIn('status', ['received', 'cooking'])->count(),
        ];
        $seats = DiningTable::sum('capacity');
        $slots = collect(Reservation::SLOTS)->map(fn ($t) => [
            'time' => $t,
            'guests' => Reservation::whereDate('date', today())->where('time', $t)->whereIn('status', ['confirmed', 'seated', 'completed'])->sum('party_size'),
        ]);
        $best = OrderItem::selectRaw('name, sum(qty) as qty, sum(qty * price) as revenue')
            ->whereHas('order', fn ($q) => $q->where('created_at', '>=', today()->subDays(6))->where('status', '!=', 'cancelled'))
            ->groupBy('name')->orderByDesc('qty')->take(5)->get();
        $upcoming = Reservation::with(['user', 'table'])->whereDate('date', today())->where('status', 'confirmed')->where('time', '>=', now()->format('H:i'))->orderBy('time')->take(6)->get();

        return view('dashboard.admin', compact('stats', 'seats', 'slots', 'best', 'upcoming'));
    }
}

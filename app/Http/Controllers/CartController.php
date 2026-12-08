<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public const MAX_QTY = 20;

    public function show()
    {
        [$lines, $subtotal] = $this->lines();
        $service = (int) round($subtotal * Order::SERVICE_RATE);
        $slots = collect(range(0, 16))->map(fn ($i) => now()->addMinutes(30 + $i * 15)->ceilMinutes(15))
            ->filter(fn ($t) => $t->hour >= 10 && $t->hour < 22 && $t->isToday())->map->format('H:i')->values();

        return view('cart', compact('lines', 'subtotal', 'service', 'slots'));
    }

    public function add(Request $request, MenuItem $item)
    {
        abort_unless($item->is_available, 422, 'Menu sedang habis.');
        $cart = session('cart', []);
        $cart[$item->id] = min(self::MAX_QTY, ($cart[$item->id] ?? 0) + 1);
        session(['cart' => $cart]);

        return back()->with('ok', "{$item->name} masuk keranjang.");
    }

    public function update(Request $request, MenuItem $item)
    {
        $qty = (int) $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:'.self::MAX_QTY]])['qty'];
        $cart = session('cart', []);
        if ($qty === 0) {
            unset($cart[$item->id]);
        } else {
            $cart[$item->id] = $qty;
        }
        session(['cart' => $cart]);

        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Order::TYPES))],
            'pickup_time' => ['required_if:type,pickup', 'nullable', 'date_format:H:i'],
            'note' => ['nullable', 'string', 'max:200'],
            'payment_method' => ['required', Rule::in(array_keys(Order::METHODS))],
        ], ['pickup_time.required_if' => 'Pilih jam ambil.']);

        [$lines, $subtotal] = $this->lines();
        if ($lines->isEmpty()) {
            return redirect()->route('menu')->with('error', 'Keranjang kosong.');
        }
        if ($lines->contains(fn ($l) => ! $l['item']->is_available)) {
            return back()->with('error', 'Ada menu yang baru saja habis. Hapus dulu dari keranjang.');
        }

        $order = DB::transaction(function () use ($request, $data, $lines, $subtotal) {
            $service = (int) round($subtotal * Order::SERVICE_RATE);
            $order = $request->user()->orders()->create($data + [
                'pickup_time' => $data['type'] === 'pickup' ? $data['pickup_time'] : null,
                'subtotal' => $subtotal, 'service' => $service, 'total' => $subtotal + $service,
            ]);
            foreach ($lines as $l) {
                $order->items()->create(['menu_item_id' => $l['item']->id, 'name' => $l['item']->name, 'price' => $l['item']->price, 'qty' => $l['qty']]);
            }

            return $order;
        });
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('ok', 'Pembayaran (simulasi) berhasil. Pesanan masuk ke dapur.');
    }

    /** Cart lines with current prices from the database (session only stores ids and quantities). */
    private function lines(): array
    {
        $cart = session('cart', []);
        $items = MenuItem::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $lines = collect($cart)->filter(fn ($q, $id) => isset($items[$id]))
            ->map(fn ($q, $id) => ['item' => $items[$id], 'qty' => $q, 'total' => $items[$id]->price * $q])->values();

        return [$lines, $lines->sum('total')];
    }
}

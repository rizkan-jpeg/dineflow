<x-layouts.app :title="'Pesanan '.$order->code">
    <x-page-header :eyebrow="'Pesanan '.$order->code" :title="\App\Models\Order::STATUSES[$order->status]" :subtitle="\App\Models\Order::TYPES[$order->type].($order->pickup_time ? ' · diambil pukul '.str_replace(':', '.', $order->pickup_time) : '').' · dibayar via '.\App\Models\Order::METHODS[$order->payment_method]" />
    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="panel p-6">
            <x-order-track :order="$order" />
            <table class="table mt-6">
                <tbody>
                @foreach ($order->items as $i)
                    <tr><td class="w-12 tabular-nums text-muted">{{ $i->qty }}×</td><td>{{ $i->name }}</td><td class="text-right tabular-nums">{{ rupiah($i->price * $i->qty) }}</td></tr>
                @endforeach
                </tbody>
            </table>
            @if ($order->note)<p class="mt-4 rounded-md bg-paper px-4 py-3 text-sm"><span class="text-muted">Catatan:</span> {{ $order->note }}</p>@endif
        </section>
        <aside class="panel h-fit p-5 text-sm">
            <dl class="space-y-1.5">
                <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd class="tabular-nums">{{ rupiah($order->subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Layanan</dt><dd class="tabular-nums">{{ rupiah($order->service) }}</dd></div>
                <div class="flex justify-between border-t border-line pt-2 text-base font-semibold"><dt>Total</dt><dd class="tabular-nums">{{ rupiah($order->total) }}</dd></div>
            </dl>
            <p class="mt-4 text-xs text-muted">Dipesan {{ $order->created_at->translatedFormat('j M Y, H.i') }}. Muat ulang halaman untuk melihat status terbaru.</p>
        </aside>
    </div>
</x-layouts.app>

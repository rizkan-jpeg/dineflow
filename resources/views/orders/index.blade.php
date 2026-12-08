<x-layouts.app title="Pesanan saya">
    <x-page-header eyebrow="Pesan makanan" title="Pesanan saya">
        <x-slot:actions><a href="{{ route('menu') }}" class="btn btn-primary"><x-icon name="book" /> Buka menu</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        @if ($orders->isEmpty())
            <x-empty title="Belum ada pesanan" icon="cart" />
        @else
        <table class="table">
            <thead><tr><th>Kode</th><th>Waktu</th><th>Cara</th><th class="text-right">Item</th><th class="text-right">Total</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($orders as $o)
                <tr>
                    <td><a href="{{ route('orders.show', $o) }}" class="font-mono text-sm font-medium text-brand">{{ $o->code }}</a></td>
                    <td class="text-sm">{{ $o->created_at->translatedFormat('j M, H.i') }}</td>
                    <td class="text-sm">{{ \App\Models\Order::TYPES[$o->type] }}{{ $o->pickup_time ? ' · '.str_replace(':', '.', $o->pickup_time) : '' }}</td>
                    <td class="text-right tabular-nums">{{ $o->items_count }}</td>
                    <td class="text-right tabular-nums">{{ rupiah($o->total) }}</td>
                    <td><x-badge :tone="\App\Models\Order::TONES[$o->status]">{{ \App\Models\Order::STATUSES[$o->status] }}</x-badge></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>
</x-layouts.app>

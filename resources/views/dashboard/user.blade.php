<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Akun saya" :title="'Selamat datang, '.Str::before(auth()->user()->name, ' ')" />
    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-[var(--radius-panel)] bg-ink p-6 text-paper">
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-mustard">Reservasi berikutnya</p>
            @if ($next)
                <p class="mt-3 font-display text-4xl">{{ $next->startsAt()->translatedFormat('l, j M') }}</p>
                <p class="mt-1 text-paper/70">Pukul {{ str_replace(':', '.', $next->time) }} · {{ $next->party_size }} orang · {{ $next->table->name }} ({{ $next->table->area }})</p>
                <p class="mt-4 font-mono text-sm text-paper/50">{{ $next->code }}</p>
            @else
                <p class="mt-3 font-display text-3xl">Belum ada rencana makan.</p>
                <a href="{{ route('reservations.create') }}" class="btn mt-5 bg-paper text-ink">Pesan meja</a>
            @endif
        </section>
        <section class="panel p-6">
            <p class="eyebrow">Pesanan berjalan</p>
            @forelse ($active as $o)
                <a href="{{ route('orders.show', $o) }}" class="mt-4 block">
                    <div class="flex items-baseline justify-between"><p class="font-medium">{{ $o->code }} · {{ $o->items->sum('qty') }} item</p><p class="text-sm text-muted">{{ rupiah($o->total) }}</p></div>
                    <x-order-track :order="$o" class="mt-3" />
                </a>
            @empty
                <p class="mt-3 text-sm text-muted">Tidak ada pesanan yang sedang dimasak.</p>
                <a href="{{ route('menu') }}" class="btn btn-primary mt-4">Pesan makanan</a>
            @endforelse
        </section>
    </div>
    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.2fr]">
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Riwayat pesanan</p><a href="{{ route('orders.index') }}" class="text-xs font-medium text-brand">Semua →</a></div>
            @forelse ($recent as $o)
                <a href="{{ route('orders.show', $o) }}" class="flex items-center justify-between gap-3 border-b border-line px-5 py-3 text-sm last:border-0 hover:bg-paper/60"><span><span class="font-mono">{{ $o->code }}</span> <span class="text-muted">· {{ $o->created_at->translatedFormat('j M') }}</span></span><x-badge :tone="\App\Models\Order::TONES[$o->status]">{{ \App\Models\Order::STATUSES[$o->status] }}</x-badge></a>
            @empty
                <x-empty title="Belum ada pesanan" icon="cart" />
            @endforelse
        </section>
        <section>
            <p class="eyebrow mb-3">Favorit dapur</p>
            <div class="grid grid-cols-3 gap-4">
                @foreach ($favourites as $m)
                    <form method="POST" action="{{ route('cart.add', $m) }}">@csrf
                        <button class="group block w-full text-left"><img src="{{ $m->photoUrl(400, 400) }}" alt="" class="aspect-square w-full rounded-[10px] object-cover"><p class="mt-2 font-display text-lg leading-tight group-hover:text-brand">{{ $m->name }}</p><p class="text-xs text-muted">{{ rupiah($m->price) }} · + keranjang</p></button>
                    </form>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>

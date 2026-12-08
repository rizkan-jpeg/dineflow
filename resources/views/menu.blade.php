<x-layouts.public title="Menu">
<main class="mx-auto max-w-[1180px] px-6 pt-12 pb-24">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-display text-5xl font-medium tracking-tight sm:text-6xl">Menu</h1>
        <nav class="flex flex-wrap gap-2 text-sm">@foreach ($menu->keys() as $cat)<a href="#{{ Str::slug($cat) }}" class="rounded-md border border-line px-3 py-1.5 hover:border-ink/40">{{ $cat }}</a>@endforeach</nav>
    </div>
    @foreach ($menu as $cat => $items)
        <section id="{{ Str::slug($cat) }}" class="mt-14 scroll-mt-6">
            <h2 class="border-b-2 border-ink pb-3 font-display text-3xl italic">{{ $cat }}</h2>
            <div @class(['grid gap-x-10', 'sm:grid-cols-2' => true])>
                @foreach ($items as $m)
                    <article @class(['flex gap-4 border-b border-line py-5', 'opacity-50' => ! $m->is_available])>
                        @if ($m->photo)<img src="{{ $m->photoUrl(220, 220) }}" alt="{{ $m->name }}" class="size-20 shrink-0 rounded-md object-cover" loading="lazy">@endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline gap-3">
                                <h3 class="font-display text-xl">{{ $m->name }}</h3>
                                <span class="mb-1 flex-1 border-b border-dotted border-muted/40"></span>
                                <span class="tabular-nums">{{ rupiah($m->price) }}</span>
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-muted">{{ $m->description }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                @foreach ($m->tagList() as $t)<span @class(['rounded px-1.5 py-0.5 text-[11px] font-medium', 'bg-brand/10 text-brand' => $t === 'pedas', 'bg-ok/10 text-ok' => $t === 'vegetarian', 'bg-mustard/20 text-warn' => $t === 'favorit'])>{{ \App\Models\MenuItem::TAGS[$t] }}</span>@endforeach
                                <span class="flex-1"></span>
                                @if (! $m->is_available)
                                    <span class="text-xs font-medium text-muted">Habis hari ini</span>
                                @elseif (auth()->user() && ! auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('cart.add', $m) }}">@csrf<button class="btn btn-ghost btn-sm">+ Tambah{{ isset($cart[$m->id]) ? ' ('.$cart[$m->id].')' : '' }}</button></form>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
    @guest<p class="mt-12 text-center text-sm text-muted"><a href="{{ route('login') }}" class="font-medium text-brand underline">Masuk</a> untuk memesan makanan atau reservasi meja.</p>@endguest
</main>
@if (array_sum($cart))
    <a href="{{ route('cart') }}" class="fixed bottom-6 left-1/2 z-30 flex -translate-x-1/2 items-center gap-3 rounded-full bg-ink px-6 py-3 text-sm font-medium text-paper shadow-2xl"><x-icon name="cart" /> {{ array_sum($cart) }} item · lihat keranjang</a>
@endif
</x-layouts.public>

<x-layouts.app title="Keranjang">
    <x-page-header eyebrow="Pesan makanan" title="Keranjang" subtitle="Harga diambil ulang dari menu saat checkout.">
        <x-slot:actions><a href="{{ route('menu') }}" class="btn btn-ghost">+ Tambah menu</a></x-slot:actions>
    </x-page-header>
    @if ($lines->isEmpty())
        <div class="panel"><x-empty title="Keranjang masih kosong" icon="cart"><a href="{{ route('menu') }}" class="text-brand underline">Buka menu</a> untuk mulai memesan.</x-empty></div>
    @else
    <form method="POST" action="{{ route('cart.checkout') }}" class="grid gap-6 lg:grid-cols-[1fr_360px]">@csrf
        <div class="panel divide-y divide-line">
            @foreach ($lines as $l)
                <div class="flex items-center gap-4 p-4">
                    @if ($l['item']->photo)<img src="{{ $l['item']->photoUrl(160, 160) }}" alt="" class="size-14 rounded-md object-cover">@else<span class="grid size-14 place-items-center rounded-md bg-paper font-display text-lg italic text-muted">{{ Str::substr($l['item']->name, 0, 1) }}</span>@endif
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ $l['item']->name }}</p>
                        <p class="text-sm text-muted">{{ rupiah($l['item']->price) }}@unless ($l['item']->is_available) · <span class="text-danger">habis, hapus dulu</span>@endunless</p>
                    </div>
                    <div class="flex items-center gap-1">
                        @foreach ([[$l['qty'] - 1, '−'], [$l['qty'] + 1, '+']] as [$q, $sym])
                            <button form="qty-{{ $l['item']->id }}-{{ $q }}" class="grid size-8 place-items-center rounded-md border border-line hover:border-ink/40" aria-label="{{ $sym === '+' ? 'Tambah' : 'Kurangi' }} {{ $l['item']->name }}">{{ $sym }}</button>
                            @if ($loop->first)<span class="w-8 text-center tabular-nums">{{ $l['qty'] }}</span>@endif
                        @endforeach
                    </div>
                    <p class="w-24 text-right tabular-nums">{{ rupiah($l['total']) }}</p>
                </div>
            @endforeach
        </div>
        <aside class="panel h-fit space-y-4 p-5">
            <div>
                <p class="label">Cara makan</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach (\App\Models\Order::TYPES as $k => $l)
                        <label class="cursor-pointer rounded-md border border-line px-3 py-2.5 text-center text-sm has-[:checked]:border-brand has-[:checked]:bg-brand/5 has-[:checked]:font-medium"><input type="radio" name="type" value="{{ $k }}" class="sr-only" @checked(old('type', 'pickup') === $k)> {{ $l }}</label>
                    @endforeach
                </div>
            </div>
            <x-field label="Jam ambil (untuk ambil sendiri)" name="pickup_time" type="select" :options="$slots->mapWithKeys(fn ($s) => [$s => $s])->prepend('Pilih jam', '')->all()" :value="old('pickup_time', $slots->first())" />
            <x-field label="Catatan untuk dapur" name="note" placeholder="mis. sambal dipisah" />
            <div>
                <p class="label">Pembayaran (simulasi)</p>
                <select name="payment_method" class="input">@foreach (\App\Models\Order::METHODS as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
            </div>
            <dl class="space-y-1.5 border-t border-line pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Subtotal</dt><dd class="tabular-nums">{{ rupiah($subtotal) }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Layanan 5%</dt><dd class="tabular-nums">{{ rupiah($service) }}</dd></div>
                <div class="flex justify-between pt-1 text-base font-semibold"><dt>Total</dt><dd class="tabular-nums">{{ rupiah($subtotal + $service) }}</dd></div>
            </dl>
            <button class="btn btn-primary w-full py-3">Bayar & kirim ke dapur</button>
        </aside>
    </form>
    @foreach ($lines as $l)
        @foreach ([$l['qty'] - 1, $l['qty'] + 1] as $q)
            <form id="qty-{{ $l['item']->id }}-{{ $q }}" method="POST" action="{{ route('cart.update', $l['item']) }}" hidden>@csrf @method('PATCH')<input type="hidden" name="qty" value="{{ max(0, min(20, $q)) }}"></form>
        @endforeach
    @endforeach
    @endif
</x-layouts.app>

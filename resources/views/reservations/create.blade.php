<x-layouts.app title="Reservasi meja">
    <x-page-header eyebrow="Reservasi" title="Pesan meja" subtitle="Pilih tanggal dan jumlah orang dulu; jam yang penuh tidak bisa dipilih." />
    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="panel p-6">
            <form method="GET" class="grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                <x-field label="Tanggal" name="date" type="date" :value="$date->toDateString()" :min="today()->toDateString()" :max="today()->addDays(30)->toDateString()" />
                <x-field label="Jumlah orang" name="party" type="select" :options="collect(range(1, 10))->mapWithKeys(fn ($n) => [$n => $n.' orang'])->all()" :value="$party" />
                <button class="btn btn-ghost">Cek jam</button>
            </form>
            <form method="POST" action="{{ route('reservations.store') }}" class="mt-8 border-t border-line pt-6">@csrf
                <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                <input type="hidden" name="party_size" value="{{ $party }}">
                <p class="label">Jam · {{ $date->translatedFormat('l, j F') }} · {{ $party }} orang</p>
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                    @foreach ($slots as $time => $free)
                        <label @class(['rounded-md border px-3 py-3 text-center text-sm', 'cursor-pointer border-line has-[:checked]:border-brand has-[:checked]:bg-brand has-[:checked]:text-white' => $free, 'cursor-not-allowed border-dashed border-line text-muted/60 line-through' => ! $free])>
                            <input type="radio" name="time" value="{{ $time }}" class="sr-only" @disabled(! $free) @checked(old('time') === $time)>{{ str_replace(':', '.', $time) }}
                        </label>
                    @endforeach
                </div>
                @error('time')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                @error('date')<p class="mt-2 text-sm text-danger">{{ $message }}</p>@enderror
                <x-field class="mt-5" label="Catatan" name="note" placeholder="mis. ulang tahun, kursi bayi" />
                <button class="btn btn-primary mt-5 px-6 py-3">Konfirmasi reservasi</button>
            </form>
        </div>
        <aside class="space-y-3 text-sm">
            <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=640&h=420&q=70" alt="" class="rounded-[10px]">
            <p class="text-muted">Meja ditahan 15 menit dari jam reservasi. Pembatalan paling lambat 2 jam sebelumnya.</p>
        </aside>
    </div>
</x-layouts.app>

<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Dapur Lada" title="Hari ini" :subtitle="now()->translatedFormat('l, j F Y')">
        <x-slot:actions><a href="{{ route('admin.kitchen') }}" class="btn btn-primary"><x-icon name="list" /> Buka layar dapur</a></x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-panel)] border border-line bg-line lg:grid-cols-4">
        <x-stat class="bg-surface p-5" label="Penjualan hari ini" :value="rupiah($stats['revenue'], true)" />
        <x-stat class="bg-surface p-5" label="Pesanan" :value="$stats['orders']" />
        <x-stat class="bg-surface p-5" label="Tamu reservasi" :value="$stats['covers']" :hint="'dari '.$seats.' kursi per slot'" />
        <x-stat class="bg-surface p-5" label="Antre di dapur" :value="$stats['kitchen']" />
    </div>
    <div class="grid gap-6 lg:grid-cols-[1.3fr_1fr]">
        <section class="panel p-6">
            <div class="flex items-baseline justify-between"><p class="font-semibold">Keterisian per jam</p><p class="text-xs text-muted">merah = di atas 60% kursi</p></div>
            <div class="mt-6 grid grid-cols-7 items-end gap-3" style="height: 220px" role="img" aria-label="Jumlah tamu reservasi per jam hari ini">
                @php $peak = max(1, $slots->max('guests')); @endphp
                @foreach ($slots as $s)
                    @php $pct = $seats ? round($s['guests'] / $seats * 100) : 0; $h = round($s['guests'] / $peak * 100); @endphp
                    <div class="flex h-full flex-col justify-end text-center">
                        <span class="mb-1 text-xs tabular-nums text-muted">{{ $s['guests'] }}</span>
                        <span @class(['rounded-t-md', 'bg-brand' => $pct >= 60, 'bg-mustard' => $pct < 60 && $pct > 0, 'bg-ink/10' => $pct === 0]) style="height: {{ max(3, $h) }}%"></span>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 grid grid-cols-7 gap-3 text-center text-[11px] text-muted">@foreach ($slots as $s)<span>{{ str_replace(':', '.', $s['time']) }}</span>@endforeach</div>
        </section>
        <section class="panel">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Tamu berikutnya</p><a href="{{ route('admin.reservations.index') }}" class="text-xs font-medium text-brand">Denah meja →</a></div>
            @forelse ($upcoming as $r)
                <div class="flex items-center gap-4 border-b border-line px-5 py-3 text-sm last:border-0">
                    <span class="w-12 font-display text-xl">{{ str_replace(':', '.', $r->time) }}</span>
                    <div class="min-w-0 flex-1"><p class="truncate font-medium">{{ $r->user->name }}</p><p class="truncate text-xs text-muted">{{ $r->party_size }} orang · {{ $r->table->name }}{{ $r->note ? ' · '.$r->note : '' }}</p></div>
                </div>
            @empty
                <x-empty title="Tidak ada reservasi tersisa hari ini" icon="calendar" />
            @endforelse
        </section>
    </div>
    <section class="panel mt-6 overflow-x-auto">
        <table class="table">
            <thead><tr><th>Terlaris 7 hari</th><th class="text-right">Porsi</th><th class="text-right">Penjualan</th></tr></thead>
            <tbody>@foreach ($best as $b)<tr><td class="font-medium">{{ $b->name }}</td><td class="text-right tabular-nums">{{ $b->qty }}</td><td class="text-right tabular-nums">{{ rupiah($b->revenue) }}</td></tr>@endforeach</tbody>
        </table>
    </section>
</x-layouts.app>

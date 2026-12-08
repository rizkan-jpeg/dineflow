<x-layouts.app title="Reservasi saya">
    <x-page-header eyebrow="Reservasi" title="Reservasi saya">
        <x-slot:actions><a href="{{ route('reservations.create') }}" class="btn btn-primary"><x-icon name="plus" /> Reservasi baru</a></x-slot:actions>
    </x-page-header>
    <div class="panel divide-y divide-line">
        @forelse ($reservations as $r)
            <div class="flex flex-wrap items-center gap-4 p-5">
                <div class="w-16 text-center leading-tight"><p class="text-[11px] uppercase text-muted">{{ $r->date->translatedFormat('D') }}</p><p class="font-display text-3xl">{{ $r->date->format('j') }}</p><p class="text-[11px] text-muted">{{ $r->date->translatedFormat('M') }}</p></div>
                <div class="min-w-0 flex-1">
                    <p class="font-medium">{{ str_replace(':', '.', $r->time) }} · {{ $r->party_size }} orang · {{ $r->table->name }}</p>
                    <p class="text-sm text-muted">{{ $r->code }} · {{ $r->table->area }}{{ $r->note ? ' · '.$r->note : '' }}</p>
                </div>
                <x-badge :tone="\App\Models\Reservation::TONES[$r->status]">{{ \App\Models\Reservation::STATUSES[$r->status] }}</x-badge>
                @if ($r->status === 'confirmed' && $r->startsAt()->gt(now()->addHours(2)))
                    <form method="POST" action="{{ route('reservations.cancel', $r) }}" data-confirm="Batalkan reservasi {{ $r->code }}?">@csrf<button class="btn btn-danger btn-sm">Batalkan</button></form>
                @endif
            </div>
        @empty
            <x-empty title="Belum ada reservasi" icon="calendar" />
        @endforelse
    </div>
</x-layouts.app>

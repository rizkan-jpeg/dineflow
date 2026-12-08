<x-layouts.app title="Reservasi">
    <x-page-header eyebrow="Reservasi" :title="$date->translatedFormat('l, j F Y')" :subtitle="$reservations->whereIn('status', ['confirmed', 'seated', 'completed'])->sum('party_size').' tamu · '.$reservations->count().' reservasi'">
        <x-slot:actions>
            <a href="{{ route('admin.reservations.index', ['date' => $date->copy()->subDay()->toDateString()]) }}" class="btn btn-ghost" aria-label="Hari sebelumnya">←</a>
            <form method="GET"><input type="date" name="date" value="{{ $date->toDateString() }}" class="input" data-autosubmit onchange="this.form.submit()" aria-label="Tanggal"></form>
            <a href="{{ route('admin.reservations.index', ['date' => $date->copy()->addDay()->toDateString()]) }}" class="btn btn-ghost" aria-label="Hari berikutnya">→</a>
        </x-slot:actions>
    </x-page-header>

    <div class="panel mb-6 overflow-x-auto p-4">
        <table class="w-full min-w-[760px] border-separate border-spacing-1 text-xs">
            <thead><tr><th class="w-32 text-left font-medium text-muted">Meja</th>@foreach (\App\Models\Reservation::SLOTS as $t)<th class="font-medium text-muted">{{ str_replace(':', '.', $t) }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach ($tables as $tb)
                <tr>
                    <td class="pr-2"><p class="font-medium">{{ $tb->name }}</p><p class="text-muted">{{ $tb->area }} · {{ $tb->capacity }} kursi</p></td>
                    @foreach (\App\Models\Reservation::SLOTS as $t)
                        @php $r = ($grid[$tb->id.'@'.$t] ?? collect())->first(); @endphp
                        <td @class(['h-11 rounded px-2', 'bg-paper' => ! $r, 'bg-brand text-white' => $r?->status === 'confirmed', 'bg-mustard text-ink' => $r?->status === 'seated', 'bg-ok/20' => $r?->status === 'completed', 'bg-danger/15' => $r?->status === 'no_show'])>
                            @if ($r)<p class="truncate font-medium">{{ Str::before($r->user->name, ' ') }}</p><p class="opacity-75">{{ $r->party_size }} org</p>@endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="mt-3 flex flex-wrap gap-4 text-xs text-muted">@foreach (['bg-brand' => 'Terkonfirmasi', 'bg-mustard' => 'Sudah duduk', 'bg-ok/20' => 'Selesai', 'bg-danger/15' => 'Tidak datang'] as $c => $l)<span class="inline-flex items-center gap-1.5"><span class="size-3 rounded {{ $c }}"></span>{{ $l }}</span>@endforeach</p>
    </div>

    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Jam</th><th>Tamu</th><th>Meja</th><th>Catatan</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($reservations as $r)
                <tr>
                    <td class="font-display text-lg">{{ str_replace(':', '.', $r->time) }}</td>
                    <td><p class="font-medium">{{ $r->user->name }}</p><p class="text-xs text-muted">{{ $r->code }} · {{ $r->party_size }} orang</p></td>
                    <td class="text-sm">{{ $r->table->name }}</td>
                    <td class="text-sm text-muted">{{ $r->note ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.reservations.update', $r) }}">@csrf @method('PATCH')
                            <select name="status" class="input py-1.5 text-xs" data-autosubmit aria-label="Status {{ $r->code }}">@foreach (\App\Models\Reservation::STATUSES as $k => $l)<option value="{{ $k }}" @selected($r->status === $k)>{{ $l }}</option>@endforeach</select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><x-empty title="Tidak ada reservasi di tanggal ini" icon="calendar" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>

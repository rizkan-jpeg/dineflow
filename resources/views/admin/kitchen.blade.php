<x-layouts.app title="Dapur">
    <x-page-header eyebrow="Layar dapur" title="Antrean pesanan" :subtitle="$done.' pesanan selesai hari ini · terlama di atas'" />
    <div class="grid gap-4 lg:grid-cols-3">
        @foreach (['received' => 'Mulai masak', 'cooking' => 'Tandai siap', 'ready' => 'Sudah diambil'] as $status => $action)
            @php $list = $orders[$status] ?? collect(); @endphp
            <section class="rounded-[var(--radius-panel)] bg-ink/[.05] p-3">
                <header class="flex items-center justify-between px-1 pb-3"><p class="font-semibold">{{ \App\Models\Order::STATUSES[$status] }}</p><span class="rounded bg-surface px-2 text-xs tabular-nums">{{ $list->count() }}</span></header>
                <div class="space-y-3">
                    @forelse ($list as $o)
                        @php $mins = (int) $o->created_at->diffInMinutes(now()); @endphp
                        <article class="rounded-md border border-line bg-surface p-4">
                            <div class="flex items-baseline justify-between">
                                <p class="font-mono font-semibold">{{ $o->code }}</p>
                                <span @class(['text-xs tabular-nums', 'font-semibold text-danger' => $mins >= 25 && $status !== 'ready', 'text-muted' => $mins < 25 || $status === 'ready'])>{{ $mins }} mnt</span>
                            </div>
                            <p class="text-xs text-muted">{{ $o->user->name }} · {{ \App\Models\Order::TYPES[$o->type] }}{{ $o->pickup_time ? ' '.str_replace(':', '.', $o->pickup_time) : '' }}</p>
                            <ul class="mt-3 space-y-1 text-sm">@foreach ($o->items as $i)<li><span class="font-semibold tabular-nums">{{ $i->qty }}×</span> {{ $i->name }}</li>@endforeach</ul>
                            @if ($o->note)<p class="mt-2 rounded bg-mustard/20 px-2 py-1 text-xs">{{ $o->note }}</p>@endif
                            <form method="POST" action="{{ route('admin.kitchen.advance', $o) }}" class="mt-3">@csrf @method('PATCH')<button @class(['btn btn-sm w-full', 'btn-primary' => $status !== 'ready', 'btn-ghost' => $status === 'ready'])>{{ $action }}</button></form>
                        </article>
                    @empty
                        <p class="py-8 text-center text-sm text-muted">Kosong</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-layouts.app>

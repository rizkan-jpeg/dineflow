@props(['order'])
@php $steps = ['received', 'cooking', 'ready', 'completed']; $cur = array_search($order->status, $steps); @endphp
@if ($order->status === 'cancelled')
    <p class="text-sm text-muted">Pesanan dibatalkan.</p>
@else
<ol {{ $attributes->class(['grid grid-cols-4 gap-2']) }}>
    @foreach ($steps as $i => $s)
        <li>
            <span @class(['block h-1 rounded-full', 'bg-brand' => $i <= $cur, 'bg-ink/10' => $i > $cur])></span>
            <span @class(['mt-1.5 block text-[11px]', 'font-semibold text-ink' => $i === $cur, 'text-muted' => $i !== $cur])>{{ \App\Models\Order::STATUSES[$s] }}</span>
        </li>
    @endforeach
</ol>
@endif

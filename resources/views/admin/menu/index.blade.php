<x-layouts.app title="Menu">
    <x-page-header eyebrow="Dapur Lada" title="Menu" subtitle="Tandai “habis” agar menu tidak bisa dipesan tanpa menghapusnya.">
        <x-slot:actions><a href="{{ route('admin.menu.create') }}" class="btn btn-primary"><x-icon name="plus" /> Menu baru</a></x-slot:actions>
    </x-page-header>
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.menu.index') }}" @class(['rounded-md px-3 py-1.5', 'bg-ink text-paper' => ! $category, 'border border-line bg-surface' => $category])>Semua</a>
        @foreach (\App\Models\MenuItem::CATEGORIES as $c)<a href="{{ route('admin.menu.index', ['category' => $c]) }}" @class(['rounded-md px-3 py-1.5', 'bg-ink text-paper' => $category === $c, 'border border-line bg-surface' => $category !== $c])>{{ $c }}</a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Menu</th><th>Kategori</th><th class="text-right">Harga</th><th class="text-right">Terjual</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($items as $m)
                <tr>
                    <td><div class="flex items-center gap-3">@if ($m->photo)<img src="{{ $m->photoUrl(96, 96) }}" alt="" class="size-10 rounded object-cover">@else<span class="size-10 rounded bg-paper"></span>@endif<div><p class="font-medium">{{ $m->name }}@if ($m->is_signature) <span class="text-mustard" title="Signature">★</span>@endif</p><p class="max-w-xs truncate text-xs text-muted">{{ $m->description }}</p></div></div></td>
                    <td class="text-sm">{{ $m->category }}</td>
                    <td class="text-right tabular-nums">{{ rupiah($m->price) }}</td>
                    <td class="text-right tabular-nums">{{ $m->sold ?? 0 }}</td>
                    <td><form method="POST" action="{{ route('admin.menu.toggle', $m) }}">@csrf @method('PATCH')<button class="cursor-pointer" title="Ubah ketersediaan"><x-badge :tone="$m->is_available ? 'ok' : 'neutral'">{{ $m->is_available ? 'Tersedia' : 'Habis' }}</x-badge></button></form></td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.menu.edit', $m) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" class="inline" data-confirm="Hapus {{ $m->name }} dari menu?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>

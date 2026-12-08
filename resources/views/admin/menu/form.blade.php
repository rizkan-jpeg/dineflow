<x-layouts.app :title="$item->exists ? 'Edit menu' : 'Menu baru'">
    <x-page-header eyebrow="Menu" :title="$item->exists ? $item->name : 'Menu baru'" />
    <form method="POST" action="{{ $item->exists ? route('admin.menu.update', $item) : route('admin.menu.store') }}" class="panel grid max-w-3xl gap-5 p-6 sm:grid-cols-2">@csrf
        @if ($item->exists) @method('PUT') @endif
        <x-field label="Nama" name="name" :value="$item->name" required />
        <x-field label="Kategori" name="category" type="select" :options="array_combine(\App\Models\MenuItem::CATEGORIES, \App\Models\MenuItem::CATEGORIES)" :value="$item->category" />
        <x-field class="sm:col-span-2" label="Deskripsi" name="description" type="textarea" rows="3" :value="$item->description" required />
        <x-field label="Harga (Rp)" name="price" type="number" step="500" :value="$item->price" required />
        <x-field label="Foto (ID Unsplash)" name="photo" :value="$item->photo" placeholder="1584455486010-760bd0b28fc2" hint="Opsional. Minuman boleh tanpa foto." />
        <fieldset class="sm:col-span-2">
            <legend class="label">Label</legend>
            <div class="flex flex-wrap gap-4 text-sm">
                @foreach (\App\Models\MenuItem::TAGS as $k => $l)<label class="flex items-center gap-2"><input type="checkbox" name="tags[]" value="{{ $k }}" class="accent-brand" @checked(in_array($k, old('tags', $item->tagList())))> {{ $l }}</label>@endforeach
                <span class="mx-2 w-px bg-line"></span>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_signature" value="1" class="accent-brand" @checked(old('is_signature', $item->is_signature))> Signature (tampil di beranda)</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_available" value="1" class="accent-brand" @checked(old('is_available', $item->is_available))> Tersedia</label>
            </div>
        </fieldset>
        <div class="flex gap-2 sm:col-span-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.menu.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>

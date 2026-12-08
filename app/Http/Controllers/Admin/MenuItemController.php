<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $category = in_array($request->query('category'), MenuItem::CATEGORIES, true) ? $request->query('category') : null;
        $items = MenuItem::withSum('orderItems as sold', 'qty')->when($category, fn ($q) => $q->where('category', $category))
            ->orderByRaw('case category '.collect(MenuItem::CATEGORIES)->map(fn ($c, $i) => "when '$c' then $i")->join(' ').' end')->orderBy('name')->get();

        return view('admin.menu.index', compact('items', 'category'));
    }

    public function create()
    {
        return view('admin.menu.form', ['item' => new MenuItem(['category' => MenuItem::CATEGORIES[0], 'is_available' => true])]);
    }

    public function store(Request $request)
    {
        MenuItem::create($this->validated($request));

        return redirect()->route('admin.menu.index')->with('ok', 'Menu ditambahkan.');
    }

    public function edit(MenuItem $item)
    {
        return view('admin.menu.form', compact('item'));
    }

    public function update(Request $request, MenuItem $item)
    {
        $item->update($this->validated($request));

        return redirect()->route('admin.menu.index')->with('ok', 'Menu diperbarui.');
    }

    public function toggle(MenuItem $item)
    {
        $item->update(['is_available' => ! $item->is_available]);

        return back()->with('ok', $item->name.($item->is_available ? ' tersedia lagi.' : ' ditandai habis.'));
    }

    public function destroy(MenuItem $item)
    {
        $item->delete();

        return redirect()->route('admin.menu.index')->with('ok', 'Menu dihapus. Riwayat pesanan tetap menyimpan namanya.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', Rule::in(MenuItem::CATEGORIES)],
            'description' => ['required', 'string', 'max:300'],
            'price' => ['required', 'integer', 'min:1000', 'max:2000000'],
            'photo' => ['nullable', 'string', 'regex:/^[0-9]{10,13}-[0-9a-f]{12}$/'],
            'tags' => ['nullable', 'array'],
            'tags.*' => [Rule::in(array_keys(MenuItem::TAGS))],
        ], ['photo.regex' => 'Gunakan ID foto Unsplash, mis. 1584455486010-760bd0b28fc2.']);

        return ['tags' => implode(',', $data['tags'] ?? []), 'is_available' => $request->boolean('is_available'), 'is_signature' => $request->boolean('is_signature')] + $data;
    }
}

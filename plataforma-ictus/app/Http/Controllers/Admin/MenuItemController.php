<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuItemController extends Controller
{
    public function index()
    {
        $items = MenuItem::query()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->get();

        return view('admin.menu-items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.menu-items.form', [
            'item' => new MenuItem(['is_visible' => true, 'location' => 'main']),
            'parents' => MenuItem::query()->whereNull('parent_id')->orderBy('label')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['url']) && ! empty($data['label'])) {
            $data['url'] = Str::slug($data['label']).'.php';
        }
        MenuItem::create($data);

        return redirect()->route('admin.inicio.menu')->with('status', 'Pestaña creada.');
    }

    public function edit(MenuItem $menuItem)
    {
        return view('admin.menu-items.form', [
            'item' => $menuItem,
            'parents' => MenuItem::query()->whereNull('parent_id')->where('id', '!=', $menuItem->id)->orderBy('label')->get(),
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $menuItem->update($this->validated($request));

        return redirect()->route('admin.inicio.menu')->with('status', 'Pestaña actualizada.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->is_system) {
            return back()->with('error', 'No se puede eliminar una pestaña del sistema.');
        }
        $menuItem->delete();

        return redirect()->route('admin.inicio.menu')->with('status', 'Pestaña eliminada.');
    }

    public function toggleVisibility(Request $request, MenuItem $menuItem)
    {
        $visible = $request->has('is_visible')
            ? $request->boolean('is_visible')
            : ! $menuItem->is_visible;

        $menuItem->update(['is_visible' => $visible]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'is_visible' => (bool) $menuItem->is_visible,
                'message' => $menuItem->is_visible ? 'Pestaña visible en el sitio.' : 'Pestaña oculta en el sitio.',
            ]);
        }

        return back()->with('status', $menuItem->is_visible ? 'Pestaña activada.' : 'Pestaña desactivada.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:menu_items,id',
            'items.*.sort_order' => 'required|integer|min:0|max:999',
        ]);

        foreach ($data['items'] as $row) {
            MenuItem::query()->whereKey($row['id'])->update(['sort_order' => $row['sort_order']]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => 'Orden del menú actualizado.']);
        }

        return back()->with('status', 'Orden del menú actualizado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'parent_id' => 'nullable|exists:menu_items,id',
            'label' => 'required|string|max:120',
            'url' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:80',
            'location' => 'required|in:main,sub,specialty',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_visible' => 'sometimes|boolean',
            'opens_new_tab' => 'sometimes|boolean',
        ]) + [
            'parent_id' => $request->input('parent_id') ?: null,
            'is_visible' => $request->boolean('is_visible'),
            'opens_new_tab' => $request->boolean('opens_new_tab'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

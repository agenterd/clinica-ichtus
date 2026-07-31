<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialtyArea;
use Illuminate\Http\Request;

class SpecialtyAreaController extends Controller
{
    public function index()
    {
        $areas = SpecialtyArea::query()->withCount('topics')->orderBy('sort_order')->get();

        return view('admin.specialties.index', compact('areas'));
    }

    public function edit(SpecialtyArea $especialidade)
    {
        $area = $especialidade;
        $area->load(['topics' => fn ($q) => $q->orderBy('sort_order')]);

        return view('admin.specialties.edit', compact('area'));
    }

    public function update(Request $request, SpecialtyArea $especialidade)
    {
        $data = $request->validate([
            'title' => 'required|string|max:120',
            'hub_summary' => 'nullable|string|max:2000',
            'lead' => 'nullable|string|max:2000',
            'isotipo_path' => 'nullable|string|max:255',
            'page_url' => 'nullable|string|max:120',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]);

        $especialidade->update($data + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($data['sort_order'] ?? $especialidade->sort_order),
        ]);

        return redirect()->route('admin.especialidades.edit', $especialidade)->with('status', 'Área actualizada.');
    }
}

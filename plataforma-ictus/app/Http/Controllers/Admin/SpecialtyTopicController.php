<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialtyArea;
use App\Models\SpecialtyTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SpecialtyTopicController extends Controller
{
    public function create(SpecialtyArea $especialidade)
    {
        return view('admin.specialty-topics.form', [
            'area' => $especialidade,
            'topic' => new SpecialtyTopic(['is_active' => true]),
        ]);
    }

    public function store(Request $request, SpecialtyArea $especialidade)
    {
        $data = $this->validated($request);
        if ($data['anchor_id'] === '') {
            $data['anchor_id'] = 'esp-'.Str::slug($data['title']);
        }
        $especialidade->topics()->create($data);

        return redirect()->route('admin.especialidades.edit', $especialidade)->with('status', 'Especialidad agregada.');
    }

    public function edit(SpecialtyTopic $tema)
    {
        $tema->load('area');

        return view('admin.specialty-topics.form', [
            'area' => $tema->area,
            'topic' => $tema,
        ]);
    }

    public function update(Request $request, SpecialtyTopic $tema)
    {
        $data = $this->validated($request);
        if ($data['anchor_id'] === '') {
            $data['anchor_id'] = 'esp-'.Str::slug($data['title']);
        }
        $tema->update($data);

        return redirect()->route('admin.especialidades.edit', $tema->area)->with('status', 'Especialidad actualizada.');
    }

    public function destroy(SpecialtyTopic $tema)
    {
        $area = $tema->area;
        $tema->delete();

        return redirect()->route('admin.especialidades.edit', $area)->with('status', 'Especialidad eliminada.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:180',
            'anchor_id' => 'nullable|string|max:80',
            'excerpt' => 'nullable|string|max:1000',
            'body_html' => 'nullable|string|max:50000',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'anchor_id' => $request->input('anchor_id', ''),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

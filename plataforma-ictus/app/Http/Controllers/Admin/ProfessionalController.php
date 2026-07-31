<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professional;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfessionalController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $professionals = Professional::query()->orderBy('area')->orderBy('sort_order')->get();

        return view('admin.professionals.index', compact('professionals'));
    }

    public function create()
    {
        return view('admin.professionals.form', ['professional' => new Professional(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $data['photo_path'] = $this->storeSiteImage($request->file('photo'), 'profesionales') ?? $data['photo_path'] ?? null;
        Professional::create($data);

        return redirect()->route('admin.profesionales.index')->with('status', 'Profesional agregado.');
    }

    public function edit(Professional $professional)
    {
        return view('admin.professionals.form', compact('professional'));
    }

    public function update(Request $request, Professional $professional)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('photo'), 'profesionales')) {
            $data['photo_path'] = $path;
        }
        $professional->update($data);

        return redirect()->route('admin.profesionales.index')->with('status', 'Profesional actualizado.');
    }

    public function destroy(Professional $professional)
    {
        $professional->delete();

        return redirect()->route('admin.profesionales.index')->with('status', 'Profesional eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'area' => 'required|string|max:120',
            'name' => 'required|string|max:180',
            'role' => 'nullable|string|max:180',
            'specialty' => 'nullable|string|max:180',
            'rut' => 'nullable|string|max:20',
            'slug' => 'nullable|string|max:180',
            'photo_path' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'show_on_home' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'show_on_home' => $request->boolean('show_on_home'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

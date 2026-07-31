<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Convenio;
use Illuminate\Http\Request;

class ConvenioController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $convenios = Convenio::query()->orderBy('sort_order')->get();

        return view('admin.convenios.index', compact('convenios'));
    }

    public function create()
    {
        return view('admin.convenios.form', ['convenio' => new Convenio(['is_active' => true, 'show_in_carousel' => true, 'show_in_grid' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['logo_path'] = $this->storeSiteImage($request->file('logo'), 'convenios/logos') ?? $data['logo_path'] ?? '';
        Convenio::create($data);

        return redirect()->route('admin.convenios.index')->with('status', 'Convenio agregado.');
    }

    public function edit(Convenio $convenio)
    {
        return view('admin.convenios.form', compact('convenio'));
    }

    public function update(Request $request, Convenio $convenio)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('logo'), 'convenios/logos')) {
            $data['logo_path'] = $path;
        }
        $convenio->update($data);

        return redirect()->route('admin.convenios.index')->with('status', 'Convenio actualizado.');
    }

    public function destroy(Convenio $convenio)
    {
        $convenio->delete();

        return redirect()->route('admin.convenios.index')->with('status', 'Convenio eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:180',
            'logo_path' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'show_in_carousel' => 'sometimes|boolean',
            'show_in_grid' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'show_in_carousel' => $request->boolean('show_in_carousel'),
            'show_in_grid' => $request->boolean('show_in_grid'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

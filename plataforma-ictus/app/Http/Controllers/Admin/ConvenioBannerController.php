<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConvenioBanner;
use Illuminate\Http\Request;

class ConvenioBannerController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $banners = ConvenioBanner::query()->orderBy('sort_order')->get();

        return view('admin.convenio-banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.convenio-banners.form', ['banner' => new ConvenioBanner(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeSiteImage($request->file('image'), 'convenios/banners') ?? $data['image_path'] ?? '';
        if ($request->file('image_2x')) {
            $data['image_path_2x'] = $this->storeSiteImage($request->file('image_2x'), 'convenios/banners');
        }
        ConvenioBanner::create($data);

        return redirect()->route('admin.banners-convenios.index')->with('status', 'Banner agregado.');
    }

    public function edit(ConvenioBanner $convenioBanner)
    {
        return view('admin.convenio-banners.form', ['banner' => $convenioBanner]);
    }

    public function update(Request $request, ConvenioBanner $convenioBanner)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('image'), 'convenios/banners')) {
            $data['image_path'] = $path;
        }
        if ($path2x = $this->storeSiteImage($request->file('image_2x'), 'convenios/banners')) {
            $data['image_path_2x'] = $path2x;
        }
        $convenioBanner->update($data);

        return redirect()->route('admin.banners-convenios.index')->with('status', 'Banner actualizado.');
    }

    public function destroy(ConvenioBanner $convenioBanner)
    {
        $convenioBanner->delete();

        return redirect()->route('admin.banners-convenios.index')->with('status', 'Banner eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'nullable|string|max:180',
            'image_path' => 'nullable|string|max:255',
            'image_path_2x' => 'nullable|string|max:255',
            'alt' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

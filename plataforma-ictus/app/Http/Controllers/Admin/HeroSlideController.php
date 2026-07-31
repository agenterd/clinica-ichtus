<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;

class HeroSlideController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $slides = HeroSlide::query()->orderBy('sort_order')->get();

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.hero-slides.form', ['slide' => new HeroSlide(['is_active' => true, 'page_slug' => 'index'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeSiteImage($request->file('image'), 'banners') ?? $data['image_path'] ?? '';
        if ($data['image_path'] === '') {
            return back()->withInput()->withErrors(['image' => 'Sube una imagen o indica la ruta manual.']);
        }
        HeroSlide::create($data);

        return redirect()->route('admin.inicio.portada')->with('status', 'Banner agregado.');
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('image'), 'banners')) {
            $data['image_path'] = $path;
        }
        $heroSlide->update($data);

        return redirect()->route('admin.inicio.portada')->with('status', 'Banner actualizado.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        $heroSlide->delete();

        return redirect()->route('admin.inicio.portada')->with('status', 'Banner eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'page_slug' => 'required|string|max:50',
            'image_path' => 'nullable|string|max:255',
            'alt' => 'nullable|string|max:255',
            'link_url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        $testimonials = Testimonial::query()->orderBy('sort_order')->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_active' => true, 'stars' => 5])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['author']);
        $data['photo_path'] = $this->storeSiteImage($request->file('photo'), 'testimonios')
            ?? ('assets/img/testimonial-'.$data['slug'].'.webp');
        Testimonial::query()->updateOrCreate(['slug' => $data['slug']], $data);

        return redirect()->route('admin.testimonios.index')->with('status', 'Testimonio agregado.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $this->validated($request);
        if ($path = $this->storeSiteImage($request->file('photo'), 'testimonios')) {
            $data['photo_path'] = $path;
        }
        $testimonial->update($data);

        return redirect()->route('admin.testimonios.index')->with('status', 'Testimonio actualizado.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonios.index')->with('status', 'Testimonio eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'author' => 'required|string|max:120',
            'role' => 'nullable|string|max:120',
            'quote' => 'required|string|max:2000',
            'stars' => 'nullable|integer|min:1|max:5',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_featured' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'stars' => (int) ($request->input('stars') ?? 5),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()->orderBy('sort_order')->orderBy('title')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => true, 'template' => 'default'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        $page = Page::create($data);
        $this->syncSections($request, $page);

        return redirect()->route('admin.paginas.edit', $page)->with('status', 'Página creada.');
    }

    public function edit(Page $page)
    {
        $page->load('sections');

        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $page->update($this->validated($request));
        $this->syncSections($request, $page);

        return redirect()->route('admin.paginas.edit', $page)->with('status', 'Página actualizada.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.paginas.index')->with('status', 'Página eliminada.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'slug' => 'nullable|string|max:120',
            'title' => 'required|string|max:180',
            'meta_title' => 'nullable|string|max:180',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'template' => 'required|string|max:50',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_published' => 'sometimes|boolean',
        ]) + [
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($request->input('sort_order') ?? 0),
        ];
    }

    private function syncSections(Request $request, Page $page): void
    {
        $sections = $request->input('sections', []);
        foreach ($sections as $index => $section) {
            if (empty($section['section_key']) || empty($section['section_type'])) {
                continue;
            }
            PageSection::updateOrCreate(
                ['page_id' => $page->id, 'section_key' => $section['section_key']],
                [
                    'section_type' => $section['section_type'],
                    'title' => $section['title'] ?? null,
                    'content' => [
                        'body' => $section['body'] ?? '',
                        'subtitle' => $section['subtitle'] ?? '',
                        'image' => $section['image'] ?? '',
                        'cta_label' => $section['cta_label'] ?? '',
                        'cta_url' => $section['cta_url'] ?? '',
                    ],
                    'sort_order' => (int) ($section['sort_order'] ?? $index),
                    'is_active' => ! empty($section['is_active']),
                ]
            );
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class HomeAboutController extends Controller
{
    public function edit()
    {
        $page = Page::query()->where('slug', 'index')->firstOrFail();
        $section = PageSection::query()->firstOrCreate(
            ['page_id' => $page->id, 'section_key' => 'about'],
            [
                'section_type' => 'contenido',
                'title' => 'Quiénes Somos',
                'content' => ['body' => '', 'subtitle' => 'Sentirse Bien'],
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        return view('admin.inicio.nosotros', compact('page', 'section'));
    }

    public function update(Request $request)
    {
        $page = Page::query()->where('slug', 'index')->firstOrFail();
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'subtitle' => 'nullable|string|max:255',
            'body' => 'required|string|max:5000',
            'mission' => 'nullable|string|max:2000',
            'vision' => 'nullable|string|max:2000',
            'is_active' => 'sometimes|boolean',
        ]);

        PageSection::query()->updateOrCreate(
            ['page_id' => $page->id, 'section_key' => 'about'],
            [
                'section_type' => 'contenido',
                'title' => $data['title'],
                'content' => [
                    'subtitle' => $data['subtitle'] ?? '',
                    'body' => $data['body'],
                    'mission' => $data['mission'] ?? '',
                    'vision' => $data['vision'] ?? '',
                ],
                'is_active' => $request->boolean('is_active'),
            ]
        );

        return redirect()->route('admin.inicio.nosotros.edit')->with('status', 'Sección Nosotros guardada.');
    }
}

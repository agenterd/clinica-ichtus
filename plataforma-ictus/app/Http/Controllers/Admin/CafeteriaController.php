<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeteriaGalleryItem;
use App\Models\CafeteriaSetting;
use Illuminate\Http\Request;

class CafeteriaController extends Controller
{
    use HandlesUploads;

    public function edit()
    {
        $settings = CafeteriaSetting::singleton();
        $gallery = CafeteriaGalleryItem::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.cafeteria.edit', compact('settings', 'gallery'));
    }

    public function update(Request $request)
    {
        $settings = CafeteriaSetting::singleton();
        $data = $request->validate([
            'title' => 'required|string|max:180',
            'intro' => 'nullable|string|max:5000',
            'top_bar_kicker' => 'nullable|string|max:120',
            'location_note' => 'nullable|string|max:255',
            'logo_path' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'featured_instagram_url' => 'nullable|url|max:255',
            'instagram_feed_embed_html' => 'nullable|string|max:65000',
            'cta_label' => 'nullable|string|max:120',
            'cta_url' => 'nullable|url|max:255',
            'footer_banner_title' => 'nullable|string|max:180',
            'footer_banner_text' => 'nullable|string|max:2000',
            'footer_banner_button_label' => 'nullable|string|max:120',
            'footer_banner_button_url' => 'nullable|string|max:255',
            'footer_banner_enabled' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($path = $this->storeSiteImage($request->file('logo'), 'cafeteria')) {
            $data['logo_path'] = $path;
        } elseif ($request->filled('logo_path')) {
            $data['logo_path'] = $request->input('logo_path');
        } else {
            unset($data['logo_path']);
        }

        $data['footer_banner_enabled'] = $request->boolean('footer_banner_enabled');
        $data['is_active'] = $request->boolean('is_active');

        $settings->update($data);

        return redirect()->route('admin.cafeteria.edit')->with('status', 'Cafetería actualizada.');
    }

    public function storeGallery(Request $request)
    {
        $data = $request->validate([
            'caption' => 'nullable|string|max:255',
            'link_url' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'sometimes|boolean',
            'is_reel' => 'sometimes|boolean',
            'image' => 'required|image|max:5120',
        ]);

        $path = $this->storeSiteImage($request->file('image'), 'cafeteria');
        if (! $path) {
            return back()->withErrors(['image' => 'No se pudo subir la imagen.']);
        }

        CafeteriaGalleryItem::create([
            'image_path' => $path,
            'caption' => $data['caption'] ?? '',
            'link_url' => $data['link_url'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_reel' => $request->boolean('is_reel'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.cafeteria.edit')->with('status', 'Imagen agregada a la galería.');
    }

    public function destroyGallery(CafeteriaGalleryItem $galleryItem)
    {
        $galleryItem->delete();

        return redirect()->route('admin.cafeteria.edit')->with('status', 'Imagen eliminada.');
    }
}

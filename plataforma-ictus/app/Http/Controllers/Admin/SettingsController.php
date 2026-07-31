<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::getValue('global', $this->defaults()),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:120',
            'site_url' => 'required|url|max:255',
            'email' => 'required|email|max:120',
            'booking_url' => 'nullable|url|max:255',
            'hours' => 'nullable|string|max:255',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'whatsapp_float' => 'nullable|string|max:20',
            'phone_casa_matriz' => 'nullable|string|max:30',
            'phone_aconcagua' => 'nullable|string|max:30',
            'address_casa_matriz' => 'nullable|string|max:255',
            'address_aconcagua' => 'nullable|string|max:255',
            'map_embed_casa_matriz' => 'nullable|string',
            'map_embed_aconcagua' => 'nullable|string',
        ]);

        SiteSetting::setValue('global', $data);

        return redirect()->route('admin.settings.edit')->with('status', 'Configuración guardada correctamente.');
    }

    private function defaults(): array
    {
        return [
            'site_name' => 'Clínica Ichtus',
            'site_url' => 'https://www.clinicaichtus.cl',
            'email' => 'contacto@clinicaichtus.cl',
            'booking_url' => 'https://ff.healthatom.io/gHGMm0',
            'hours' => 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00',
            'facebook' => 'https://www.facebook.com/clinica.ichtus/',
            'instagram' => 'https://www.instagram.com/clinica_ichtus/',
            'youtube' => 'https://www.youtube.com/@clinicaichtus',
            'whatsapp_float' => '56983749487',
            'phone_casa_matriz' => '+56 9 8374 9487',
            'phone_aconcagua' => '+56 9 3400 5411',
            'address_casa_matriz' => 'Pasaje Doce 902, Ignacio Carrera Pinto, Colina, Región Metropolitana',
            'address_aconcagua' => 'Av. Aconcagua 291, 2° Piso, Local 6, Colina',
            'map_embed_casa_matriz' => 'https://maps.google.com/maps?q=Pasaje+Doce+902+Ignacio+Carrera+Pinto+Colina+Chile&hl=es&z=18&output=embed',
            'map_embed_aconcagua' => 'https://maps.google.com/maps?q=Avenida+Aconcagua+291+Local+6+Colina+Chile&hl=es&z=18&output=embed',
        ];
    }
}

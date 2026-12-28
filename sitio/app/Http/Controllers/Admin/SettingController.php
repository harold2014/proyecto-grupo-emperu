<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'empresa' => ['required', 'string', 'max:80'],
            'correo' => ['required', 'email'],
            'direccion' => ['required', 'string', 'max:160'],
            'horario_semana' => ['required', 'string', 'max:80'],
            'horario_sabado' => ['required', 'string', 'max:80'],
            'pie' => ['nullable', 'string', 'max:180'],
            'hero_linea_1' => ['required', 'string', 'max:40'],
            'hero_linea_2' => ['required', 'string', 'max:40'],
            'hero_linea_3' => ['required', 'string', 'max:40'],
            'hero_texto' => ['required', 'string'],
            'nosotros_titulo' => ['required', 'string', 'max:120'],
            'nosotros_bajada' => ['required', 'string'],
            'nosotros_lead' => ['required', 'string'],
            'nosotros_texto' => ['required', 'string'],
            'nosotros_nota' => ['nullable', 'string'],
            'hero_imagen' => ['nullable', 'image', 'max:8192'],
        ]);

        foreach ($data as $key => $value) {
            if ($key === 'hero_imagen') {
                continue;
            }
            Setting::putValue($key, $value);
        }

        Setting::putValue('hero_mostrar_titulo', $request->boolean('hero_mostrar_titulo'));
        Setting::putValue('hero_mostrar_texto', $request->boolean('hero_mostrar_texto'));
        Setting::putValue('hero_mostrar_botones', $request->boolean('hero_mostrar_botones'));

        if ($request->hasFile('hero_imagen')) {
            $dir = public_path('uploads');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('hero_imagen');
            $name = 'hero-'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $name);
            Setting::putValue('hero_imagen', 'uploads/'.$name);
        }

        return back()->with('ok', 'Datos del sitio actualizados.');
    }
}

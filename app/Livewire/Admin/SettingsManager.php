<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use App\Models\ActivityLog;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;

class SettingsManager extends Component
{
    public $settings = [];

    protected $rules = [
        'settings.*.key' => 'required|string',
        'settings.*.value' => 'nullable|string',
    ];

    public function mount()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $defaultSettings = [
            'site_name' => 'Zonacompras',
            'site_description' => 'Tu marketplace local en Encarnación',
            'contact_whatsapp' => '+595 981 762444',
            'maintenance_mode' => 'off',
            'site_email' => 'soporte@zonacompras.com.py',
            'footer_text' => 'Directorio comercial y comparador de precios líder en Encarnación y la región.',
            'facebook_url' => 'https://facebook.com/zonacompras',
            'instagram_url' => 'https://instagram.com/zonacompras',
            'tiktok_url' => 'https://tiktok.com/@zonacompras',
            'top_message_text' => 'LLEVANDO EL COMERCIO Y TURISMO DE ENCARNACIÓN AL MUNDO DIGITAL. UNITE YA, ES GRATIS!',
            'top_message_active' => 'on',
            'hero_kicker' => 'Encarnación · Itapúa · Paraguay',
            'hero_title' => 'Compara precios reales en Guaraníes al instante',
            'hero_subtitle' => 'Encuentra productos en comercios verificados y consulta disponibilidad directo por WhatsApp.',
        ];

        foreach ($defaultSettings as $key => $defaultValue) {
            Setting::firstOrCreate(['key' => $key], ['value' => $defaultValue]);
        }

        // Asegurar que la caché se limpie al entrar si hubo cambios externos
        Cache::forget('global_settings');

        $this->settings = Setting::orderBy('id')->get()->toArray();
    }

    public function save()
    {
        $this->validate();

        foreach ($this->settings as $settingData) {
            Setting::updateOrCreate(
                ['key' => $settingData['key']],
                ['value' => $settingData['value']]
            );
        }

        // Limpiar y repoblar caché inmediatamente
        Cache::forget('global_settings');
        $newSettings = Setting::pluck('value', 'key')->toArray();
        Cache::put('global_settings', $newSettings, now()->addDay());

        // Compartir con la vista actual para reflejo inmediato
        view()->share('globalSettings', $newSettings);

        ActivityLog::log("Actualizó la configuración global del sitio", 'info');

        session()->flash('message', 'Configuración guardada correctamente y caché actualizada.');
    }

    public function clearCache()
    {
        Cache::forget('global_settings');
        Cache::forget('global_menus');
        
        session()->flash('message', 'Caché del sistema limpiada correctamente.');
        
        return redirect()->route('admin.settings');
    }

    public function render()
    {
        return view('livewire.admin.settings-manager')->layout('layouts.app');
    }
}

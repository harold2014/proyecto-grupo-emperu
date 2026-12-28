<?php

namespace App\Providers;

use App\Models\Advisor;
use App\Models\Application;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.site', 'site.*', 'partials.*'], function ($view) {
            $settings = Setting::allCached();
            $applications = Application::query()->where('published', true)->orderBy('sort_order')->get();
            $advisors = Advisor::query()->where('active', true)->orderBy('sort_order')->get();

            $view->with([
                'settings' => $settings,
                'navApplications' => $applications,
                'siteAdvisors' => $advisors,
                'emConfig' => [
                    'empresa' => $settings['empresa'] ?? 'E&M Metal Industry',
                    'correo' => $settings['correo'] ?? '',
                    'horario' => $settings['horario'] ?? new \stdClass,
                    'asesores' => $advisors->map->payload()->values()->all(),
                ],
            ]);
        });
    }
}

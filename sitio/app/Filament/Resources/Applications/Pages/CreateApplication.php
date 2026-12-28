<?php

namespace App\Filament\Resources\Applications\Pages;

use App\Filament\Resources\Applications\ApplicationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateApplication extends CreateRecord
{
    protected static string $resource = ApplicationResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = filled($data['slug'] ?? null) ? $data['slug'] : Str::slug((string) $data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['image'] = is_array($data['image'] ?? null) ? (($data['image'][0] ?? null) ?: 'img/aplicaciones/app-medico.webp') : ($data['image'] ?? 'img/aplicaciones/app-medico.webp');

        return $data;
    }
}

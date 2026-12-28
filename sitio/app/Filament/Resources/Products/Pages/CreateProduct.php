<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = filled($data['slug'] ?? null)
            ? $data['slug']
            : Str::slug('serie-'.$data['serie'].'-'.$data['ref']);
        $data['freno_key'] = $data['freno_key'] ?? '';
        $data['photos'] = array_values($data['photos'] ?? []);
        $data['specs'] = array_values($data['specs'] ?? []);
        $data['features'] = array_values($data['features'] ?? []);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}

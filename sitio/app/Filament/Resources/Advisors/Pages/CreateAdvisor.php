<?php

namespace App\Filament\Resources\Advisors\Pages;

use App\Filament\Resources\Advisors\AdvisorResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateAdvisor extends CreateRecord
{
    protected static string $resource = AdvisorResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = filled($data['slug'] ?? null) ? $data['slug'] : Str::slug((string) $data['area']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}

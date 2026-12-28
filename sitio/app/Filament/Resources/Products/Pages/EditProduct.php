<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['freno_key'] = $data['freno_key'] ?? '';
        $data['photos'] = array_values($data['photos'] ?? []);
        $data['specs'] = array_values($data['specs'] ?? []);
        $data['features'] = array_values($data['features'] ?? []);

        return $data;
    }
}

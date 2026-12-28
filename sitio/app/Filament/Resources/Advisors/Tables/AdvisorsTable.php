<?php

namespace App\Filament\Resources\Advisors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AdvisorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('area')->label('Área')->searchable(),
                TextColumn::make('help')->label('Ayuda')->limit(40),
                TextColumn::make('phone')->label('Teléfono')->searchable(),
                IconColumn::make('active')->label('Activo')->boolean(),
                TextColumn::make('sort_order')->label('Orden')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

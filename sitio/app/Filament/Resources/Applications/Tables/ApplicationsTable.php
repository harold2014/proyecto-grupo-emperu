<?php

namespace App\Filament\Resources\Applications\Tables;

use App\Models\Application;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('imagen')
                    ->label('Imagen')
                    ->getStateUsing(fn (Application $record): string => $record->imageUrl()),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('title')->label('Título')->searchable()->limit(36),
                TextColumn::make('products_count')->label('Productos')->counts('products'),
                IconColumn::make('published')->label('Publicada')->boolean(),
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

<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->getStateUsing(fn (Product $record): string => $record->photo()),
                TextColumn::make('ref')->label('Referencia')->searchable()->sortable(),
                TextColumn::make('serie')->label('Serie')->searchable()->sortable(),
                TextColumn::make('modelo')->label('Modelo')->searchable()->limit(28),
                TextColumn::make('diameter')->label('Ø mm')->sortable(),
                TextColumn::make('load_kg')->label('kg')->sortable(),
                IconColumn::make('featured')->label('Inicio')->boolean(),
                IconColumn::make('published')->label('Publicado')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('published')->label('Publicado'),
                TernaryFilter::make('featured')->label('En inicio'),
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

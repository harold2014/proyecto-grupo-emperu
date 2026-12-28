<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificación')
                    ->columns(2)
                    ->schema([
                        TextInput::make('ref')
                            ->label('Referencia')
                            ->required()
                            ->maxLength(40)
                            ->unique(ignoreRecord: true)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                if (filled($get('slug'))) {
                                    return;
                                }
                                $set('slug', Str::slug('serie-'.$get('serie').'-'.$state));
                            }),
                        TextInput::make('serie')
                            ->label('Serie')
                            ->required()
                            ->maxLength(20)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                if (filled($get('slug'))) {
                                    return;
                                }
                                $set('slug', Str::slug('serie-'.$state.'-'.$get('ref')));
                            }),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(80)
                            ->unique(ignoreRecord: true),
                        TextInput::make('modelo')
                            ->label('Modelo')
                            ->required()
                            ->maxLength(80),
                        TextInput::make('freno')
                            ->label('Freno')
                            ->required()
                            ->maxLength(80),
                        Select::make('freno_key')
                            ->label('Clave de freno')
                            ->options([
                                '' => 'Sin freno',
                                'general' => 'Freno general',
                                'rueda' => 'Freno de rueda',
                                'central-rueda' => 'Freno de rueda, control central',
                                'central-general' => 'Freno general, control central',
                            ])
                            ->default(''),
                        TextInput::make('gtin')
                            ->label('GTIN / EAN')
                            ->maxLength(20),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ]),
                Section::make('Medidas y materiales')
                    ->description('Diámetro, carga y altura se pueden elegir en la ficha. Las demás medidas de la misma serie aparecen como opciones.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('diameter')->label('Diámetro (mm)')->required()->numeric()->minValue(1),
                        TextInput::make('load_kg')->label('Carga (kg)')->required()->numeric()->minValue(1),
                        TextInput::make('height')->label('Altura (mm)')->required()->numeric()->minValue(1),
                        TextInput::make('width')->label('Ancho (mm)')->numeric()->minValue(1),
                        TextInput::make('fixing')->label('Fijación')->required()->maxLength(80),
                        TextInput::make('fixing_detail')->label('Medida de fijación')->required()->maxLength(40),
                        TextInput::make('material')->label('Material')->required()->maxLength(40),
                        TextInput::make('hardness')->label('Dureza')->required()->maxLength(40),
                        TextInput::make('housing')->label('Carcasa')->required()->maxLength(40),
                    ]),
                Section::make('Texto y ficha')
                    ->schema([
                        Textarea::make('description')
                            ->label('Descripción')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        Repeater::make('specs')
                            ->label('Datos técnicos')
                            ->schema([
                                TextInput::make('title')->label('Grupo')->required()->maxLength(80),
                                Repeater::make('rows')
                                    ->label('Filas')
                                    ->schema([
                                        TextInput::make('label')->label('Etiqueta')->required()->maxLength(80),
                                        TextInput::make('value')->label('Valor')->required()->maxLength(255),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(1)
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null) ? (string) $state['title'] : null)
                            ->addActionLabel('Agregar grupo')
                            ->columnSpanFull(),
                        Repeater::make('features')
                            ->label('Características')
                            ->simple(
                                TextInput::make('text')->label('Característica')->required()->maxLength(180),
                            )
                            ->defaultItems(0)
                            ->addActionLabel('Agregar característica')
                            ->columnSpanFull(),
                    ]),
                Section::make('Fotos y publicación')
                    ->columns(3)
                    ->schema([
                        FileUpload::make('photos')
                            ->label('Fotos')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('site')
                            ->directory('uploads/productos')
                            ->visibility('public')
                            ->maxFiles(6)
                            ->columnSpanFull(),
                        Select::make('applications')
                            ->label('Aplicaciones')
                            ->relationship('applications', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->columnSpanFull(),
                        Toggle::make('conductive')->label('Conductora'),
                        Toggle::make('featured')->label('Mostrar en inicio'),
                        Toggle::make('published')->label('Publicado')->default(true),
                    ]),
            ]);
    }
}

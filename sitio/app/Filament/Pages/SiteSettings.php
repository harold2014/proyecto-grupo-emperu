<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?string $navigationLabel = 'Datos del sitio';

    protected static ?string $title = 'Datos del sitio';

    protected static ?string $slug = 'datos-del-sitio';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::allCached();

        $this->form->fill([
            'empresa' => $settings['empresa'] ?? '',
            'correo' => $settings['correo'] ?? '',
            'direccion' => $settings['direccion'] ?? '',
            'horario_semana' => $settings['horario_semana'] ?? '',
            'horario_sabado' => $settings['horario_sabado'] ?? '',
            'pie' => $settings['pie'] ?? '',
            'hero_linea_1' => $settings['hero_linea_1'] ?? '',
            'hero_linea_2' => $settings['hero_linea_2'] ?? '',
            'hero_linea_3' => $settings['hero_linea_3'] ?? '',
            'hero_texto' => $settings['hero_texto'] ?? '',
            'hero_imagen' => $settings['hero_imagen'] ?? 'img/hero-inicio.webp',
            'hero_mostrar_titulo' => Setting::enabled('hero_mostrar_titulo'),
            'hero_mostrar_texto' => Setting::enabled('hero_mostrar_texto'),
            'hero_mostrar_botones' => Setting::enabled('hero_mostrar_botones'),
            'nosotros_titulo' => $settings['nosotros_titulo'] ?? '',
            'nosotros_bajada' => $settings['nosotros_bajada'] ?? '',
            'nosotros_lead' => $settings['nosotros_lead'] ?? '',
            'nosotros_texto' => $settings['nosotros_texto'] ?? '',
            'nosotros_nota' => $settings['nosotros_nota'] ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Empresa')
                    ->columns(2)
                    ->schema([
                        TextInput::make('empresa')->label('Empresa')->required()->maxLength(80),
                        TextInput::make('correo')->label('Correo')->email()->required(),
                        TextInput::make('direccion')->label('Dirección')->required()->maxLength(160)->columnSpanFull(),
                        TextInput::make('horario_semana')->label('Horario de semana')->required()->maxLength(80),
                        TextInput::make('horario_sabado')->label('Horario de sábado')->required()->maxLength(80),
                        TextInput::make('pie')->label('Nota del pie')->maxLength(180)->columnSpanFull(),
                    ]),
                Section::make('Inicio')
                    ->description('Desmarca título, descripción y botones para ver solo la imagen de fondo.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('hero_linea_1')->label('Línea 1')->required()->maxLength(40)->trim(false),
                        TextInput::make('hero_linea_2')->label('Línea 2')->required()->maxLength(40)->trim(false),
                        TextInput::make('hero_linea_3')->label('Línea 3')->required()->maxLength(40)->trim(false),
                        Textarea::make('hero_texto')->label('Texto del hero')->required()->rows(3)->columnSpanFull(),
                        FileUpload::make('hero_imagen')
                            ->label('Imagen del hero')
                            ->image()
                            ->disk('site')
                            ->directory('uploads')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Toggle::make('hero_mostrar_titulo')->label('Mostrar título'),
                        Toggle::make('hero_mostrar_texto')->label('Mostrar descripción'),
                        Toggle::make('hero_mostrar_botones')->label('Mostrar botones'),
                    ]),
                Section::make('Nosotros')
                    ->schema([
                        TextInput::make('nosotros_titulo')->label('Título')->required()->maxLength(120),
                        Textarea::make('nosotros_bajada')->label('Bajada')->required()->rows(2),
                        Textarea::make('nosotros_lead')->label('Texto principal')->required()->rows(3),
                        Textarea::make('nosotros_texto')->label('Texto secundario')->required()->rows(3),
                        Textarea::make('nosotros_nota')->label('Nota')->rows(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Guardar')
                                ->submit('save'),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ([
            'empresa', 'correo', 'direccion', 'horario_semana', 'horario_sabado', 'pie',
            'hero_linea_1', 'hero_linea_2', 'hero_linea_3', 'hero_texto',
            'nosotros_titulo', 'nosotros_bajada', 'nosotros_lead', 'nosotros_texto', 'nosotros_nota',
        ] as $key) {
            Setting::putValue($key, $state[$key] ?? '');
        }

        Setting::putValue('hero_mostrar_titulo', (bool) ($state['hero_mostrar_titulo'] ?? false));
        Setting::putValue('hero_mostrar_texto', (bool) ($state['hero_mostrar_texto'] ?? false));
        Setting::putValue('hero_mostrar_botones', (bool) ($state['hero_mostrar_botones'] ?? false));

        $image = $state['hero_imagen'] ?? null;
        if (is_array($image)) {
            $image = $image[0] ?? null;
        }
        if (filled($image)) {
            Setting::putValue('hero_imagen', $image);
        }

        Notification::make()
            ->title('Datos del sitio guardados')
            ->success()
            ->send();
    }
}

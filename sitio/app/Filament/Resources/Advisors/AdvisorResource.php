<?php

namespace App\Filament\Resources\Advisors;

use App\Filament\Resources\Advisors\Pages\CreateAdvisor;
use App\Filament\Resources\Advisors\Pages\EditAdvisor;
use App\Filament\Resources\Advisors\Pages\ListAdvisors;
use App\Filament\Resources\Advisors\Schemas\AdvisorForm;
use App\Filament\Resources\Advisors\Tables\AdvisorsTable;
use App\Models\Advisor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdvisorResource extends Resource
{
    protected static ?string $model = Advisor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Contenido';

    protected static ?string $navigationLabel = 'Asesores';

    protected static ?string $modelLabel = 'asesor';

    protected static ?string $pluralModelLabel = 'asesores';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AdvisorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdvisorsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdvisors::route('/'),
            'create' => CreateAdvisor::route('/create'),
            'edit' => EditAdvisor::route('/{record}/edit'),
        ];
    }
}

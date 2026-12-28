<?php

namespace App\Filament\Widgets;

use App\Models\Advisor;
use App\Models\Application;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $published = Product::query()->where('published', true)->count();
        $total = Product::query()->count();
        $featured = Product::query()->where('featured', true)->where('published', true)->count();

        return [
            Stat::make('Productos publicados', number_format($published))
                ->description(number_format($total).' en el catálogo')
                ->color('primary'),
            Stat::make('En inicio', number_format($featured))
                ->description('Marcados para favoritos')
                ->color('info'),
            Stat::make('Aplicaciones', number_format(Application::query()->where('published', true)->count()))
                ->description(number_format(Application::query()->count()).' en total')
                ->color('success'),
            Stat::make('Asesores activos', number_format(Advisor::query()->where('active', true)->count()))
                ->description(number_format(Advisor::query()->count()).' en total')
                ->color('warning'),
        ];
    }
}

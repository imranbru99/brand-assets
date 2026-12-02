<?php

namespace App\Filament\DeskWidgets;

use App\Models\BrandAsset;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Brand', (string) BrandAsset::query()->count())
                ->description('Brandbox records')
                ->color('primary'),
        ];
    }
}

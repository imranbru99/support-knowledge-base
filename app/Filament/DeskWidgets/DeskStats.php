<?php

namespace App\Filament\DeskWidgets;

use App\Models\HelpArticle;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Articles', (string) HelpArticle::query()->count())
                ->description('Helpwiki records')
                ->color('primary'),
        ];
    }
}

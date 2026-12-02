<?php

namespace App\Filament\DeskWidgets;

use App\Models\RecipeManagerOpsRecord;
use App\Models\RecipeManagerOpsParty;
use App\Models\RecipeManagerOpsCash;
use App\Models\RecipeManagerOpsCrew;
use App\Models\RecipeManagerOpsSupply;
use App\Models\RecipeManagerOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Recipe Manager', (string) RecipeManagerOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Recipe Manager', (string) RecipeManagerOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicdesk', (string) RecipeManagerOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) RecipeManagerOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Recipe Manager', (string) RecipeManagerOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicdesk', (string) RecipeManagerOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}

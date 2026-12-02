<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiStoreManagerRecord;
use App\Models\MultiStoreManagerParty;
use App\Models\MultiStoreManagerCash;
use App\Models\MultiStoreManagerCrew;
use App\Models\MultiStoreManagerSupply;
use App\Models\MultiStoreManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Store Manager', (string) MultiStoreManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Store Manager', (string) MultiStoreManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvetlane', (string) MultiStoreManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) MultiStoreManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Store Manager', (string) MultiStoreManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvetlane', (string) MultiStoreManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

<?php

namespace App\Filament\DeskWidgets;

use App\Models\SelfStorageManagerRecord;
use App\Models\SelfStorageManagerParty;
use App\Models\SelfStorageManagerCash;
use App\Models\SelfStorageManagerCrew;
use App\Models\SelfStorageManagerSupply;
use App\Models\SelfStorageManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Self Storage Manager', (string) SelfStorageManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Self Storage Manager', (string) SelfStorageManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredhall', (string) SelfStorageManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) SelfStorageManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Self Storage Manager', (string) SelfStorageManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredhall', (string) SelfStorageManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\GuideApp;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GuideAppsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('طلبات قيد الانتظار', GuideApp::where('status', 'pending')->count())
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('طلبات مقبولة هذا الشهر', GuideApp::where('status', 'approved')
                ->whereMonth('reviewed_at', now()->month)
                ->whereYear('reviewed_at', now()->year)
                ->count())
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('طلبات مرفوضة هذا الشهر', GuideApp::where('status', 'rejected')
                ->whereMonth('reviewed_at', now()->month)
                ->whereYear('reviewed_at', now()->year)
                ->count())
                ->color('danger')
                ->icon('heroicon-o-x-circle'),
        ];
    }
}

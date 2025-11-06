<?php

namespace App\Filament\Resources\AttendanceReportResource\Widgets;

use App\Models\Attendance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class AttendanceStatsWidget extends BaseWidget
{
    
    protected ?string $heading = 'Attendance Stats (Today)';

    protected function getCards(): array
    {
        $today = now()->toDateString();

       $present = Attendance::whereRaw('DATE(`date`) = ?', [$today])
    ->where('status', 'present')
    ->count();

       $absent = Attendance::whereRaw('DATE(`date`) = ?', [$today])
    ->where('status', 'absent')
    ->count();

       $late = Attendance::whereRaw('DATE(`date`) = ?', [$today])
    ->where('status', 'late')
    ->count();
        return [
            Card::make('Present', $present)
                ->description('Students marked present')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Card::make('Absent', $absent)
                ->description('Students marked absent')
                ->color('danger')
                ->icon('heroicon-o-x-circle'),

            Card::make('Late', $late)
                ->description('Students marked late')
                ->color('warning')
                ->icon('heroicon-o-clock'),
        ];
    }
}

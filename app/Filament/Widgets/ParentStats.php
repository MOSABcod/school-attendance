<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ParentStats extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $user = Auth::user();
        $parentModel = $user?->parentProfile;

        if (!$parentModel) {
            return [];
        }

        // جيب أولاد ولي الأمر
        $studentIds = $parentModel->students->pluck('id');

        // احسب الإحصائيات
        $totalStudents = $studentIds->count();
        $absentToday = Attendance::whereIn('student_id', $studentIds)
            ->whereDate('date', today())
            ->where('status', 'absent')
            ->count();
        $totalAbsent = Attendance::whereIn('student_id', $studentIds)
            ->where('status', 'absent')
            ->count();
        $totalLate = Attendance::whereIn('student_id', $studentIds)
            ->where('status', 'late')
            ->count();

        return [
            Stat::make('عدد الأبناء', $totalStudents)
                ->description('المسجلين في النظام')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

            Stat::make('غياب اليوم', $absentToday)
                ->description($absentToday > 0 ? 'يوجد غياب اليوم!' : 'لا يوجد غياب اليوم')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color($absentToday > 0 ? 'danger' : 'success'),

            Stat::make('إجمالي الغياب', $totalAbsent)
                ->description('طوال العام الدراسي')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('warning'),

            Stat::make('إجمالي التأخير', $totalLate)
                ->description('طوال العام الدراسي')
                ->descriptionIcon('heroicon-o-clock')
                ->color('info'),
        ];
    }

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->hasRole('parent');
    }
}
<?php

namespace App\Filament\Widgets;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SchoolOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();

        $today = now()->toDateString();
        $attendedToday = Attendance::whereDate('date', $today)
            ->where('status', 'present') 
            ->count();
        
        $absentToday = Attendance::whereDate('date', $today)
            ->where('status', 'absent') 
            ->count();

        return [
            Stat::make('عدد الطلاب', $totalStudents)
                ->description('Total Students')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('primary'),

            Stat::make('عدد المعلمين', $totalTeachers)
                ->description('Total Teachers')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('info'),

            Stat::make('الحضور اليوم', $attendedToday)
                ->description('Present Today')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('الغياب اليوم', $absentToday)
                ->description('Absent Today')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }

    // ✅ فقط الـ Admin يشوف هالـ Widget
    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->hasRole('admin');
    }
}
<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Dashboard'; 
    protected static ?string $navigationLabel = 'Dashboard'; 
    public function getWidgets(): array
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        if ($user->hasRole('admin')) {
            return [
                \App\Filament\Widgets\SchoolOverview::class,
            ];
        }

        if ($user->hasRole('teacher')) {
            return [
                \App\Filament\Widgets\TeacherAttendance::class,
            ];
        }

        if ($user->hasRole('parent')) {
            return [
                \App\Filament\Widgets\ParentStats::class,
                \App\Filament\Widgets\ParentStudentOverview::class,
            ];
        }

        return [];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::check();
    }

    public static function canAccess(): bool
    {
        return Auth::check();
    }
}
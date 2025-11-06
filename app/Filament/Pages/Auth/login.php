<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getHeading(): string | Htmlable
    {
        return 'تسجيل الدخول';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return 'نظام الحضور والغياب - مدرسة وادي السير المهنية';
    }

    // إعادة توجيه بعد تسجيل الدخول
    protected function getRedirectUrl(): ?string
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            return '/admin';
        }
        
        if ($user->hasRole('teacher')) {
            return '/teacher/dashboard';
        }
        
        if ($user->hasRole('parent')) {
            return '/parent/dashboard';
        }

        return '/admin'; // افتراضي
    }
}
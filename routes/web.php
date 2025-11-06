<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login
Route::get('/login', function () {
    return redirect('/admin/login');
})->middleware('guest')->name('login');

// 🟢 أضف هذا Route
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    // توجيه المستخدم حسب دوره
    if ($user->hasRole('admin')) {
        return redirect('/admin');
    }
    
    if ($user->hasRole('teacher')) {
        return redirect('/teacher/dashboard');
    }
    
    if ($user->hasRole('parent')) {
        return redirect('/parent/dashboard');
    }
    
    // إذا لم يكن له دور، أرجعه للصفحة الرئيسية
    return redirect('/');
})->middleware('auth')->name('dashboard');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

// Teacher Dashboard
Route::get('/teacher/dashboard', function () {
    $user = Auth::user();
    
    if (!$user || !$user->hasRole('teacher')) {
        abort(403, 'غير مصرح');
    }
    
    return redirect('/admin'); // المعلمين يدخلون Filament مباشرة
})->middleware('auth')->name('teacher.dashboard');

// Parent Dashboard
Route::get('/parent/dashboard', function () {
    $user = Auth::user();
    
    if (!$user || !$user->hasRole('parent')) {
        abort(403, 'غير مصرح');
    }
    
    return view('parent.dashboard', [
        'user' => $user,
        'students' => $user->students ?? collect(),
    ]);
})->middleware('auth')->name('parent.dashboard');
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
     /**
     * لوحة الأستاذ
     */
    public function teacherDashboard()
    {
        $user = Auth::user();
        
        // تأكد أن المستخدم معلم
        if (!$user->hasRole('teacher')) {
            abort(403, 'غير مصرح لك بالدخول');
        }

        // يمكنك إضافة بيانات إضافية هنا
        // مثلاً: الصفوف التي يدرسها المعلم
        
        return view('teacher.dashboard', [
            'user' => $user,
        ]);
    }

    /**
     * لوحة ولي الأمر
     */
    public function parentDashboard()
    {
        $user = Auth::user();
        
        // تأكد أن المستخدم ولي أمر
        if (!$user->hasRole('parent')) {
            abort(403, 'غير مصرح لك بالدخول');
        }

        // جلب أبناء ولي الأمر
        $students = $user->students;

        return view('parent.dashboard', [
            'user' => $user,
            'students' => $students,
        ]);
    }

    /**
     * لوحة عامة (إذا احتجتها)
     */
    public function index()
    {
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

        return view('dashboard');
    }
}

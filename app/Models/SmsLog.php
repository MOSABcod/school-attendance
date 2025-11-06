<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    protected $fillable = [
        'attendance_id',
        'to',
        'message',
        'provider',
        'provider_message_id',
        'status',
        'provider_response',
        'sent_at',
        'delivered_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function attendance()
    {
        return $this->belongsTo(\App\Models\Attendance::class);
    }

    public function student()
{
    return $this->hasOneThrough(
        Student::class,      // الجدول الهدف
        Attendance::class,   // الجدول الوسيط
        'id',                // المفتاح الأساسي في جدول attendance
        'id',                // المفتاح الأساسي في جدول students
        'attendance_id',     // المفتاح في sms_logs
        'student_id'         // المفتاح في attendance
    );
}
}

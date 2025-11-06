<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable =['student_id','date','status','marked_by','notified','notified_at','class_room_id',];

    protected $casts = [
        'date' => 'date',
        'notified' => 'boolean',
        'notified_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

     public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

   
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    protected static function booted()
{
    static::created(function ($attendance) {
        if ($attendance->status === 'absent') {
            // مثلاً افترض أن لدينا رقم ولي الأمر في علاقة مع الطالب
            $phone = $attendance->student->parent_phone ?? null;

            if ($phone) {
                $message = "عزيزي ولي الأمر، تم تسجيل غياب الطالب {$attendance->student->name} اليوم بتاريخ {$attendance->date}.";
                
                // استدعاء الـ Job
                \App\Jobs\SendSmsJob::dispatch($phone, $message, $attendance->id);
            }
        }
    });
}

}


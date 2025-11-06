<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['name','parent_phone','class_room_id'];

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_room_id');

    }
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function parent()
{
    return $this->belongsTo(ParentModel::class, 'parent_id');
}

public function setParentPhoneAttribute($value)
    {
        // إزالة المسافات والرموز غير الأرقام
        $phone = preg_replace('/[^0-9+]/', '', $value);
        
        // إذا بدأ بـ 07، حوّله لـ +9627
        if (preg_match('/^07\d{8}$/', $phone)) {
            $phone = '+962' . substr($phone, 1);
        }
        
        // إذا بدأ بـ 7، حوّله لـ +9627
        if (preg_match('/^7\d{8}$/', $phone)) {
            $phone = '+9627' . $phone;
        }
        
        // إذا بدأ بـ 009627، حوّله لـ +9627
        if (str_starts_with($phone, '009627')) {
            $phone = '+' . substr($phone, 2);
        }
        
        $this->attributes['parent_phone'] = $phone;
    }

}

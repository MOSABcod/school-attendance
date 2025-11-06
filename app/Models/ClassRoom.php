<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassRoom extends Model
{
    protected $fillable = ['name','capacity'];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_room_id');
        
    }
}

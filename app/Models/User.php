<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Panel;


/**
 * @method bool hasRole(string|array $roles)
 * @method bool hasAnyRole(string|array $roles)
 * @method bool hasPermissionTo(string|array $permission)
 */
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasRoles;
     use HasPanelShield;
    
 


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    public function markedAttendances()
{
    return $this->hasMany(Attendance::class, 'marked_by');
}

    public function directStudents()
{
    return $this->hasMany(Student::class, 'parent_id');
}

public function parentProfile()
{
    return $this->hasOne(ParentModel::class, 'user_id');
}

public function students()
{
    return $this->hasManyThrough(Student::class, ParentModel::class, 'user_id', 'parent_id');
}



 public function canAccessPanel(Panel $panel): bool
    {
        // السماح الكامل في بيئة التطوير لو حبيت:
        if (app()->isLocal()) {
            return true;
        }

        // تمييز حسب معرف الـ Panel (اللي تحدده في PanelProvider -> id('admin') ...)
        $panelId = $panel->getId();

        if ($panelId === 'admin') {
            return $this->hasRole('admin');
        }

        if ($panelId === 'teacher') {
            return $this->hasRole('teacher');
        }

        if ($panelId === 'parent') {
            return $this->hasRole('parent');
        }

        // افتراضيًا نمنع الوصول
        return false;
    }

public function getRedirectRoute(): string 
{
    if ($this->hasRole('admin')) {
        return '/admin';
    }
    
    if ($this->hasRole('teacher')) {
        return '/teacher/dashboard';
    }
    
    if ($this->hasRole('parent')) {
        return '/parent/dashboard';
    }

    // افتراضياً
    return '/dashboard';
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

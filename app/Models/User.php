<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'dept_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_privileges', 'user_id', 'role_id');
    }

    public function userPrivileges()
    {
        return $this->hasMany(UserPrivilege::class, 'user_id');
    }


    public function getAllPrivileges(): array
    {
        return $this->roles()
            ->with('privileges') 
            ->get()
            ->pluck('privileges')
            ->flatten()
            ->pluck('name')
            ->unique()
            ->toArray();
    }
    public function hasPrivilege(string $name): bool
    {
        return $this->roles()->whereHas('privileges', function($q) use ($name) {
            $q->where('name', $name);
        })->exists();
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }
}

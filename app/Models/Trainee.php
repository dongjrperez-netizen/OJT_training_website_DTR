<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Trainee_Document;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; 
use App\Models\TraineesAssignment;


class Trainee extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'dept_id',
        'position',
        'first_name',
        'last_name',
        'middle_name',
        'email', 
        'password', 
        'school',
        'school_id',
        'course',
        'ojt_hours',
        'gender', 
        'address', 
        'phonenumber', 
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function documents()
    {
        return $this->hasMany(Trainee_Document::class, 'trainee_id');
    }

    public function getAllPrivileges()
    {
        return [
            'Trainee Dashboard',
            'View Tasks',
            'View Logs',
            'Scan QR',
            'View Settings',
        ];
    }
    public function hasPrivilege($privilege)
    {
        return in_array($privilege, $this->getAllPrivileges());
    }

    public function roles()
    {
        return collect([]); 
    }

    public function assignment()
    {
        return $this->hasOne(TraineesAssignment::class, 'trainee_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }
}

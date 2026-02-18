<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    
    protected $fillable =[
        'name',
        'description'
    ];

     public function privileges()
    {
        return $this->belongsToMany(Privilege::class, 'user_roles', 'roleID', 'privilegeID');
    }
     public function users()
    {
        return $this->belongsToMany(User::class, 'user_privileges', 'roleID', 'userID');
    }
}

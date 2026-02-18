<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable =[
        'projectname',
        'projectdescription',
        'assign_to_user',
        'status'
    ];


    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assign_to_user');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Trainee;
use App\Models\User;

class Task extends Model
{
    use HasFactory;

    protected $fillable =[
        'task',
        'description',
        'assign_to_user',
        'assign_by_user',
        'priority',
        'deadline',
        'status'
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'assign_to_user');
    }
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assign_by_user');
    }
}

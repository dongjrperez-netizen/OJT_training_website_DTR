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
        'link',
        'status',
        'revision_note'
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'assign_to_user');
    }
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assign_by_user');
    }
    public function assignedTrainees()
    {
        return $this->belongsToMany(Trainee::class, 'assign_task_tos', 'task_id', 'trainee_id');
    }
    public function images()
    {
        return $this->hasMany(TaskImage::class, 'task_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignTaskTo extends Model
{
    use HasFactory;
    protected $fillable = [
        'trainee_id',
        'task_id'
    ];
}

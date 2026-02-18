<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraineesAssignment extends Model
{
    use HasFactory;

    protected $table = 'trainees_assignments';

    protected $fillable = ['trainee_id', 'user_id'];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'trainee_id');
    }
}

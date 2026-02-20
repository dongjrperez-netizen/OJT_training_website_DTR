<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraineesHours extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainee_id',
        'requiredhours',
        'currenthours',
        'remaininghours',
    ];
}

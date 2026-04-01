<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DtrDownloadRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainee_id',
        'user_id',
        'month',
        'year',
        'start_date',
        'end_date',
        'status',
        'reviewed_at',
        'notes'
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'trainee_id');
    }
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
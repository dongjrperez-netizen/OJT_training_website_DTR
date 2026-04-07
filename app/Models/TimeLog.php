<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'trainee_id',
        'qr_session_id',
        'date',
        'status',
        'morning_in',
        'morning_out',
        'afternoon_in',
        'afternoon_out',
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class);
    }

    public function qrSession()
    {
        return $this->belongsTo(QrSession::class);
    }
}

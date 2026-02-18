<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainee_Document extends Model
{
    use HasFactory;

    protected $table = 'trainee_documents';

    protected $fillable = [
        'trainee_id',
        'document_type',
        'file_path',
    ];
    public function trainee()
    {
        return $this->belongsTo(Trainee::class);
    }
}

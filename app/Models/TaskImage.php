<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskImage extends Model
{
    protected $fillable = [
        'task_id',
        'current_image', 
        'present_image',   
    ];

    protected $appends = [
        'current_image_url',
        'present_image_url',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function getCurrentImageUrlAttribute(): ?string
    {
        return $this->current_image
            ? '/' . ltrim($this->current_image, '/')
            : null;
    }
    public function getPresentImageUrlAttribute(): ?string
    {
        return $this->present_image
            ? '/' . ltrim($this->present_image, '/')
            : null;
    }
}
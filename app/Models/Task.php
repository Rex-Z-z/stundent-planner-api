<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'subject_id', 'title', 'deadline', 'priority',
        'reminder_enabled', 'note', 'is_completed', 'completed_at',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
        'reminder_enabled' => 'boolean',
        'is_completed' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}

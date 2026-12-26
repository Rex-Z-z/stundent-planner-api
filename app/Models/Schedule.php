<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'schedule_type_id',
        'title',
        'schedule_date',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'repeat_weekly',
        'repeat_days',
        'reminder_enabled',
        'is_completed',
        'note',
    ];

    protected $casts = [
        'schedule_date' => 'date:Y-m-d',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'repeat_weekly' => 'boolean',
        'repeat_days' => 'array',
        'reminder_enabled' => 'boolean',
        'is_completed' => 'boolean',
    ];

    public function scheduleType()
    {
        return $this->belongsTo(ScheduleType::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}

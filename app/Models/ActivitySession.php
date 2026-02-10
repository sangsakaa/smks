<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivitySession extends Model
{
    protected $fillable = [
        'activity_id',
        'session_name',
        'date',
        'start_time',
        'end_time'
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
}

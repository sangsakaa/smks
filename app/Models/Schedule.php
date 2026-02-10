<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'subject_id',
        'period_id',
        'day',
        'start_time',
        'end_time',
    ];
    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id'); // atau Classes::class
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'major_id');
    }
}

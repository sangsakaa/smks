<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'activity_session_id',
        'date',
        'check_in_time',
        'check_out_time',
        'status',
        'schedule_id',
        'note'
    ];
    public function session()
    {
        return $this->belongsTo(ActivitySession::class, 'activity_session_id');
    }

    public function logs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function classroomStudent()
    {
        return $this->belongsTo(ClassroomStudent::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function activitySession()
    {
        return $this->belongsTo(ActivitySession::class);
    }
    
}

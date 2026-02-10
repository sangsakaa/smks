<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPermission extends Model
{
    protected $fillable = [
        'student_id',
        'activity_session_id',
        'date',
        'out_time',
        'back_time',
        'reason',
        'status',
        'approved_by'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function session()
    {
        return $this->belongsTo(ActivitySession::class, 'activity_session_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

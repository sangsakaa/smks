<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    //
    protected $table = 'classrooms';
    protected $fillable = [
        'classroom',
        'class_id',
        'period_id'
    ];
    public function students()
    {
        return $this->belongsToMany(Student::class, 'classroom_student');
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id'); // atau Classes::class
    }
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }


    // public function teacher()
    // {
    //     return $this->belongsTo(Teacher::class);
    // }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
    public function classroomStudents()
    {
        return $this->hasMany(ClassroomStudent::class);
    }
    // GUTU
    public function homeroomTeacher()
    {
        if (!class_exists(\App\Models\Teacher::class)) {
            return null;
        }

        return $this->belongsTo(\App\Models\Teacher::class, 'teacher_id');
    }
}

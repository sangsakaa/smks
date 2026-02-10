<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    protected $table = 'students'; // pastikan benar


    protected $fillable = [
        'name',
        'nis',
        'class_id',
        'barcode',
    ];
    
    public function major()
    {
        return $this->belongsTo(Major::class);
    }
    public function violations()
    {
        return $this->hasMany(Violation::class);
    }
    // app/Models/Student.php
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
    public function violationType()
    {
        return $this->belongsTo(ViolationType::class);
    }
    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_student');
    }
    public function classroomStudents()
    {
        return $this->hasMany(ClassroomStudent::class, 'student_id');
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function candidate()
    {
        return $this->morphOne(Candidate::class, 'candidateable');
    }

    // public function voter()
    // {
    //     return $this->morphOne(\App\Models\Voter::class, 'voterable');
    // }

    public function votes()
    {
        return $this->morphMany(Vote::class, 'voterable');
    }
    public function candidates()
    {
        return $this->morphMany(Candidate::class, 'candidateable');
    }
    // public function voter()
    // {
    //     return $this->hasOne(Voter::class);
    // }
    public function voter()
    {
        return $this->morphOne(Voter::class, 'voterable');
    }

    
    
    
}
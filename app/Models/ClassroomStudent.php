<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassroomStudent extends Model
{
    use HasFactory;

    
    protected $table = 'classroom_student';
    protected $fillable = [
        'classroom_id',
        'student_id',
        'created_at',
        'updated_at',
    ];

    // Relasi ke Classroom
    

    // Relasi ke Student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}

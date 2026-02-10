<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{

    protected $fillable = [
        'student_id',
        'violation_type_id',
        'period_id',
        'violation_date',
        'description',
        'kode_registrasi'
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function violationType()
    {
        return $this->belongsTo(ViolationType::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}

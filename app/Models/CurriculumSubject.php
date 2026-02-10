<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumSubject extends Model
{
    protected $table = 'curriculum_subject';

    protected $fillable = [
        'curriculum_id',
        'subject_id',
        'grade_level',
        'semester',
        'hours_per_week',
        'semester_credit',
        'is_compulsory',
        'notes',
    ];

    // RELASI
    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    
}

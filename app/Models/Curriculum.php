<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Curriculum extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'curriculums';
    protected $fillable = [
        'major_id',
        'name',
        'version',
        'start_year',
        'end_year',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_year' => 'integer',
        'end_year' => 'integer',
    ];

    /**
     * Relasi ke tabel Majors
     * Kurikulum dimiliki oleh satu jurusan
     */
    public function major()
    {
        return $this->belongsTo(Major::class);
    }
    public function curriculumSubjects()
    {
        return $this->hasMany(CurriculumSubject::class);
    }
}

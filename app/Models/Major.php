<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika nama tabel = "majors")
    protected $table = 'majors';

    // Kolom yang bisa diisi
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    /**
     * Relasi ke model Student
     * Satu jurusan memiliki banyak siswa
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
    public function classes()
    {
        return $this->hasMany(Classes::class, 'major_id');
    }
    public function curriculums()
    {
        return $this->hasMany(Curriculum::class);
    }
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name',
        'nip',
        'phone',
        'email',
        'address',
        'barcode', // ⬅ WAJIB ADA
    ];


    // Relasi ke Classroom (wali kelas)
    
}

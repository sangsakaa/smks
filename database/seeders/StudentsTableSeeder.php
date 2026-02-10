<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentsTableSeeder extends Seeder
{
    public function run()
    {
        // Generate 100 siswa
        Student::factory()->count(100)->create();
    }
}

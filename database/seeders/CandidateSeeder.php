<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Candidate;
use App\Models\Student;

class CandidateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil 3 siswa random sebagai kandidat
        $students = Student::inRandomOrder()->take(3)->get();

        foreach ($students as $student) {
            Candidate::create([
                'candidateable_id' => $student->id,
                'candidateable_type' => Student::class,
                'vision' => 'Visi ' . substr($student->name, 0, 5),
                'mission' => 'Misi ' . substr($student->name, 0, 5),
            ]);
        }
    }
}

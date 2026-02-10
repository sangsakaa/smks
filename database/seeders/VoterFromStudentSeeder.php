<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Voter;
use App\Models\ClassroomStudent;
use App\Models\Classroom;

class VoterFromStudentSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua student yang berelasi ke classroom -> period aktif
        $students = Student::whereHas('classrooms', function ($query) {
            $query->whereHas('period', function ($q) {
                $q->where('is_active', 1);
            });
        })->get();

        foreach ($students as $student) {
            Voter::firstOrCreate(
                [
                    'voterable_id'   => $student->id,
                    'voterable_type' => Student::class,
                ],
                [
                    'has_voted'   => false,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }

        $this->command->info('Seeder Voter dari Student berhasil dijalankan.');
    }
}

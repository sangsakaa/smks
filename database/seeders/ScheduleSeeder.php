<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Subject;
use App\Models\Classroom;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $subjects   = Subject::all();
        $classrooms = Classroom::all();

        $days = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
        ];

        // ⏰ Jam pelajaran (buat sendiri)
        $periods = [
            ['start' => '07:00', 'end' => '07:45'],
            ['start' => '07:45', 'end' => '08:30'],
            ['start' => '08:30', 'end' => '09:15'],
            ['start' => '09:15', 'end' => '10:00'], // istirahat
            ['start' => '10:00', 'end' => '10:45'],
            ['start' => '10:45', 'end' => '11:30'],
            ['start' => '11:30', 'end' => '12:15'],
            ['start' => '12:15', 'end' => '12:30'], // istirahat
            ['start' => '12:30', 'end' => '13:15'],
            ['start' => '13:15', 'end' => '14:00'],
        ];

        foreach ($classrooms as $classroom) {
            foreach ($days as $day) {
                foreach ($periods as $period) {

                    // 🚫 Skip jam istirahat
                    if (
                        ($period['start'] === '09:15' && $period['end'] === '10:00') ||
                        ($period['start'] === '12:15' && $period['end'] === '12:30')
                    ) {
                        continue;
                    }

                    // 🚫 Jumat maksimal sampai 11:30
                    if ($day === 'Jumat' && $period['end'] > '11:30') {
                        continue;
                    }

                    // Ambil 1 mapel random per jam
                    $subject = $subjects->random();

                    DB::table('schedules')->insert([
                        'classroom_id' => $classroom->id,
                        'subject_id'   => $subject->id,
                        'day'          => $day,
                        'period_id'          => 8,
                        'start_time'   => $period['start'],
                        'end_time'     => $period['end'],
                        'created_at'   => Carbon::now(),
                        'updated_at'   => Carbon::now(),
                    ]);
                }
            }
        }
    }
}

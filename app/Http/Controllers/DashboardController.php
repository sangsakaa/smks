<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Period;
use App\Models\Student;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $activePeriod = Period::where('is_active', 1)->first();

        if (!$activePeriod) {
            return back()->with('error', 'Tidak ada periode aktif');
        }

        /*
    |--------------------------------------------------------------------------
    | STUDENTS (HANYA YANG CLASSROOM-NYA ADA DI PERIODE AKTIF)
    |--------------------------------------------------------------------------
    */
        $students = Student::whereHas('classroomStudents.classroom', function ($q) use ($activePeriod) {
            $q->where('period_id', $activePeriod->id);
        })
            ->with(['classroomStudents' => function ($q) use ($activePeriod) {
                $q->whereHas('classroom', function ($qq) use ($activePeriod) {
                    $qq->where('period_id', $activePeriod->id);
                })->with('classroom.class.major');
            }])
            ->get();

        /*
    |--------------------------------------------------------------------------
    | STUDENT PER CLASS
    |--------------------------------------------------------------------------
    */
        $studentsByClass = $students
            ->groupBy(function ($student) {
                return optional(
                    optional($student->classroomStudents->first())->classroom
                )->class->name ?? 'No Class';
            })
            ->map->count()
            ->sortBy(function ($value, $className) {
                $order = ['X', 'XI', 'XII'];
                preg_match('/^(XII|XI|X)/', $className, $match);
                $grade = $match[0] ?? 'X';
                return array_search($grade, $order);
            });

        /*
    |--------------------------------------------------------------------------
    | STUDENT PER CLASS + MAJOR
    |--------------------------------------------------------------------------
    */
        $studentsByClassAndMajor = $students
            ->groupBy(function ($student) {
                $classroomStudent = $student->classroomStudents->first();
                $classroom = optional($classroomStudent)->classroom;
                $class = optional($classroom)->class;
                $major = optional($class)->major;

                $className = $class ? $class->name : 'No Class';
                $majorName = $major ? $major->name : 'No Major';

                return "{$className} - {$majorName}";
            })
            ->map->count()
            ->sortBy(function ($value, $classMajorName) {
                $order = ['X', 'XI', 'XII'];
                preg_match('/^(XII|XI|X)/', $classMajorName, $match);
                $grade = $match[0] ?? 'X';
                return array_search($grade, $order);
            });

        /*
    |--------------------------------------------------------------------------
    | VIOLATION PER TYPE (kalau violation ada period_id langsung)
    |--------------------------------------------------------------------------
    */
        $violationPerType = \App\Models\Violation::where('period_id', $activePeriod->id)
            ->select('violation_type_id')
            ->selectRaw('COUNT(*) as total')
            ->with('violationType')
            ->groupBy('violation_type_id')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', [
            'activePeriod'             => $activePeriod,
            'studentsByClass'          => $studentsByClass,
            'studentsByClassAndMajor'  => $studentsByClassAndMajor,
            'violationPerType'         => $violationPerType,
        ]);
    }
}

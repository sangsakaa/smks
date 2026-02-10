<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\Classes;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ClassroomStudent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil periode aktif sekali saja
        $activePeriod = Period::where('is_active', 1)->first();

        $classrooms = Classroom::query()
            ->with([
                'class.major',        // untuk Tingkat + Jurusan
                'period',             // periode akademik
                'homeroomTeacher',    // wali kelas (opsional relasi)
            ])
            ->withCount('students')   // 🔥 biar tidak pakai students->count() (hemat query)
            ->when($activePeriod, function ($q) use ($activePeriod) {
                $q->where('period_id', $activePeriod->id);
            })
            ->latest()
            ->paginate(10);

        return view('classrooms.index', compact('classrooms', 'activePeriod'));
    }


    public function create(Request $request)
    {
        $activePeriod = Period::where('is_active', true)->first();
        $classes = Classes::all();

        return view('classrooms.create', compact('activePeriod', 'classes'));
    }
    public function edit(Classroom $classroom)
    {
        $classes = Classes::all();
        
        $activePeriod = Period::active(); // kalau pakai helper model

        return view('classrooms.edit', compact('classroom', 'classes', 'activePeriod'));
    }


    public function show(Classroom $classroom)
    {
        // Siswa yang sudah terdaftar di classroom ini
        $studentsInClass = $classroom->students()->get();

        // Siswa yang belum masuk classroom ini
        $studentsNotInClass = Student::whereNotIn('id', $studentsInClass->pluck('id'))->get();

        return view('classrooms.show', [
            'classroom' => $classroom,
            'studentsInClass' => $studentsInClass,
            'studentsNotInClass' => $studentsNotInClass,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'classroom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classrooms')
                    ->where(function ($query) use ($request) {
                        return $query->where('period_id', $request->period_id)
                            ->where('class_id', $request->class_id);
                    }),
            ],
            'class_id' => 'required|exists:classes,id',
            'period_id' => 'required|exists:periods,id',
        ], [
            'classroom.unique' => 'Classroom dengan nama ini sudah ada untuk class tersebut di periode ini.',
        ]);

        Classroom::create([
            'classroom' => $request->classroom,
            'class_id' => $request->class_id,
            'period_id' => $request->period_id,
        ]);

        return redirect()->route('classrooms.index')
            ->with('success', 'Classroom berhasil dibuat.');
    }


    // public function createKolektif(Classroom $classrooms)
    // {


    //     $students = Student::all();
    //     return view('classrooms.create-kolektif', compact(
    //         'classrooms',
    //         'students'
    //     ));
    // }
    public function createKolektif(Classroom $classrooms)
    {
        // Ambil period dari classroom ini
        $periodId = $classrooms->period_id;

        // Ambil semua student_id yang sudah terdaftar dalam period yang sama
        $registeredStudentIds = ClassroomStudent::whereHas('classroom', function ($q) use ($periodId) {
            $q->where('period_id', $periodId);
        })
            ->pluck('student_id')
            ->toArray();

        // Ambil hanya siswa yang BELUM terdaftar di period tersebut
        $students = Student::whereNotIn('id', $registeredStudentIds)->get();

        return view('classrooms.create-kolektif', compact(
            'classrooms',
            'students'
        ));
    }

    
    public function storeKolektif(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'classroom_id'   => 'required|exists:classrooms,id',
            'student_id'     => 'required|array',
            'student_id.*'   => 'exists:students,id',
            'created_at'     => 'nullable|date',
            'updated_at'     => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Ambil classroom & period aktifnya
        $classroom = Classroom::with('period')->findOrFail($request->classroom_id);
        $periodId  = $classroom->period_id;

        // Ambil student yang sudah ada di classroom_student untuk periode yang sama
        $existingStudents = ClassroomStudent::whereHas('classroom', function ($q) use ($periodId) {
            $q->where('period_id', $periodId);
        })
            ->whereIn('student_id', $request->student_id)
            ->pluck('student_id')
            ->toArray();

        // Filter student ID yang belum pernah terdaftar pada periode itu
        $newStudentIds = collect($request->student_id)
            ->reject(function ($id) use ($existingStudents) {
                return in_array($id, $existingStudents);
            })
            ->values();

        // Jika semuanya sudah ada, jangan insert apapun
        if ($newStudentIds->isEmpty()) {
            return redirect()->route('classrooms.show', $classroom->id)
                ->with('warning', 'Semua siswa sudah terdaftar pada periode yang sama.');
        }

        // Buat data untuk insert
        $data = $newStudentIds->map(function ($studentId) use ($request) {
            return [
                'classroom_id' => $request->classroom_id,
                'student_id'   => $studentId,
                'created_at'   => $request->created_at ?? now(),
                'updated_at'   => $request->updated_at ?? now(),
            ];
        })->toArray();

        // Insert baru
        ClassroomStudent::insert($data);

        return redirect()->route('classrooms.show', $classroom->id)
            ->with('success', 'Peserta berhasil ditambahkan (mengabaikan yang sudah terdaftar pada periode yang sama).');
    }


    public function removeStudent($classroomId, $studentId)
    {
        // Cari classroom
        
        $classroom = Classroom::findOrFail($classroomId);

        // Lepas relasi siswa (asumsi relasi many-to-many)
        $classroom->students()->detach($studentId);

        return redirect()->back()->with('success', 'Siswa berhasil dihapus dari classroom.');
    }
    public function exportPdf(Classroom $classroom)
    {
        $studentsInClass = $classroom->students()->get();

        $pdf = Pdf::loadView('classrooms.pdf', [
            'classroom' => $classroom,
            'studentsInClass' => $studentsInClass,
        ])->setPaper('A4', 'portrait');

        $filename = 'Classroom_' . $classroom->classroom . '.pdf';

        return $pdf->stream($filename);
    }
    public function kartuAkses(Classroom $classroom)
    {
        // Ambil semua siswa dalam kelas
        $studentsInClass = $classroom->students()->get();

        // Generate PDF kartu akses
        $pdf = Pdf::loadView('classrooms.kartu-akses', [
            'classroom' => $classroom,
            'studentsInClass' => $studentsInClass,
        // ])->setPaper('A4', 'portrait');
        // ])->setPaper([0, 0, 283.46, 425.2], 'portrait'); // Ukuran kertas kartu akses (1/4 A4)
        ])->setPaper([0, 0, 595.28, 935.43], 'portrait');
        // Nama file
        $filename = 'Kartu_Akses_' . str_replace(' ', '_', $classroom->name) . '.pdf';

        return $pdf->stream($filename);
    }
    public function destroy(Classroom $classroom)
    {
        DB::transaction(function () use ($classroom) {

            // 🧹 Hapus relasi pivot siswa
            $classroom->students()->detach();

            // 🧹 Hapus jadwal yang terkait (kalau ada)
            // $classroom->schedules()->delete();

            // 🧹 Hapus classroom
            $classroom->delete();
        });

        return redirect()->route('classrooms.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
    // Tampilkan form edit siswa
    // Form untuk edit classroom siswa
    public function editClassroom($studentId)
    {
        $student = Student::findOrFail($studentId);

        $activePeriod = Period::where('is_active', 1)->first();
        $classrooms = Classroom::where('period_id', $activePeriod->id)->get(); // List classroom untuk dropdown

        return view('classrooms.edit-classroom', compact('student', 'classrooms'));
    }

    // Proses update classroom siswa
    public function updateClassroom(Request $request, $studentId)
    {
        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
        ]);

        $student = Student::findOrFail($studentId);

        // Ambil classroom baru
        $newClassroomId = $request->classroom_id;

        // Ambil period dari classroom baru
        $classroom = Classroom::findOrFail($newClassroomId);
        $periodId = $classroom->period_id;

        // Cek apakah siswa sudah ada di classroom_student untuk periode yang sama
        $exists = ClassroomStudent::where('student_id', $studentId)
            ->whereHas('classroom', function ($q) use ($periodId) {
                $q->where('period_id', $periodId);
            })
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('warning', 'Siswa sudah terdaftar di kelas lain pada periode yang sama.');
        }

        // Update classroom_student
        ClassroomStudent::updateOrCreate(
            ['student_id' => $studentId], // Kondisi
            [
                'classroom_id' => $newClassroomId,
                'updated_at' => now(),
            ]
        );

        return redirect()->route('classrooms.show', $newClassroomId)
            ->with('success', 'Siswa berhasil dipindahkan ke kelas baru.');
    }
}

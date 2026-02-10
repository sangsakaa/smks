<?php

namespace App\Http\Controllers;

use App\Models\Voter;
use App\Models\Period;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class VoterController extends Controller
{
    public function index()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        $totalVoter = Voter::where('period_id', $period->id)->count();
        $totalVoted = Voter::where('period_id', $period->id)->where('has_voted', true)->count();
        $totalNotVoted = Voter::where('period_id', $period->id)->where('has_voted', false)->count();

        $voters = Voter::where('period_id', $period->id)
            ->with([
                'voterable' => function ($morphTo) {
                    $morphTo->morphWith([
                        \App\Models\Student::class => ['classrooms.class'],
                        \App\Models\Teacher::class => []
                    ]);
                }
            ])
            ->latest()
            ->paginate(20);


        return view('voters.index', compact(
            'voters',
            'totalVoter',
            'totalVoted',
            'totalNotVoted'
        ));
    }
    public function create()
    {
        return view('voters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis'  => 'required|unique:voters,nis',
            'class' => 'required|string|max:100',
        ]);

        Voter::create($request->all());

        return redirect()->route('voters.index')
            ->with('success', 'Voter berhasil ditambahkan.');
    }

    public function show(Voter $voter)
    {
        return view('voters.show', compact('voter'));
    }

    public function edit(Voter $voter)
    {
        return view('voters.edit', compact('voter'));
    }

    public function update(Request $request, Voter $voter)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis'  => 'required|unique:voters,nis,' . $voter->id,
            'class' => 'required|string|max:100',
        ]);

        $voter->update($request->all());

        return redirect()->route('voters.index')
            ->with('success', 'Voter berhasil diperbarui.');
    }

    public function destroy(Voter $voter)
    {
        $voter->delete();

        return redirect()->route('voters.index')
            ->with('success', 'Voter berhasil dihapus.');
    }
    public function importOrSyncVotersFromCurrentPeriod()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        DB::beginTransaction();

        try {
            // Ambil semua student id dari classroom periode aktif
            $studentIds = DB::table('classroom_student')
                ->join('classrooms', 'classroom_student.classroom_id', '=', 'classrooms.id')
                ->where('classrooms.period_id', $period->id)
                ->pluck('classroom_student.student_id')
                ->unique()
                ->values();

            if ($studentIds->isEmpty()) {
                return back()->with('error', 'Tidak ada siswa di periode aktif.');
            }

            // Ambil voter yang sudah ada di periode ini
            $existingVoters = Voter::where('period_id', $period->id)
                ->where('voterable_type', Student::class)
                ->pluck('voterable_id')
                ->toArray();

            // Filter siswa yang belum jadi voter di periode ini
            $newVoters = $studentIds->diff($existingVoters);

            $insertData = [];

            foreach ($newVoters as $studentId) {
                $insertData[] = [
                    'voterable_id'   => $studentId,
                    'voterable_type' => Student::class,
                    'period_id'      => $period->id,   // 🔥 KOLOM PENTING
                    'has_voted'      => false,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            if (!empty($insertData)) {
                Voter::insert($insertData);
            }

            DB::commit();

            if (empty($insertData)) {
                return back()->with('info', 'Semua siswa sudah menjadi voter pada periode ini.');
            }

            return back()->with('success', count($insertData) . ' siswa berhasil ditambahkan sebagai voter.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal sinkron voter: ' . $e->getMessage());
        }
    }

    public function clearVotersFromCurrentPeriod()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        DB::beginTransaction();

        try {
            // Ambil semua student_id di periode aktif
            $studentIds = DB::table('classroom_student')
                ->join('classrooms', 'classroom_student.classroom_id', '=', 'classrooms.id')
                ->where('classrooms.period_id', $period->id)
                ->pluck('classroom_student.student_id')
                ->unique();

            if ($studentIds->isEmpty()) {
                return back()->with('info', 'Tidak ada siswa di periode aktif untuk dihapus voter-nya.');
            }

            // Hapus voter yang terkait dengan siswa di periode aktif
            $deleted = Voter::where('voterable_type', Student::class)
                ->whereIn('voterable_id', $studentIds)
                ->delete();

            DB::commit();

            if ($deleted === 0) {
                return back()->with('info', 'Tidak ada voter yang dihapus, mungkin sudah kosong.');
            }

            return back()->with('success', "Berhasil menghapus {$deleted} voter dari periode aktif.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus voter: ' . $e->getMessage());
        }
    }
    public function importOrSyncTeacherVotersFromCurrentPeriod()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        DB::beginTransaction();

        try {

            // 🔹 Ambil SEMUA teacher id
            $teacherIds = Teacher::pluck('id');

            if ($teacherIds->isEmpty()) {
                return back()->with('error', 'Tidak ada data guru.');
            }

            // 🔹 Ambil voter teacher yang sudah ada di periode ini
            $existingVoters = Voter::where('period_id', $period->id)
                ->where('voterable_type', Teacher::class)
                ->pluck('voterable_id')
                ->toArray();

            // 🔹 Filter guru yang belum jadi voter
            $newVoters = $teacherIds->diff($existingVoters);

            $insertData = [];

            foreach ($newVoters as $teacherId) {
                $insertData[] = [
                    'voterable_id'   => $teacherId,
                    'voterable_type' => Teacher::class,
                    'period_id'      => $period->id,
                    'has_voted'      => false,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            if (!empty($insertData)) {
                Voter::insert($insertData);
            }

            DB::commit();

            if (empty($insertData)) {
                return back()->with('info', 'Semua guru sudah menjadi voter pada periode ini.');
            }

            return back()->with('success', count($insertData) . ' guru berhasil ditambahkan sebagai voter.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal sinkron voter guru: ' . $e->getMessage());
        }
    }
    public function exportVoters()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        // Data siswa
        $students = Voter::where('period_id', $period->id)
            ->whereHasMorph('voterable', [\App\Models\Student::class])
            ->with([
                'voterable' => function ($morphTo) {
                    $morphTo->morphWith([
                        \App\Models\Student::class => ['classrooms.class']
                    ]);
                }
            ])->get();

        // Data guru
        $teachers = Voter::where('period_id', $period->id)
            ->whereHasMorph('voterable', [\App\Models\Teacher::class])
            ->with('voterable')
            ->get();

        $pdf = Pdf::loadView('voters.export', compact('students', 'teachers', 'period'));
        return $pdf->download('voters_' . $period->name . '.pdf');
    }
    public function exportPdf()
    {
        // Ambil periode aktif
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        // ================= Guru =================
        $teachers = Voter::where('period_id', $period->id)
            ->where('voterable_type', \App\Models\Teacher::class)
            ->with('voterable')
            ->get();

        // ================= Siswa =================
        // Ambil siswa yang ada di classroom periode aktif
        $students = Voter::where('period_id', $period->id)
            ->where('voterable_type', \App\Models\Student::class)
            ->with([
                'voterable.classrooms' => function ($query) use ($period) {
                    $query->where('period_id', $period->id) // hanya kelas periode aktif
                        ->with('class'); // ambil relasi class
                }
            ])
            ->get();

        // Gabungkan data guru dan siswa ke variabel untuk blade
        $voters = [
            'teachers' => $teachers,
            'students' => $students
        ];

        // Generate PDF F4 portrait
        $pdf = PDF::loadView('voters.pdf', compact('voters', 'period'))
            ->setPaper('f4', 'portrait');

        return $pdf->download('voters_' . $period->name . '_' . date('Ymd_His') . '.pdf');
    }
}

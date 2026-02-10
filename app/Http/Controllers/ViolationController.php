<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\Period;
use App\Models\Student;
use App\Models\Violation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ViolationType;

class ViolationController extends Controller
{
    public function index( Request $request)
    {
        $activePeriod = Period::where('is_active', 1)->first();
        $search = $request->search;

        $violations = Violation::with(['student', 'violationType', 'period'])
            ->when($activePeriod, function ($query) use ($activePeriod) {
                $query->where('period_id', $activePeriod->id);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('student', function ($s) use ($search) {
                        $s->where('name', 'like', "%" . $search . "%");
                    })
                        ->orWhereHas('violationType', function ($t) use ($search) {
                            $t->where('name', 'like', "%" . $search . "%");
                        })
                        ->orWhere('description', 'like', "%" . $search . "%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);




        return view('violations.index', compact('violations', 'activePeriod'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $violationTypes = ViolationType::orderBy('name')->get();
        $periods = Period::where('is_active', 1)
            ->orderBy('academic_year', 'desc')
            ->get();


        return view('violations.create', compact('students', 'violationTypes', 'periods'));
    }
    public function show()
    {
        return view('violations.create-kolektif', [
            'students' => Student::all(),
            'violationTypes' => ViolationType::all(),
            'periods' => Period::where('is_active', 1)->get(),

        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'period_id' => 'required|exists:periods,id',
            'violation_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        Violation::create($request->all());

        return redirect()->route('violations.index')
            ->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function edit(Violation $violation)
    {
        $students = Student::orderBy('name')->get();
        $violationTypes = ViolationType::orderBy('name')->get();
        $periods = Period::orderBy('academic_year', 'desc')->get();

        return view('violations.edit', compact('violation', 'students', 'violationTypes', 'periods'));
    }

    public function update(Request $request, Violation $violation)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'period_id' => 'required|exists:periods,id',
            'violation_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $violation->update($request->all());

        return redirect()->route('violations.index')
            ->with('success', 'Data pelanggaran berhasil diperbarui.');
    }

    public function destroy(Violation $violation)
    {
        $violation->delete();

        return redirect()->route('violations.index')
            ->with('success', 'Data pelanggaran berhasil dihapus.');
    }
    // public function storeKolektif(Request $request)
    // {
    //     $request->validate([
    //         'violation_date' => 'required|date',
    //         'violation_type_id' => 'required',
    //         'period_id' => 'required',
    //         'students' => 'required|array',
    //     ]);

    //     foreach ($request->students as $student_id) {
    //         Violation::create([
    //             'violation_date' => $request->violation_date,
    //             'violation_type_id' => $request->violation_type_id,
    //             'period_id' => $request->period_id,
    //             'description' => $request->description,
    //             'student_id' => $student_id,   // <= WAJIB DITAMBAHKAN
    //         ]);
    //     }

    //     return redirect()->back()->with('success', 'Pelanggaran kolektif berhasil disimpan!');
    // }
    public function storeKolektif(Request $request)
    {
        $request->validate([
            'violation_date' => 'required|date',
            'violation_type_id' => 'required',
            'period_id' => 'required',
            'students' => 'required|array',
        ]);

        // Generate satu kode registrasi untuk seluruh kasus
        $kodeRegistrasi = $this->generateKodeRegistrasi();

        foreach ($request->students as $student_id) {

            Violation::create([
                'violation_date' => $request->violation_date,
                'violation_type_id' => $request->violation_type_id,
                'period_id' => $request->period_id,
                'description' => $request->description,
                'student_id' => $student_id,
                'kode_registrasi' => $kodeRegistrasi, // Dipakai sama untuk seluruh siswa
            ]);
        }

        return redirect()->back()->with('success', 'Pelanggaran kolektif berhasil disimpan!');
    }

    private function generateKodeRegistrasi()
    {
        do {
            $kode = 'REG-' . strtoupper(Str::random(6));
        } while (Violation::where('kode_registrasi', $kode)->exists());

        return $kode;
    }
    public function kolektifIndex()
    {
        $data = Violation::select('kode_registrasi')
            ->whereNotNull('kode_registrasi') // <-- filter null
            ->groupBy('kode_registrasi')
            ->orderBy('created_at', 'desc')
            ->get();


        return view('violations.kolektif_index', compact('data'));
    }
    public function cetakKolektif($kode)
    {
        $pelanggaran = Violation::with('student', 'violationType')
            ->where('kode_registrasi', $kode)
            ->get();

        $pdf = PDF::loadView('violations.pdf', [
            'kode' => $kode,
            'pelanggaran' => $pelanggaran
        ]);

        return $pdf->stream("Surat-Pelanggaran-Kolektif-$kode.pdf");
    }
    public function destroyKolektif($kode_registrasi)
    {
        // Ambil semua data pelanggaran dengan kode registrasi tersebut
        $violations = Violation::where('kode_registrasi', $kode_registrasi)->get();

        if ($violations->isEmpty()) {
            return redirect()->back()->with('error', 'Data pelanggaran tidak ditemukan.');
        }

        // Hapus seluruh data kolektif
        Violation::where('kode_registrasi', $kode_registrasi)->delete();

        return redirect()->back()->with('success', 'Pelanggaran kolektif berhasil dihapus.');
    }
    
}

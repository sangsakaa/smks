<?php

namespace App\Http\Controllers;

use Storage;
use App\Models\Student;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Models\ElectionPeriod;
use Illuminate\Routing\Controller;

class CandidateController extends Controller
{
    /**
     * Menampilkan semua kandidat
     */
    public function index()
    {
        $period = ElectionPeriod::where('is_active', true)->first();

        if (!$period) {
            return view('candidates.index', [
                'candidates' => collect(),
                'period' => null
            ]);
        }

        $candidates = Candidate::with('candidateable')
            ->where('election_period_id', $period->id)
            ->latest()
            ->get();

        return view('candidates.index', compact('candidates', 'period'));
    }


    /**
     * Form tambah kandidat
     */
    public function create()
    {
        $period = ElectionPeriod::where('is_active', true)->first();

        if (!$period) {
            return redirect()->route('candidates.index')
                ->with('error', 'Belum ada periode pemilihan yang aktif.');
        }

        // Ambil siswa yang BELUM jadi kandidat di periode ini
        $students = Student::whereDoesntHave('candidates', function ($q) use ($period) {
            $q->where('election_period_id', $period->id);
        })->orderBy('name')->get();

        return view('candidates.create', compact('students', 'period'));
    }


    /**
     * Simpan kandidat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'vision' => 'required|string',
            'mission' => 'required|string',
        ]);

        // Ambil periode aktif
        $period = ElectionPeriod::where('is_active', true)->first();

        if (!$period) {
            return back()->with('error', 'Tidak ada periode pemilihan yang aktif.');
        }

        Candidate::create([
            'election_period_id' => $period->id, // 🔥 INI YANG KURANG
            'candidateable_id' => $request->student_id,
            'candidateable_type' => Student::class,
            'vision' => $request->vision,
            'mission' => $request->mission,
        ]);

        return redirect()->route('candidates.index')
            ->with('success', 'Kandidat berhasil ditambahkan');
    }

    /**
     * Detail kandidat
     */
    public function show($id)
    {
        $candidate = Candidate::with('candidateable')->findOrFail($id);

        return view('candidates.show', compact('candidate'));
    }
    public function destroy(Candidate $candidate)
    {
        // Hapus foto jika ada
        if ($candidate->photo && Storage::exists('public/' . $candidate->photo)) {
            \Storage::delete('public/' . $candidate->photo);
        }

        $candidate->delete();

        return redirect()
            ->route('candidates.index')
            ->with('success', 'Kandidat berhasil dihapus.');
    }
}

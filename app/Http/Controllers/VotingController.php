<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Voter;
use App\Models\Period;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotingController extends Controller
{
    // Menampilkan halaman voting
    public function index()
    {
        $voterId = session('voter_id');
        $studentName = session('student_name');

        if (!$voterId) {
            return redirect()->route('scan.form');
        }

        $period = Period::where('is_active', true)->first();

        $voter = Voter::where('id', $voterId)
            ->where('period_id', $period->id)
            ->first();

        if (!$voter) {
            session()->forget(['voter_id', 'student_name']);
            return redirect()->route('scan.form');
        }

        $candidates = Candidate::with('candidateable')
            ->withCount('votes')
            ->get();

        $totalVoters   = Voter::where('period_id', $period->id)->count();
        $votedCount    = Voter::where('period_id', $period->id)->where('has_voted', true)->count();
        $notVotedCount = $totalVoters - $votedCount;

        return view('voting.index', compact(
            'voter',
            'candidates',
            'studentName',
            'totalVoters',
            'votedCount',
            'notVotedCount'
        ));
    }



    // Proses voting
    public function vote(Request $request)
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return redirect()->route('scan.form')
                ->with('error', 'Tidak ada periode aktif.');
        }

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id'
        ]);

        DB::beginTransaction();

        try {

            $voter = Voter::where('id', session('voter_id'))
                ->where('period_id', $period->id)
                ->lockForUpdate() // 🔥 ANTI DOUBLE CLICK
                ->first();

            if (!$voter) {
                throw new \Exception('Voter tidak valid');
            }

            if ($voter->has_voted || Vote::where('voter_id', $voter->id)->exists()) {
                throw new \Exception('Sudah voting');
            }

            Vote::create([
                'voter_id'     => $voter->id,
                'candidate_id' => $request->candidate_id
            ]);

            $voter->update(['has_voted' => true]);

            DB::commit();

            session()->forget(['voter_id', 'student_name']);

            return redirect()->route('scan.form')
                ->with('success', 'Voting berhasil!');
        } catch (\Exception $e) {

            DB::rollBack();

            session()->forget(['voter_id', 'student_name']);

            return redirect()->route('scan.form')
                ->with('error', 'Anda sudah voting pada periode ini.');
        }
    }




    // Form scan barcode
    public function scanForm()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return view('voting.scan')->with('error', 'Tidak ada periode aktif.');
        }

        $totalVoters = Voter::where('period_id', $period->id)->count();

        $votedCount = Voter::where('period_id', $period->id)
            ->where('has_voted', true)
            ->count();

        $notVotedCount = Voter::where('period_id', $period->id)
            ->where('has_voted', false)
            ->count();

        return view('voting.scan', compact(
            'totalVoters',
            'votedCount',
            'notVotedCount'
        ));
    }


    // Login scanner
    public function scanLogin(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string'
        ]);

        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return redirect()->route('scan.form')
                ->with('error', 'Tidak ada periode voting aktif.');
        }

        $barcode = trim($request->barcode);

        /*
    |--------------------------------------------------------------------------
    | 🔍 DETEKSI PEMILIK BARCODE (STUDENT / TEACHER)
    |--------------------------------------------------------------------------
    */

        $voterable = Student::where('barcode', $barcode)->first();

        if (!$voterable) {
            $voterable = Teacher::where('barcode', $barcode)->first();
        }

        if (!$voterable) {
            return redirect()->route('scan.form')
                ->with('error', 'Barcode tidak dikenali');
        }

        /*
    |--------------------------------------------------------------------------
    | 🔥 AMBIL VOTER SESUAI PERIODE AKTIF
    |--------------------------------------------------------------------------
    */

        $voter = Voter::where('voterable_id', $voterable->id)
            ->where('voterable_type', get_class($voterable))
            ->where('period_id', $period->id)
            ->first();

        if (!$voter) {
            return redirect()->route('scan.form')
                ->with('error', 'Anda tidak terdaftar sebagai pemilih di periode ini');
        }

        /*
    |--------------------------------------------------------------------------
    | CEK SUDAH VOTING
    |--------------------------------------------------------------------------
    */

        if ($voter->has_voted || Vote::where('voter_id', $voter->id)->exists()) {
            return redirect()->route('scan.form')
                ->with('error', 'Anda sudah melakukan voting pada periode ini');
        }

        /*
    |--------------------------------------------------------------------------
    | SIMPAN SESSION (DINAMIS)
    |--------------------------------------------------------------------------
    */

        session([
            'voter_id'   => $voter->id,
            'voter_name' => $voterable->name,
            'voter_type' => class_basename($voterable) // Student / Teacher
        ]);

        return redirect()->route('vote.index');
    }
}

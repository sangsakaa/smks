<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Period;
use App\Models\Candidate;

class VotingResultController extends Controller
{
    public function index()
    {
        $period = Period::where('is_active', true)->first();

        if (!$period) {
            return view('voting_results.index')->with('error', 'Tidak ada periode aktif.');
        }

        $votes = Vote::with(['voter.voterable', 'candidate.candidateable'])
            ->whereHas('voter', fn($q) => $q->where('period_id', $period->id))
            ->latest()
            ->get();

        // 🔥 DATA GRAFIK
        $candidates = Candidate::with('candidateable')
            ->withCount(['votes' => function ($q) use ($period) {
                $q->whereHas('voter', fn($qq) => $qq->where('period_id', $period->id));
            }])->get();

        $totalVotes = $candidates->sum('votes_count');

        return view('voting_results.index', compact(
            'votes',
            'candidates',
            'totalVotes',
            'period'
        ));
    }




    public function destroy($id)
    {
        $vote = \App\Models\Vote::with('voter')->findOrFail($id);

        // Reset status voting
        if ($vote->voter) {
            $vote->voter->update([
                'has_voted' => 0
            ]);
        }

        // Hapus vote
        $vote->delete();

        return redirect()->route('voting_results.index')
            ->with('success', 'Vote dibatalkan & status pemilih dikembalikan.');
    }
}

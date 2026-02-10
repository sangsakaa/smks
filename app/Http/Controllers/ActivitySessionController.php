<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivitySession;
use Illuminate\Http\Request;

class ActivitySessionController extends Controller
{
    /**
     * Menampilkan daftar sesi berdasarkan activity
     */
    public function index()
    {
        $activities = Activity::all();
        $sessions = ActivitySession::with('activity')
            ->orderBy('date', 'desc')
            ->get();

        return view('activity-sessions.index', compact('sessions', 'activities'));
    }
    public function create()
    {
        $activities = Activity::all();
        return view('activity-sessions.create', compact('activities'));
    }

    public function store(Request $request)
    {
        // dd($request->all());

        
        $validated = $request->validate([
            'activity_id'  => 'required|exists:activities,id',
            'session_name' => 'required|string|max:255',
            'date'         => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required|after:start_time',
        ]);

        ActivitySession::create($validated);

        return back()->with('success', 'Session berhasil ditambahkan');
    }
 
    /**
     * Form edit sesi
     */
    public function edit(ActivitySession $activitySession)
    {
        return view('activity-sessions.edit', compact('activitySession'));
    }

    /**
     * Update sesi
     */
    public function update(Request $request, ActivitySession $activitySession)
    {
        $request->validate([
            'session_name' => 'required|string|max:255',
            'date'         => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required|after:start_time',
        ]);

        $activitySession->update($request->all());

        return redirect()
            ->route('activities.show', $activitySession->activity_id)
            ->with('success', 'Session berhasil diperbarui');
    }

    /**
     * Hapus sesi
     */
    public function destroy(ActivitySession $activitySession)
    {
        $activitySession->delete();

        return back()->with('success', 'Session berhasil dihapus');
    }
}

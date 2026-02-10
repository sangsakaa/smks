<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::withCount('sessions')->latest()->get();
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Activity::create($request->all());

        return redirect()->route('activities.index')
            ->with('success', 'Activity berhasil ditambahkan');
    }

    public function show(Activity $activity)
    {
        
        $activity->load('sessions'); // biar eager loading
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $activity->update($request->all());

        return redirect()->route('activities.index')
            ->with('success', 'Activity berhasil diperbarui');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return back()->with('success', 'Activity berhasil dihapus');
    }
    public function toggle(Activity $activity)
    {
        DB::transaction(function () use ($activity) {

            // Nonaktifkan semua activity
            Activity::where('is_active', true)->update([
                'is_active' => false,
            ]);

            // Aktifkan activity yang dipilih
            $activity->update([
                'is_active' => true,
            ]);
        });

        return back()->with('success', 'Activity berhasil diaktifkan');
    }
}

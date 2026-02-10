<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\Major;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $curriculums = Curriculum::with('major')->paginate(10);

        return view('curriculums.index', compact('curriculums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $majors = Major::all();
        return view('curriculums.create', compact('majors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'major_id' => 'nullable|exists:majors,id',
            'name' => 'required|string|max:255',
            'version' => 'nullable|string|max:255',
            'start_year' => 'nullable|digits:4|integer',
            'end_year' => 'nullable|digits:4|integer',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Curriculum::create($request->all());

        return redirect()->route('curriculums.index')
            ->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Curriculum $curriculum)
    {
        $curriculum->load(['curriculumSubjects.subject']);

        return view('curriculums.show', compact('curriculum'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curriculum $curriculum)
    {
        $majors = Major::all();
        return view('curriculums.edit', compact('curriculum', 'majors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curriculum $curriculum)
    {
        $request->validate([
            'major_id' => 'nullable|exists:majors,id',
            'name' => 'required|string|max:255',
            'version' => 'nullable|string|max:255',
            'start_year' => 'nullable|digits:4|integer',
            'end_year' => 'nullable|digits:4|integer',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $curriculum->update($request->all());

        return redirect()->route('curriculums.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curriculum $curriculum)
    {
        $curriculum->delete();

        return redirect()->route('curriculums.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }
}

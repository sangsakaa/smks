<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Curriculum;
use Illuminate\Http\Request;
use App\Models\CurriculumSubject;
use Illuminate\Support\Facades\DB;

class CurriculumSubjectController extends Controller
{
    // INDEX
    public function index()
    {
        $items = CurriculumSubject::with(['curriculum', 'subject'])
            ->orderBy('curriculum_id')
            ->paginate(10);

        return view('curriculum_subject.index', compact('items'));
    }

    // CREATE
    public function create()
    {
        $curriculums = Curriculum::all();
        $subjects = Subject::all();

        return view('curriculum_subject.create', compact('curriculums', 'subjects'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'nullable|integer',
            'semester' => 'nullable',
            'hours_per_week' => 'nullable|integer',
            'semester_credit' => 'nullable|integer',
            'is_compulsory' => 'boolean',
        ]);

        CurriculumSubject::create($request->all());

        return redirect()->route('curriculum-subject.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // SHOW
    public function show($id)
    {
        $item = CurriculumSubject::with(['curriculum', 'subject'])->findOrFail($id);

        return view('curriculum_subject.show', compact('item'));
    }

    // EDIT
    public function edit($id)
    {
        $curriculumSubject = CurriculumSubject::findOrFail($id);
        $curriculums = Curriculum::all();
        $subjects = Subject::all();

        return view('curriculum_subject.edit', compact('curriculumSubject', 'curriculums', 'subjects'));
    }


    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $item = CurriculumSubject::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('curriculum-subject.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    // DESTROY
    public function destroy($id)
    {
        $item = CurriculumSubject::findOrFail($id);
        $item->delete();

        return redirect()->route('curriculum-subject.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function storeCollective(Request $request)
    {
        $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'items' => 'required|array|min:1',
            'items.*.subject_id' => 'required|exists:subjects,id',
            'items.*.grade_level' => 'required|in:10,11,12',
            'items.*.semester' => 'required|in:1,2',
            'items.*.hours_per_week' => 'nullable|integer|min:0',
            'items.*.semester_credit' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {

            foreach ($request->items as $item) {

                $exists = CurriculumSubject::where([
                    'curriculum_id' => $request->curriculum_id,
                    'subject_id'    => $item['subject_id'],
                    'grade_level'   => $item['grade_level'],
                    'semester'      => $item['semester'],
                ])->exists();

                // ✅ jika sudah ada → skip
                if ($exists) {
                    continue;
                }

                CurriculumSubject::create([
                    'curriculum_id'   => $request->curriculum_id,
                    'subject_id'      => $item['subject_id'],
                    'grade_level'     => $item['grade_level'],
                    'semester'        => $item['semester'],
                    'hours_per_week'  => $item['hours_per_week'] ?? 0,
                    'semester_credit' => $item['semester_credit'] ?? 0,
                    'is_compulsory'   => 1,
                    'notes'           => null,
                ]);
            }
        });

        return redirect()
            ->route('curriculum-subject.index')
            ->with('success', 'Data kolektif berhasil disimpan (duplikat dilewati).');
    }
    public function createCollective()
    {
        $curriculums = Curriculum::all();
        $subjects = Subject::all();

        return view('curriculum_subject.create_collective',compact('curriculums','subjects')); ;
    }
    
}

<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Major;
use App\Models\Period;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ScheduleController extends Controller
{
    public function index()
    {
        $activePeriod = Period::where('is_active', 1)->first();
        $major = Major::first(); // Ambil salah satu major untuk contoh
        

        $schedules = Schedule::with(['classroom', 'subject', 'period'])
            ->when($activePeriod, function ($query) use ($activePeriod) {
                $query->where('period_id', $activePeriod->id);
            })
            ->paginate(5);

        return view('schedules.index', compact('schedules', 'major', 'activePeriod'));
    }

    public function create()
    {
        $activePeriod = Period::where('is_active', 1)->first();

        $classrooms = Classroom::with(['class.major'])
            ->where('period_id', $activePeriod->id)
            ->get();
        $subjects = Subject::all();
        $periods = Period::where('is_active', 1)->first();
        return view('schedules.create', compact('classrooms', 'subjects', 'periods'));
    }
    public function store(Request $request)
    {
        $activePeriod = Period::where('is_active', 1)->firstOrFail();

        $validated = $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id'   => 'required|exists:subjects,id',
            'day'          => 'required|string',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'required|date_format:H:i|after:start_time',
        ]);

        // ⏱ Validasi durasi minimal 15 menit (SERVER SIDE)
        $start = Carbon::createFromFormat('H:i', $validated['start_time']);
        $end   = Carbon::createFromFormat('H:i', $validated['end_time']);

        if ($start->diffInMinutes($end) < 15
        ) {
            return back()
                ->withErrors(['end_time' => 'Durasi minimal 15 menit'])
                ->withInput();
        }

        // 🚫 CEK JADWAL BENTROK (kelas yang sama, hari sama, waktu overlap)
        $conflict = Schedule::where('classroom_id', $validated['classroom_id'])
            ->where('day', $validated['day'])
            ->where('period_id', $activePeriod->id)
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q2) use ($validated) {
                        $q2->where('start_time', '<=', $validated['start_time'])
                            ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['start_time' => 'Jadwal bentrok dengan pelajaran lain di kelas ini'])
                ->withInput();
        }

        // ✅ Simpan aman (tidak pakai $request->all())
        Schedule::create([
            'classroom_id' => $validated['classroom_id'],
            'subject_id'   => $validated['subject_id'],
            'period_id'    => $activePeriod->id,
            'day'          => $validated['day'],
            'start_time'   => $validated['start_time'],
            'end_time'     => $validated['end_time'],
        ]);

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dibuat.');
    }




    public function show(Schedule $schedule)
    {
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        return view('schedules.edit', [
            'schedule' => $schedule,
            'classes' => Classes::all(),
            'subjects' => Subject::all(),
            'periods' => Period::all()
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'class_id' => 'required',
            'subject_id' => 'required',
            'period_id' => 'required',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $schedule->update($request->all());

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }
    public function pdf()
    {
        $activePeriod = Period::where('is_active', 1)->firstOrFail();

        // 📌 Ambil jadwal periode aktif saja
        $schedules = Schedule::with([
            'classroom.class.major',
            'subject'
        ])
            ->where('period_id', $activePeriod->id)
            ->orderBy('day')
            ->orderBy('classroom_id')
            ->orderBy('start_time')
            ->get();

        // 📅 Urutan hari
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        // 🏫 Ambil kelas HANYA periode aktif
        $classrooms = Classroom::with('class.major')
            ->where('period_id', $activePeriod->id)
            ->orderBy('class_id')
            ->orderBy('classroom')
            ->get();

        // Header kolom tabel
        $classOrder = $classrooms->map(function ($c) {
            return [
                'id'    => $c->id,
                'label' => $c->class->name . ' ' . $c->classroom . ' ' . $c->class->major->code,
            ];
        });

        // 🧠 GROUP DATA: hari → classroom_id
        $grouped = [];

        foreach ($days as $day) {
            foreach ($classOrder as $cls) {
                $grouped[$day][$cls['id']] = $schedules
                    ->where('day', $day)
                    ->where('classroom_id', $cls['id'])
                    ->values();
            }
        }

        $pdf = Pdf::loadView('schedules.pdf', [
            'days'         => $days,
            'classes'      => $classOrder,
            'grouped'      => $grouped,
            'activePeriod' => $activePeriod
        ])->setPaper('F4', 'landscape');

        return $pdf->stream('jadwal_' . $activePeriod->name . '.pdf');
    }
    
}

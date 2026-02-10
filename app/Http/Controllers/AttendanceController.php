<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Zxing\QrReader;
use App\Models\Period;
use App\Models\Student;
use App\Models\Activity;
use App\Models\Classroom;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Models\ActivitySession;
use App\Models\ClassroomStudent;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    private function presensiHariIni($date, $sessionId)
    {
        return Attendance::with('student')
            ->whereDate('date', $date)
            ->where('activity_session_id', $sessionId)
            ->latest()
            ->get();
    }

    public function scan(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        try {
            $today  = now()->toDateString();
            $now    = now();
            $minCheckoutMinutes = 30;

            // ================= ACTIVITY AKTIF =================
            $activeActivity = Activity::where('is_active', true)->first();
            if (!$activeActivity) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak ada activity aktif'
                ]);
            }

            // ================= SESSION AKTIF =================
            $activeSession = ActivitySession::where('activity_id', $activeActivity->id)
                ->latest('id')
                ->first();

            if (!$activeSession) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Session activity belum dibuat'
                ]);
            }

            // ================= STUDENT =================
            $student = Student::where('barcode', $request->barcode)->first();
            if (!$student) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Student tidak ditemukan'
                ]);
            }

            // ================= ATTENDANCE =================
            $attendance = Attendance::where([
                'student_id'          => $student->id,
                'activity_session_id' => $activeSession->id,
                'schedule_id'         => 1,
            ])
                ->whereDate('date', $today)
                ->first();

            // ================= CHECK-IN =================
            if (!$attendance) {

                Attendance::create([
                    'student_id'          => $student->id,
                    'activity_session_id' => $activeSession->id,
                    'schedule_id'         => 1,
                    'date'                => $today,
                    'check_in_time'       => $now->format('H:i:s'),
                    'status'              => 'hadir',
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Check-in berhasil'
                ]);
            }

            // ================= CHECK-OUT =================
            if ($attendance->check_in_time && !$attendance->check_out_time) {

                $checkInTime = Carbon::parse("{$attendance->date} {$attendance->check_in_time}");

                if ($checkInTime->diffInMinutes($now) < $minCheckoutMinutes) {
                    return response()->json([
                        'status' => 'warning',
                        'message' => "Check-out minimal {$minCheckoutMinutes} menit setelah check-in"
                    ]);
                }

                $attendance->update([
                    'check_out_time' => $now->format('H:i:s'),
                ]);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Check-out berhasil'
                ]);
            }

            // ================= SUDAH LENGKAP =================
            return response()->json([
                'status' => 'warning',
                'message' => 'Student sudah menyelesaikan presensi'
            ]);
        } catch (\Throwable $e) {

            Log::error('ATTENDANCE SCAN FAILED', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'System error, silakan coba lagi'
            ]);
        }
    }



    public function index()
    {
        // ================= PERIODE AKTIF =================
        $activePeriod = Period::where('is_active', 1)->first();

        // ================= SISWA DI PERIODE AKTIF =================
        $classrooms = ClassroomStudent::with(['student', 'classroom.class'])
            ->whereHas('classroom', function ($q) use ($activePeriod) {
                $q->where('period_id', $activePeriod->id);
            })
            ->get();

        // ================= SESSION AKTIF =================
        $activeActivity = Activity::where('is_active', 1)->first();

        $activeSessionId = ActivitySession::where('activity_id', $activeActivity?->id)
            ->value('id');

        // ================= PRESENSI SESUAI SESSION =================
        $presensi = Attendance::with(['student', 'activitySession.activity', 'schedule'])
            ->whereDate('date', Carbon::today())
            ->where('activity_session_id', $activeSessionId)
            ->get()
            ->keyBy('student_id');

        // ================= DASHBOARD TOTAL =================
        $totalSiswa = $classrooms->count();
        $hadir = $presensi->where('status', 'hadir')->count();
        $izin  = $presensi->where('status', 'izin')->count();
        $sakit = $presensi->where('status', 'sakit')->count();
        $alpa  = $totalSiswa - $presensi->count();

        $persentaseHadir = $totalSiswa > 0
            ? round(($hadir / $totalSiswa) * 100)
            : 0;

        // ================= REKAP PER KELAS =================
        $rekapKelas = $classrooms
            ->groupBy(fn($cs) => $cs->classroom->class->name . ' ' . $cs->classroom->classroom)
            ->map(function ($items, $namaKelas) use ($presensi) {

                $total = $items->count();
                $hadir = $izin = $sakit = $alpa = 0;

                foreach ($items as $cs) {
                    $attendance = $presensi->get($cs->student_id);

                    if (!$attendance) {
                        $alpa++;
                    } else {
                        match ($attendance->status) {
                            'hadir' => $hadir++,
                            'izin'  => $izin++,
                            'sakit' => $sakit++,
                            default => $alpa++,
                        };
                    }
                }

                return compact('namaKelas', 'total', 'hadir', 'izin', 'sakit', 'alpa');
            });

        return view('attendance.harian', compact(
            'classrooms',
            'presensi',
            'totalSiswa',
            'hadir',
            'izin',
            'sakit',
            'alpa',
            'persentaseHadir',
            'rekapKelas',
            'activeActivity'
        ));
    }
        
    public function setStatus(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'status'     => 'required|in:hadir,izin,sakit,alpa'
        ]);

        // 🔹 Ambil activity yang sedang aktif
        $activeActivity = Activity::where('is_active', 1)->first();

        // 🔹 Ambil session dari activity aktif
        $activitySessionId = null;
        if ($activeActivity) {
            $activitySessionId = ActivitySession::where('activity_id', $activeActivity->id)->value('id');
        }

        Attendance::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'date'       => Carbon::today(),
            ],
            [
                'schedule_id'         => 1,
                'activity_session_id' => $activitySessionId,
                'status'              => $request->status,
                'check_in_time'       => $request->status === 'hadir' ? now()->format('H:i:s') : null,
                'check_out_time'      => $request->status === 'hadir' ? now()->addHours(1)->format('H:i:s') : null,
            ]
        );

        return back()->with('success', 'Status presensi diperbarui');
    }



    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->back()->with('success', 'Data presensi berhasil dihapus.');
    }
}

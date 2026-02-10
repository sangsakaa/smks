<?php

namespace App\Http\Controllers;


use Carbon\Carbon;
use App\Models\Student;
use App\Models\Activity;
use App\Models\ActivitySession;
use App\Models\StudentPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentPermissionController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $permissions = StudentPermission::with('student')
            ->whereDate('date', $today)
            ->latest('out_time')
            ->paginate(10);

        return view('permissions.scan', compact('permissions'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
            'reason'  => 'nullable|string|max:255'
        ]);

        try {
            $today = now()->toDateString();
            $now   = now();

            $student = Student::where('barcode', $request->barcode)->first();
            if (!$student) {
                return response()->json(['status' => 'error', 'message' => 'Student tidak ditemukan']);
            }

            // 🔒 COOLDOWN BACKEND (5 detik)
            $last = StudentPermission::where('student_id', $student->id)
                ->latest()->first();

            if ($last && Carbon::parse($last->updated_at)->diffInSeconds($now) < 5) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tunggu 5 detik sebelum scan lagi'
                ]);
            }

            $activity = Activity::where('is_active', true)->first();
            if (!$activity) {
                return response()->json(['status' => 'error', 'message' => 'Tidak ada activity aktif']);
            }

            $session = ActivitySession::where('activity_id', $activity->id)->latest()->first();

            // Cek izin keluar yang belum kembali
            $permission = StudentPermission::where('student_id', $student->id)
                ->whereDate('date', $today)
                ->where('status', 'out')
                ->whereNull('back_time')
                ->first();

            // ================= KELUAR =================
            if (!$permission) {
                StudentPermission::create([
                    'student_id'          => $student->id,
                    'activity_session_id' => $session->id,
                    'date'                => $today,
                    'out_time'            => $now->format('H:i:s'),
                    'reason'              => $request->reason ?? 'Izin keluar kelas',
                    'status'              => 'out',
                ]);

                return response()->json(['status' => 'success', 'message' => 'Izin keluar dicatat']);
            }

            // ================= KEMBALI =================
            $permission->update([
                'back_time' => $now->format('H:i:s'),
                'status'    => 'done'
            ]);

            return response()->json(['status' => 'success', 'message' => 'Siswa sudah kembali']);
        } catch (\Throwable $e) {
            Log::error('SCAN ERROR', ['msg' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'System error']);
        }
    }
    public function destroy($id)
    {
        $data = StudentPermission::findOrFail($id);
        $data->delete();

        return redirect()->back()->with('success', 'Data izin berhasil dihapus');
    }
}

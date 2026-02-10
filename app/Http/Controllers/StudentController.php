<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\Classes;
use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // public function index()
    // {
    //     $students = Student::with('class')->latest()->paginate(10);
    //     return view('students.index', compact('students'));
    // }
    public function index()
    {
        $activePeriod = Period::where('is_active', 1)->first();

        $students = Student::with(['class', 'violations.violationType'])
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                    // Jika ada kolom barcode, tambahkan:
                    // ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->appends(['search' => request('search')]); // menjaga search tetap ada di pagination

        // Hitung total poin dan tentukan status tiap siswa
        foreach ($students as $student) {
            $totalPoints = $student->violations->sum(function ($violation) {
                return $violation->violationType->score_weight ?? 0;
            });

            $student->total_points = $totalPoints;

            // Tentukan status berdasarkan poin
            if ($totalPoints == 0) {
                $student->status = 'Baik';
            } elseif ($totalPoints <= 50) {
                $student->status = 'Perlu Pembinaan';
            } elseif ($totalPoints <= 100) {
                $student->status = 'Melanggar Sedang';
            } else {
                $student->status = 'Melanggar Berat';
            }
        }

        return view('students.index', compact('students', 'activePeriod'));
    }

    


    public function show(Student $student)
    {
        $violations = $student->violations()->with('violationType')->get();
        return view('students.show', compact('student'));
    }

    public function create()
    {
        $classes = Classes::with('major')->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|unique:students',
            // 'class_id' => 'required|exists:class_rooms,id',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = Classes::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|unique:students,nis,' . $student->id,
            // 'class_id' => 'required|exists:class_rooms,id',
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
    public function exportPdf(Student $student)
    {
        $pdf = Pdf::loadView('students.pdf', compact('student'));
        return $pdf->stream('Detail_Siswa_' . $student->name . '.pdf');
    }
    public function kartuAkses(Student $student)
    {
        $pdf = Pdf::loadView('students.kartu-akses', [
            'student' => $student
        ])->setPaper('a4', 'portrait');

        return $pdf->stream(
            'Kartu_Akses_' . str_replace(' ', '_', $student->name) . '.pdf'
        );
    }
    public function printWarning(Student $student)
    {
        $points = $student->violations->sum(fn($v) => $v->violationType->score_weight ?? 0);

        if ($points >= 100) {
            $view = 'letters.sp3';
        } elseif ($points >= 70) {
            $view = 'letters.sp2';
        } elseif ($points >= 50) {
            $view = 'letters.sp1';
        } else {
            return back()->with('error', 'Belum mencapai batas poin untuk surat peringatan.');
        }

        $pdf = Pdf::loadView($view, compact('student', 'points'));
        return $pdf->stream("Surat_Pemanggilan_{$student->name}.pdf");
    }
    public function createBarcodeImage(Student $student): string
    {
        // Validasi NIS
        if (empty($student->nis)) {
            throw new \Exception('NIS siswa belum tersedia');
        }

        // ===== DATA QR (HANYA NIS) =====
        $qrData = trim((string) $student->nis);

        // ===== PATH FILE =====
        $directory = 'students/qr';
        $fileName  = 'student_' . $student->nis . '.png';
        $path      = $directory . '/' . $fileName;

        // Pastikan folder ada
        Storage::disk('public')->makeDirectory($directory);

        // Hapus file lama jika ada
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        // ===== GENERATE QR CODE =====
        $qrImage = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrData);

        // ===== SIMPAN FILE QR =====
        Storage::disk('public')->put($path, $qrImage);

        // ===== SIMPAN KE DATABASE (HANYA NIS) =====
        $student->update([
            'barcode' => $student->nis, // TANPA .png
        ]);

        return $path;
    }



    public function generateQr(Student $student)
    {
        // Jika barcode ADA & file-nya masih ada
        if (
            !empty($student->barcode) &&
            Storage::disk('public')->exists($student->barcode)
        ) {
            return back()->with('warning', 'QR Code sudah ada');
        }

        // Generate ulang QR
        $this->createBarcodeImage($student);

        return back()->with('success', 'QR Code berhasil dibuat');
    }

    public function generateQrAll()
    {
        $students = Student::whereNotNull('nis')->get();

        $generated = 0;
        $skipped   = 0;

        foreach ($students as $student) {

            // Path file sesuai method createBarcodeImage
            $directory = 'students/qr';
            $fileName  = 'student_' . $student->nis . '.png';
            $path      = $directory . '/' . $fileName;

            // Jika QR sudah ada → skip
            if (
                !empty($student->barcode) &&
                Storage::disk('public')->exists($path)
            ) {
                $skipped++;
                continue;
            }

            // Generate QR
            $this->createBarcodeImage($student);
            $generated++;
        }

        return back()->with(
            'success',
            "QR Code selesai diproses. 
        Dibuat: {$generated}, 
        Dilewati: {$skipped}"
        );
    }
}

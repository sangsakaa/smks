<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50',
            'gender' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        Teacher::create($request->all());

        return redirect()->route('teachers.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }
    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }


    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $teacher->update($request->all());

        return redirect()->route('teachers.index')->with('success', 'Data guru diperbarui');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return back()->with('success', 'Data guru dihapus');
    }
    public function generateNip()
    {
        // Ambil NIP terakhir
        $lastNip = \App\Models\Teacher::whereNotNull('nip')
            ->where('nip', 'like', '2026%')
            ->orderByDesc('nip')
            ->value('nip');

        $lastNumber = $lastNip ? (int) substr($lastNip, 4) : 0;

        // Ambil guru tanpa NIP
        $teachersWithoutNip = \App\Models\Teacher::whereNull('nip')->get();

        foreach ($teachersWithoutNip as $teacher) {
            $lastNumber++;
            $teacher->update([
                'nip' => '2026' . str_pad($lastNumber, 4, '0', STR_PAD_LEFT),
            ]);
        }

        return back()->with('success', 'NIP guru berhasil digenerate.');
    }
    
    public function createBarcodeImage(Teacher $teacher): string
    {
        // Validasi NIP
        if (empty($teacher->nip)) {
            throw new \Exception('NIP guru belum tersedia');
        }

        // ===== DATA QR (HANYA NIP) =====
        $qrData = trim((string) $teacher->nip);

        // ===== PATH FILE =====
        $directory = 'teachers/qr';
        $fileName  = 'teacher_' . $teacher->nip . '.png';
        $path      = $directory . '/' . $fileName;

        // Pastikan folder ada
        Storage::disk('public')->makeDirectory($directory);

        // Hapus lama
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        // ===== GENERATE QR =====
        $qrImage = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrData);

        // Simpan file
        Storage::disk('public')->put($path, $qrImage);

        // Simpan ke DB
        $teacher->update([
            'barcode' => $teacher->nip,
        ]);

        return $path;
    }
    public function generateBarcode(Teacher $teacher)
    {
        try {
            $this->createBarcodeImage($teacher);
            return back()->with('success', 'QR Code guru berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    

    public function generateBarcodeBulk()
    {
        $teachers = Teacher::whereNotNull('nip')
            ->where(function ($q) {
                $q->whereNull('barcode')
                    ->orWhere('barcode', '');
            })
            ->get();

        if ($teachers->isEmpty()) {
            return back()->with('info', 'Semua guru sudah memiliki QR Code.');
        }

        $directory = 'teachers/qr';
        Storage::disk('public')->makeDirectory($directory);

        $success = 0;

        foreach ($teachers as $teacher) {
            try {

                $qrData   = trim((string) $teacher->nip);
                $fileName = 'teacher_' . $teacher->nip . '.png';
                $path     = $directory . '/' . $fileName;

                // hapus lama kalau ada
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                $qrImage = QrCode::format('png')
                    ->size(300)
                    ->margin(2)
                    ->errorCorrection('H')
                    ->generate($qrData);

                Storage::disk('public')->put($path, $qrImage);

                $teacher->update([
                    'barcode' => $teacher->nip,
                ]);

                $success++;
            } catch (\Exception $e) {
                continue; // lanjut guru berikutnya
            }
        }

        return back()->with('success', "Berhasil generate QR untuk {$success} guru.");
        
    }
    public function downloadCard(Teacher $teacher)
    {
        if (!$teacher->barcode) {
            return back()->with('error', 'QR Code belum dibuat.');
        }

        $pdf = Pdf::loadView('teachers.card', compact('teacher'))
            ->setPaper([0, 0, 242, 153], 'landscape'); // ukuran ID card

        return $pdf->download('Kartu_Akses_' . $teacher->name . '.pdf');
    }
    public function downloadAllCards()
    {
        $teachers = Teacher::whereNotNull('barcode')->get();

        if ($teachers->isEmpty()) {
            return back()->with('error', 'Belum ada guru yang memiliki QR Code.');
        }

        $pdf = Pdf::loadView('teachers.cards-bulk', compact('teachers'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Kartu_Akses_Guru_Kolektif.pdf');
    }
    
}

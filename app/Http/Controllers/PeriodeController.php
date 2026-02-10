<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periods = Period::orderBy('academic_year', 'desc')->get();
        return view('periods.index', compact('periods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('periods.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'academic_year' => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        Period::create([
            'semester' => $request->semester,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()->route('periods.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Period $period)
    {
        return view('periods.show', compact('period'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Period $period)
    {
        return view('periods.edit', compact('period'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Period $period)
    {
        $request->validate([
            'semester' => 'required|in:Ganjil,Genap',
            'academic_year' => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        $period->update([
            'semester' => $request->semester,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()->route('periods.index')->with('success', 'Periode berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Period $period)
    {
        $period->delete();

        return redirect()->route('periods.index')->with('success', 'Periode berhasil dihapus.');
    }
    // public function setActive($id)
    // {
    //     DB::transaction(function () use ($id) {
    //         // Nonaktifkan semua periode
    //         \App\Models\Period::where('is_active', 1)->update(['is_active' => 0]);

    //         // Aktifkan periode yang dipilih
    //         \App\Models\Period::where('id', $id)->update(['is_active' => 1]);
    //     });

    //     return redirect()->route('periods.index')
    //         ->with('success', 'Periode berhasil diaktifkan.');
    // }
    public function setActive()
    {
        request()->validate([
            'period_id' => 'required|exists:periods,id'
        ]);

        // Nonaktifkan semua
        Period::query()->update(['is_active' => false]);

        // Aktifkan yang dipilih
        Period::where('id', request('period_id'))->update(['is_active' => true]);

        return back()->with('success', 'Periode berhasil diganti');
    }
}

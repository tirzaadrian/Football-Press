<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klub;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class KlubController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $klubs = Klub::orderBy('nama_klub')->get();
        return view('admin.klubs.index', compact('klubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.klubs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_klub' => 'required|string|max:255',
            'negara' => 'required|string|max:100',
            'liga' => 'required|string|max:100',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload logo
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('CLUB'), $logoName);
        }

        Klub::create([
            'nama_klub' => $request->nama_klub,
            'negara' => $request->negara,
            'liga' => $request->liga,
            'logo' => $logoName,
        ]);

        return redirect()->route('admin.klubs.index')
            ->with('success', 'Data klub berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Klub $klub)
    {
        return view('admin.klubs.show', compact('klub'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Klub $klub)
    {
        return view('admin.klubs.edit', compact('klub'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Klub $klub)
    {
        $request->validate([
            'nama_klub' => 'required|string|max:255',
            'negara' => 'required|string|max:100',
            'liga' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'nama_klub' => $request->nama_klub,
            'negara' => $request->negara,
            'liga' => $request->liga,
        ];

        // Jika ada upload logo baru
        if ($request->hasFile('logo')) {
            // Hapus logo lama
            $oldLogo = public_path('CLUB/' . $klub->logo);
            if (File::exists($oldLogo)) {
                File::delete($oldLogo);
            }

            // Upload logo baru
            $logo = $request->file('logo');
            $logoName = time() . '_' . $logo->getClientOriginalName();
            $logo->move(public_path('CLUB'), $logoName);
            $data['logo'] = $logoName;
        }

        $klub->update($data);

        return redirect()->route('admin.klubs.index')
            ->with('success', 'Data klub berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Klub $klub)
    {
        // Hapus logo
        $logoPath = public_path('CLUB/' . $klub->logo);
        if (File::exists($logoPath)) {
            File::delete($logoPath);
        }

        $klub->delete();

        return redirect()->route('admin.klubs.index')
            ->with('success', 'Data klub berhasil dihapus.');
    }

    /**
     * Export data klub ke PDF
     */
    public function exportPdf()
    {
        $klubs = Klub::orderBy('nama_klub')->get();
        
        // Install dulu: composer require barryvdh/laravel-dompdf
        $pdf = \PDF::loadView('admin.klubs.pdf', compact('klubs'));
        return $pdf->download('data-klub-football-press-' . date('Y-m-d') . '.pdf');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatasDesa;
use Illuminate\Http\Request;

class BatasDesaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $batasDesa = BatasDesa::first();
        return view('admin.batas-desa.index', compact('batasDesa'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'geojson' => 'required|json',
        ]);

        $batasDesa = BatasDesa::first();
        
        if ($batasDesa) {
            $batasDesa->update($validated);
        } else {
            BatasDesa::create($validated);
        }

        return redirect()->route('admin.batas-desa.index')
            ->with('success', 'Batas desa berhasil diupdate.');
    }

    public function uploadGeoJson(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json,geojson',
        ]);

        $content = file_get_contents($request->file('file')->getRealPath());
        
        // Validate JSON
        $json = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['file' => 'File GeoJSON tidak valid.']);
        }

        $batasDesa = BatasDesa::first();
        
        if ($batasDesa) {
            $batasDesa->update(['geojson' => $content]);
        } else {
            BatasDesa::create(['geojson' => $content]);
        }

        return redirect()->route('admin.batas-desa.index')
            ->with('success', 'File GeoJSON berhasil diupload.');
    }
}



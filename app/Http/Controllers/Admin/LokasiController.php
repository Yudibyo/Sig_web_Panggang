<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class LokasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $lokasi = Lokasi::latest()->paginate(20);
        return view('admin.lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        return view('admin.lokasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'deskripsi' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('lokasi', 'public');
            $validated['foto'] = $path;
        }

        Lokasi::create($validated);

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('admin.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'deskripsi' => 'nullable|string',
            'kontak' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($lokasi->foto) {
                Storage::disk('public')->delete($lokasi->foto);
            }
            $path = $request->file('foto')->store('lokasi', 'public');
            $validated['foto'] = $path;
        }

        $lokasi->update($validated);

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi berhasil diupdate.');
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->foto) {
            Storage::disk('public')->delete($lokasi->foto);
        }
        
        $lokasi->delete();

        return redirect()->route('admin.lokasi.index')
            ->with('success', 'Data lokasi berhasil dihapus.');
    }
}



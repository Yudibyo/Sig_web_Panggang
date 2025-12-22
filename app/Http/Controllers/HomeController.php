<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\BatasDesa;
use App\Models\Penduduk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $umkm = Lokasi::where('kategori', 'umkm')->latest()->get();
        return view('home', compact('umkm'));
    }

    public function peta()
    {
        $lokasi = Lokasi::all();
        $batasDesa = BatasDesa::first();
        $geojson = $batasDesa ? json_decode($batasDesa->geojson, true) : null;

        return view('peta', compact('lokasi', 'geojson'));
    }

    public function laporan()
    {
        $stats = [
            'total_penduduk' => 3659,
            'penduduk_laki' => 1795,
            'penduduk_perempuan' => 1864,
            'total_umkm' => Lokasi::where('kategori', 'umkm')->count(),
            'total_masjid' => Lokasi::where('kategori', 'masjid')->count(),
            'total_sekolah' => Lokasi::where('kategori', 'sekolah')->count(),
            'total_fasilitas' => Lokasi::count(),
        ];

        // Halaman laporan hanya menampilkan angka ringkasan saja
        return view('laporan', compact('stats'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function getLokasiApi()
    {
        $lokasi = Lokasi::all();
        return response()->json($lokasi->toArray(), 200, [
            'Content-Type' => 'application/json',
            'Access-Control-Allow-Origin' => '*'
        ]);
    }

    public function getBatasDesaApi()
    {
        $batasDesa = BatasDesa::first();
        if ($batasDesa) {
            return response()->json(json_decode($batasDesa->geojson, true));
        }
        return response()->json(null);
    }

    public function getStatsApi()
    {
        return response()->json([
            'penduduk' => 3659,
            'umkm' => Lokasi::where('kategori', 'umkm')->count(), // Ini tetap dinamis dari DB
            'fasilitas' => Lokasi::count(),
        ]);
    }
}


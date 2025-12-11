<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Lokasi;
use App\Models\BatasDesa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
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

        return view('admin.dashboard', compact('stats'));
    }
}



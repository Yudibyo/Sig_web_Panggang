<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class LaporanController extends Controller
{
    public function downloadPDF()
    {
        // For now, return a simple response. Install dompdf package if needed:
        // composer require barryvdh/laravel-dompdf
        return redirect()->route('laporan')->with('info', 'Fitur download PDF akan segera tersedia setelah instalasi dompdf');
    }

    public function downloadCSV()
    {
        $lokasi = Lokasi::all();
        
        $filename = 'data-lokasi-panggang-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($lokasi) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama', 'Kategori', 'Alamat', 'Latitude', 'Longitude', 'Deskripsi', 'Kontak']);
            
            foreach ($lokasi as $loc) {
                fputcsv($file, [
                    $loc->nama,
                    $loc->kategori,
                    $loc->alamat,
                    $loc->latitude,
                    $loc->longitude,
                    $loc->deskripsi ?? '',
                    $loc->kontak ?? '',
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


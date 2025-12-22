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
        // Urutkan data agar lebih rapi di file CSV
        $lokasi = Lokasi::orderBy('kategori')->orderBy('nama')->get();
        
        $filename = 'data-lokasi-panggang-' . date('Y-m-d') . '.csv';
        $headers = [
            // Tambahkan charset agar Excel lebih ramah terhadap UTF-8
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($lokasi) {
            $file = fopen('php://output', 'w');
            
            // Tambahkan BOM supaya karakter Indonesia tampil benar di Excel
            fwrite($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom yang rapi
            fputcsv($file, ['No', 'Nama Lokasi', 'Kategori', 'Alamat', 'Deskripsi', 'Latitude', 'Longitude', 'Kontak'], ';');
            
            $no = 1;
            foreach ($lokasi as $loc) {
                // Bersihkan karakter line break agar tidak merusak baris CSV
                $clean = function ($value) {
                    $value = $value ?? '-';
                    $value = str_replace(["\r\n", "\n", "\r"], ' ', $value);
                    return trim($value);
                };

                $latitude  = $loc->latitude !== null ? number_format((float) $loc->latitude, 6, '.', '') : '';
                $longitude = $loc->longitude !== null ? number_format((float) $loc->longitude, 6, '.', '') : '';

                fputcsv($file, [
                    $no++,
                    $clean($loc->nama),
                    $clean(ucfirst($loc->kategori)),
                    $clean($loc->alamat),
                    $clean($loc->deskripsi),
                    $latitude,
                    $longitude,
                    $clean($loc->kontak),
                ], ';');
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}


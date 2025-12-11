<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        DB::table('users')->insert([
            'name' => 'Admin Desa Panggang',
            'email' => 'admin@panggang.desa.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert default batas desa from GeoJSON file
        $geojsonPath = storage_path('app/public/map/map.geojson');
        
        // Try to copy from map folder if exists in root
        if (!file_exists($geojsonPath)) {
            $sourcePath = base_path('map/map.geojson');
            if (file_exists($sourcePath)) {
                $targetDir = dirname($geojsonPath);
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                copy($sourcePath, $geojsonPath);
            }
        }
        
        if (file_exists($geojsonPath)) {
            $geojson = file_get_contents($geojsonPath);
            DB::table('batas_desa')->insert([
                'geojson' => $geojson,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}


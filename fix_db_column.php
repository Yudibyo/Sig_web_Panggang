<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Attempting to add 'foto' column to 'lokasi' table...\n";

try {
    if (!Schema::hasColumn('lokasi', 'foto')) {
        Schema::table('lokasi', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('kontak');
        });
        echo "SUCCESS: Column 'foto' added.\n";
    } else {
        echo "INFO: Column 'foto' already exists.\n";
    }
} catch (\Exception $e) {
    echo "ERROR via Schema Builder: " . $e->getMessage() . "\n";
    echo "Attempting raw SQL fallback...\n";
    try {
        DB::statement("ALTER TABLE lokasi ADD COLUMN foto VARCHAR(255) NULL");
        echo "SUCCESS: Column 'foto' added via Raw SQL.\n";
    } catch (\Exception $ex) {
        echo "FATAL ERROR: " . $ex->getMessage() . "\n";
    }
}

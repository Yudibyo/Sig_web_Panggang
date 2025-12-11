<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batas_desa', function (Blueprint $table) {
            $table->id();
            $table->longText('geojson');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batas_desa');
    }
};



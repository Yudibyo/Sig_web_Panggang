<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatasDesa extends Model
{
    use HasFactory;

    protected $table = 'batas_desa';

    protected $fillable = [
        'geojson',
    ];
}



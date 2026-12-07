<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifJarak extends Model
{
    protected $table = 'tarif_jarak';

    protected $fillable = ['jarak_km', 'biaya', 'keterangan'];

    protected $casts = [
        'jarak_km' => 'decimal:2',
        'biaya' => 'integer',
    ];
}

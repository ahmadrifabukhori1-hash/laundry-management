<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'kecepatan',
        'estimasi_jam',
        'harga',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'estimasi_jam' => 'integer',
        'harga' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getSatuanLabelAttribute(): string
    {
        return $this->kategori === 'kiloan' ? 'kg' : 'potong';
    }

    public function getEstimasiLabelAttribute(): string
    {
        if ($this->estimasi_jam >= 24 && $this->estimasi_jam % 24 === 0) {
            return ($this->estimasi_jam / 24) . ' hari';
        }

        return $this->estimasi_jam . ' jam';
    }
}

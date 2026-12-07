<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'layanan_id',
        'nama_layanan_snapshot',
        'kategori_snapshot',
        'kecepatan_snapshot',
        'estimasi_jam_snapshot',
        'harga_satuan_snapshot',
        'berat_awal',
        'qty_final',
        'subtotal_snapshot',
    ];

    protected $casts = [
        'estimasi_jam_snapshot' => 'integer',
        'harga_satuan_snapshot' => 'integer',
        'berat_awal' => 'decimal:2',
        'qty_final' => 'decimal:2',
        'subtotal_snapshot' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function klaimGantiRugi()
    {
        return $this->hasMany(KlaimGantiRugi::class);
    }

    public function getSatuanLabelAttribute(): string
    {
        return $this->kategori_snapshot === 'kiloan' ? 'kg' : 'potong';
    }

    /**
     * Maksimal ganti rugi = 10x ongkos cuci item terkait (snapshot).
     */
    public function getBatasMaksGantiRugiAttribute(): int
    {
        return (int) ($this->harga_satuan_snapshot * 10);
    }
}

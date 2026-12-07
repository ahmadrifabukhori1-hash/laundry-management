<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimGantiRugi extends Model
{
    protected $table = 'klaim_ganti_rugi';

    protected $fillable = [
        'order_id',
        'order_item_id',
        'user_id',
        'nama_karyawan_snapshot',
        'shift_snapshot',
        'tanggal_klaim',
        'keterangan',
        'nominal_ganti_rugi',
    ];

    protected $casts = [
        'tanggal_klaim' => 'datetime',
        'nominal_ganti_rugi' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

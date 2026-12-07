<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS = ['diterima', 'dicuci', 'disetrika', 'selesai', 'diambil'];

    protected $fillable = [
        'kode_order',
        'pelanggan_id',
        'nama_pelanggan_snapshot',
        'no_hp_pelanggan_snapshot',
        'karyawan_terima_id',
        'nama_karyawan_terima_snapshot',
        'shift_terima_snapshot',
        'karyawan_bayar_id',
        'nama_karyawan_bayar_snapshot',
        'karyawan_ambil_id',
        'nama_karyawan_ambil_snapshot',
        'tanggal_masuk',
        'estimasi_selesai',
        'tanggal_selesai',
        'tanggal_bayar',
        'tanggal_ambil',
        'is_antar_jemput',
        'alamat_antar_jemput',
        'tujuan_lat_snapshot',
        'tujuan_lng_snapshot',
        'jarak_km',
        'biaya_antar_jemput_snapshot',
        'subtotal_items_snapshot',
        'total_harga_snapshot',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'datetime',
        'estimasi_selesai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'tanggal_bayar' => 'datetime',
        'tanggal_ambil' => 'datetime',
        'is_antar_jemput' => 'boolean',
        'jarak_km' => 'decimal:2',
        'biaya_antar_jemput_snapshot' => 'integer',
        'subtotal_items_snapshot' => 'integer',
        'total_harga_snapshot' => 'integer',
    ];

    /**
     * Pembulatan berat kiloan ke atas kelipatan 0,5 kg:
     * 0,1-0,4 -> 0,5 | 0,6-0,9 -> 1,0
     */
    public static function bulatkanBerat(float $berat): float
    {
        return ceil($berat * 2 - 1e-9) / 2;
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function karyawanTerima()
    {
        return $this->belongsTo(User::class, 'karyawan_terima_id');
    }

    public function karyawanBayar()
    {
        return $this->belongsTo(User::class, 'karyawan_bayar_id');
    }

    public function karyawanAmbil()
    {
        return $this->belongsTo(User::class, 'karyawan_ambil_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function klaimGantiRugi()
    {
        return $this->hasMany(KlaimGantiRugi::class);
    }

    public function getTotalHargaAttribute(): int
    {
        return (int) $this->total_harga_snapshot;
    }

    public function getTotalDibayarAttribute(): int
    {
        return (int) $this->pembayaran->sum('jumlah_bayar');
    }

    public function getSisaAttribute(): int
    {
        return max(0, $this->total_harga_snapshot - $this->total_dibayar);
    }

    public function getLunasAttribute(): bool
    {
        return $this->sisa <= 0;
    }

    public function getTotalBeratKiloanAttribute(): float
    {
        return (float) $this->items->where('kategori_snapshot', 'kiloan')->sum('qty_final');
    }

    public function getTotalGantiRugiAttribute(): int
    {
        return (int) $this->klaimGantiRugi->sum('nominal_ganti_rugi');
    }

    public function getRingkasanLayananAttribute(): string
    {
        if ($this->items->isEmpty()) {
            return '-';
        }

        $first = $this->items->first()->nama_layanan_snapshot;
        $extra = $this->items->count() - 1;

        return $extra > 0 ? "{$first} (+{$extra} item)" : $first;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'diterima' => 'secondary',
            'dicuci' => 'info',
            'disetrika' => 'warning',
            'selesai' => 'success',
            'diambil' => 'dark',
            default => 'light',
        };
    }
}

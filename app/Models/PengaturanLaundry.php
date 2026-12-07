<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class PengaturanLaundry extends Model
{
    protected $table = 'pengaturan_laundry';

    protected $fillable = [
        'nama_laundry',
        'alamat',
        'latitude',
        'longitude',
        'no_telp',
        'jam_operasional',
        'catatan_nota',
        'pin_otorisasi',
    ];

    protected $hidden = ['pin_otorisasi'];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'nama_laundry' => 'Laundry Kiloan',
                'alamat' => 'Jl. Contoh No. 1',
                'no_telp' => '081234567890',
                'jam_operasional' => '07.00 - 21.00',
                'catatan_nota' => 'Cucian yang tidak diambil lebih dari 30 hari bukan lagi menjadi tanggung jawab laundry.',
                'pin_otorisasi' => Hash::make('123456'),
            ]
        );
    }

    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin_otorisasi);
    }
}

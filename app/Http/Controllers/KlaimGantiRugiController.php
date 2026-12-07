<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KlaimGantiRugiController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_item_id' => ['required', 'exists:order_items,id'],
            'nominal_ganti_rugi' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:500'],
        ]);

        $item = OrderItem::where('id', $data['order_item_id'])
            ->where('order_id', $order->id)
            ->firstOrFail();

        $sudahDiklaim = (int) $item->klaimGantiRugi()->sum('nominal_ganti_rugi');
        $sisaKuota = max(0, $item->batas_maks_ganti_rugi - $sudahDiklaim);

        if ($data['nominal_ganti_rugi'] > $sisaKuota) {
            throw ValidationException::withMessages([
                'nominal_ganti_rugi' => 'Nominal ganti rugi melebihi batas maksimal 10x ongkos cuci (Rp ' . number_format($item->batas_maks_ganti_rugi, 0, ',', '.') . ', sisa kuota: Rp ' . number_format($sisaKuota, 0, ',', '.') . ').',
            ]);
        }

        $karyawan = $request->user();

        $order->klaimGantiRugi()->create([
            'order_item_id' => $item->id,
            'user_id' => $karyawan->id,
            'nama_karyawan_snapshot' => $karyawan->name,
            'shift_snapshot' => $karyawan->shift,
            'tanggal_klaim' => now(),
            'keterangan' => $data['keterangan'],
            'nominal_ganti_rugi' => $data['nominal_ganti_rugi'],
        ]);

        return back()->with('success', 'Klaim ganti rugi sebesar Rp ' . number_format($data['nominal_ganti_rugi'], 0, ',', '.') . ' berhasil dicatat dan akan memotong laba laporan.');
    }
}

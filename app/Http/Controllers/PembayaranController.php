<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $order->load('pembayaran');

        if ($order->lunas) {
            return back()->withErrors('Order ini sudah lunas.');
        }

        $data = $request->validate([
            'jumlah_bayar' => ['required', 'integer', 'min:1', 'max:' . $order->sisa],
            'metode' => ['required', Rule::in(['tunai', 'transfer', 'qris'])],
            'tanggal_bayar' => ['required', 'date'],
        ]);

        $karyawan = $request->user();
        $tanggalBayar = Carbon::parse($data['tanggal_bayar']);
        if (strlen($data['tanggal_bayar']) <= 10) {
            $tanggalBayar->setTimeFrom(now());
        }

        $order->pembayaran()->create([
            'user_id' => $karyawan->id,
            'nama_karyawan_snapshot' => $karyawan->name,
            'shift_snapshot' => $karyawan->shift,
            'jumlah_bayar' => $data['jumlah_bayar'],
            'metode' => $data['metode'],
            'tanggal_bayar' => $tanggalBayar,
        ]);

        $order->refresh()->load('pembayaran');
        if ($order->lunas) {
            $order->update([
                'karyawan_bayar_id' => $karyawan->id,
                'nama_karyawan_bayar_snapshot' => $karyawan->name,
                'tanggal_bayar' => $tanggalBayar,
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil dicatat atas nama ' . $karyawan->name . ' (' . $karyawan->shift . ').');
    }
}

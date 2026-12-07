<?php

namespace App\Http\Controllers;

use App\Models\KlaimGantiRugi;
use App\Models\Order;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hariIni = now()->toDateString();
        $awalBulan = now()->startOfMonth()->startOfDay();
        $akhirHari = now()->endOfDay();

        $pendapatanBulanIni = (int) Pembayaran::whereBetween('tanggal_bayar', [$awalBulan, $akhirHari])->sum('jumlah_bayar');
        $gantiRugiBulanIni = (int) KlaimGantiRugi::whereBetween('tanggal_klaim', [$awalBulan, $akhirHari])->sum('nominal_ganti_rugi');

        return view('dashboard', [
            'orderHariIni' => Order::whereDate('tanggal_masuk', $hariIni)->count(),
            'belumSelesai' => Order::whereIn('status', ['diterima', 'dicuci', 'disetrika'])->count(),
            'pendapatanHariIni' => (int) Pembayaran::whereDate('tanggal_bayar', $hariIni)->sum('jumlah_bayar'),
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'gantiRugiBulanIni' => $gantiRugiBulanIni,
            'labaBersihBulanIni' => $pendapatanBulanIni - $gantiRugiBulanIni,
            'terbaru' => Order::with(['pelanggan', 'items', 'pembayaran'])->latest()->take(5)->get(),
        ]);
    }
}

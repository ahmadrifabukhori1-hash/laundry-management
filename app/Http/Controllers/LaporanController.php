<?php

namespace App\Http\Controllers;

use App\Models\KlaimGantiRugi;
use App\Models\Order;
use App\Models\Pembayaran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $mulai = Carbon::parse($dari)->startOfDay();
        $akhir = Carbon::parse($sampai)->endOfDay();

        $orders = Order::with(['items', 'pembayaran', 'klaimGantiRugi'])
            ->whereBetween('tanggal_masuk', [$mulai, $akhir])
            ->orderBy('tanggal_masuk')
            ->get();

        $pembayaran = Pembayaran::with('order')
            ->whereBetween('tanggal_bayar', [$mulai, $akhir])
            ->orderBy('tanggal_bayar')
            ->get();

        $klaim = KlaimGantiRugi::with(['order', 'orderItem'])
            ->whereBetween('tanggal_klaim', [$mulai, $akhir])
            ->orderBy('tanggal_klaim')
            ->get();

        $perHari = $pembayaran
            ->groupBy(fn ($p) => $p->tanggal_bayar->format('Y-m-d'))
            ->map(fn ($g) => $g->sum('jumlah_bayar'));

        $perShift = $pembayaran
            ->groupBy(fn ($p) => $p->shift_snapshot . ' - ' . $p->nama_karyawan_snapshot)
            ->map(fn ($g) => [
                'jumlah_transaksi' => $g->count(),
                'total' => $g->sum('jumlah_bayar'),
            ]);

        $totalPendapatan = (int) $pembayaran->sum('jumlah_bayar');
        $totalGantiRugi = (int) $klaim->sum('nominal_ganti_rugi');
        $totalBerat = (float) $orders->sum(fn ($o) => $o->total_berat_kiloan);

        return view('laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'orders' => $orders,
            'pembayaran' => $pembayaran,
            'klaim' => $klaim,
            'perHari' => $perHari,
            'perShift' => $perShift,
            'totalOrder' => (int) $orders->sum('total_harga_snapshot'),
            'totalBerat' => $totalBerat,
            'totalPendapatan' => $totalPendapatan,
            'totalGantiRugi' => $totalGantiRugi,
            'labaBersih' => $totalPendapatan - $totalGantiRugi,
        ]);
    }
}

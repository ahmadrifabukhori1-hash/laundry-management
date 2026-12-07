<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Order;
use App\Models\Pelanggan;
use App\Models\PengaturanLaundry;
use App\Models\TarifJarak;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['pelanggan', 'items', 'pembayaran', 'klaimGantiRugi'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('q'), function ($q, $cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('kode_order', 'like', "%{$cari}%")
                        ->orWhere('nama_pelanggan_snapshot', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statusList' => Order::STATUS,
        ]);
    }

    public function create()
    {
        return view('orders.create', [
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
            'layanan' => Layanan::where('status_aktif', true)
                ->orderBy('kategori')
                ->orderBy('kecepatan')
                ->orderBy('nama_layanan')
                ->get(),
            'tarifJarak' => TarifJarak::orderBy('jarak_km')->get(),
            'pengaturan' => PengaturanLaundry::current(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggan,id'],
            'tanggal_masuk' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.layanan_id' => ['required', 'exists:layanan,id'],
            'items.*.jumlah' => ['required', 'numeric', 'min:0.1', 'max:999'],
            'is_antar_jemput' => ['nullable', 'boolean'],
            'alamat_antar_jemput' => ['nullable', 'string', 'max:500'],
            'tujuan_lat_snapshot' => ['nullable', 'numeric', 'between:-90,90'],
            'tujuan_lng_snapshot' => ['nullable', 'numeric', 'between:-180,180'],
            'jarak_km' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'biaya_antar_jemput' => ['nullable', 'integer', 'min:0'],
            'waktu_bayar' => ['required', Rule::in(['depan', 'akhir'])],
            'metode_bayar' => ['nullable', Rule::in(['tunai', 'transfer', 'qris'])],
        ]);

        $pelanggan = Pelanggan::findOrFail($data['pelanggan_id']);
        $karyawan = $request->user();
        $layananMap = Layanan::whereIn('id', collect($data['items'])->pluck('layanan_id'))
            ->get()
            ->keyBy('id');

        $preparedItems = [];
        $subtotalItems = 0;
        $totalBeratKiloan = 0.0;
        $maxEstimasiJam = 0;

        foreach ($data['items'] as $idx => $row) {
            $layanan = $layananMap->get($row['layanan_id']);
            $jumlahInput = (float) $row['jumlah'];

            if ($layanan->kategori === 'kiloan') {
                if ($jumlahInput < 2) {
                    throw ValidationException::withMessages([
                        "items.{$idx}.jumlah" => "Minimal order untuk {$layanan->nama_layanan} adalah 2 kg (input: {$jumlahInput} kg ditolak).",
                    ]);
                }
                $qtyFinal = Order::bulatkanBerat($jumlahInput);
                $beratAwal = $jumlahInput;
                $totalBeratKiloan += $qtyFinal;
            } else {
                if ($jumlahInput < 1 || floor($jumlahInput) != $jumlahInput) {
                    throw ValidationException::withMessages([
                        "items.{$idx}.jumlah" => "Jumlah potong untuk {$layanan->nama_layanan} harus bilangan bulat minimal 1.",
                    ]);
                }
                $qtyFinal = (int) $jumlahInput;
                $beratAwal = null;
            }

            $subtotal = (int) round($qtyFinal * $layanan->harga);
            $subtotalItems += $subtotal;
            $maxEstimasiJam = max($maxEstimasiJam, (int) $layanan->estimasi_jam);

            $preparedItems[] = [
                'layanan_id' => $layanan->id,
                'nama_layanan_snapshot' => $layanan->nama_layanan,
                'kategori_snapshot' => $layanan->kategori,
                'kecepatan_snapshot' => $layanan->kecepatan,
                'estimasi_jam_snapshot' => $layanan->estimasi_jam,
                'harga_satuan_snapshot' => $layanan->harga,
                'berat_awal' => $beratAwal,
                'qty_final' => $qtyFinal,
                'subtotal_snapshot' => $subtotal,
            ];
        }

        $isAntarJemput = $request->boolean('is_antar_jemput');
        $alamatAntarJemput = null;
        $jarakKm = null;
        $biayaAntarJemput = 0;

        if ($isAntarJemput) {
            $alamatAntarJemput = trim((string) ($data['alamat_antar_jemput'] ?? '')) ?: $pelanggan->alamat;
            if (empty($alamatAntarJemput)) {
                throw ValidationException::withMessages([
                    'alamat_antar_jemput' => 'Alamat antar-jemput wajib diisi.',
                ]);
            }
            if (! isset($data['jarak_km']) || $data['jarak_km'] === '') {
                throw ValidationException::withMessages([
                    'jarak_km' => 'Jarak (km) wajib diisi untuk layanan antar-jemput.',
                ]);
            }
            $jarakKm = (float) $data['jarak_km'];

            $gratisAntarJemput = ($jarakKm <= 2.0 && $totalBeratKiloan >= 5.0);
            if ($gratisAntarJemput) {
                $biayaAntarJemput = 0;
            } else {
                if (isset($data['biaya_antar_jemput']) && $data['biaya_antar_jemput'] !== '') {
                    $biayaAntarJemput = (int) $data['biaya_antar_jemput'];
                } else {
                    $tarif = TarifJarak::where('jarak_km', $jarakKm)->first();
                    $biayaAntarJemput = $tarif ? $tarif->biaya : 0;
                }
            }
        }

        $totalHarga = $subtotalItems + $biayaAntarJemput;
        $tanggalMasuk = Carbon::parse($data['tanggal_masuk']);
        if (strlen($data['tanggal_masuk']) <= 10) {
            $tanggalMasuk->setTimeFrom(now());
        }
        $estimasiSelesai = $tanggalMasuk->copy()->addHours($maxEstimasiJam ?: 48);
        $bayarDiDepan = $data['waktu_bayar'] === 'depan';

        $order = DB::transaction(function () use (
            $pelanggan,
            $karyawan,
            $tanggalMasuk,
            $estimasiSelesai,
            $isAntarJemput,
            $alamatAntarJemput,
            $jarakKm,
            $biayaAntarJemput,
            $subtotalItems,
            $totalHarga,
            $preparedItems,
            $bayarDiDepan,
            $data
        ) {
            $order = Order::create([
                'kode_order' => $this->kodeBaru(),
                'pelanggan_id' => $pelanggan->id,
                'nama_pelanggan_snapshot' => $pelanggan->nama,
                'no_hp_pelanggan_snapshot' => $pelanggan->no_hp,
                'karyawan_terima_id' => $karyawan->id,
                'nama_karyawan_terima_snapshot' => $karyawan->name,
                'shift_terima_snapshot' => $karyawan->shift,
                'karyawan_bayar_id' => $bayarDiDepan ? $karyawan->id : null,
                'nama_karyawan_bayar_snapshot' => $bayarDiDepan ? $karyawan->name : null,
                'tanggal_masuk' => $tanggalMasuk,
                'estimasi_selesai' => $estimasiSelesai,
                'tanggal_bayar' => $bayarDiDepan ? now() : null,
                'is_antar_jemput' => $isAntarJemput,
                'alamat_antar_jemput' => $alamatAntarJemput,
                'tujuan_lat_snapshot' => $isAntarJemput ? ($data['tujuan_lat_snapshot'] ?? $pelanggan->latitude) : null,
                'tujuan_lng_snapshot' => $isAntarJemput ? ($data['tujuan_lng_snapshot'] ?? $pelanggan->longitude) : null,
                'jarak_km' => $jarakKm,
                'biaya_antar_jemput_snapshot' => $biayaAntarJemput,
                'subtotal_items_snapshot' => $subtotalItems,
                'total_harga_snapshot' => $totalHarga,
                'status' => 'diterima',
            ]);

            $order->items()->createMany($preparedItems);

            if ($bayarDiDepan) {
                $order->pembayaran()->create([
                    'user_id' => $karyawan->id,
                    'nama_karyawan_snapshot' => $karyawan->name,
                    'shift_snapshot' => $karyawan->shift,
                    'jumlah_bayar' => $totalHarga,
                    'metode' => $data['metode_bayar'] ?? 'tunai',
                    'tanggal_bayar' => now(),
                ]);
            }

            return $order;
        });

        $labelNota = $bayarDiDepan ? 'Struk Lunas siap dicetak.' : 'Nota Pengambilan siap dicetak.';

        return redirect()->route('orders.show', $order)
            ->with('success', "Order {$order->kode_order} berhasil dibuat. {$labelNota}");
    }

    public function show(Order $order)
    {
        $order->load(['pelanggan', 'items.klaimGantiRugi', 'pembayaran', 'klaimGantiRugi.orderItem']);

        return view('orders.show', [
            'order' => $order,
            'statusList' => Order::STATUS,
            'pengaturan' => PengaturanLaundry::current(),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUS)],
        ]);

        $update = ['status' => $data['status']];

        if ($data['status'] === 'selesai') {
            $update['tanggal_selesai'] = now();
        } elseif ($data['status'] === 'diambil') {
            $karyawan = $request->user();
            $update['karyawan_ambil_id'] = $karyawan->id;
            $update['nama_karyawan_ambil_snapshot'] = $karyawan->name;
            $update['tanggal_ambil'] = now();
            if (! $order->tanggal_selesai) {
                $update['tanggal_selesai'] = now();
            }
        } else {
            $update['tanggal_selesai'] = null;
        }

        $order->update($update);

        return back()->with('success', 'Status cucian diubah menjadi "' . $data['status'] . '".');
    }

    public function nota(Order $order)
    {
        $order->load(['items', 'pembayaran', 'klaimGantiRugi']);
        $pengaturan = PengaturanLaundry::current();

        return view('orders.nota', compact('order', 'pengaturan'));
    }

    private function kodeBaru(): string
    {
        $prefix = 'LDR-' . now()->format('Ymd') . '-';
        $urut = Order::where('kode_order', 'like', $prefix . '%')->count() + 1;

        do {
            $kode = $prefix . str_pad($urut++, 4, '0', STR_PAD_LEFT);
        } while (Order::where('kode_order', $kode)->exists());

        return $kode;
    }
}

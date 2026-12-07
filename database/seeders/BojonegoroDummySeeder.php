<?php

namespace Database\Seeders;

use App\Models\KlaimGantiRugi;
use App\Models\Layanan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\PengaturanLaundry;
use App\Models\TarifJarak;
use App\Models\User;
use Illuminate\Database\Seeder;

class BojonegoroDummySeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = PengaturanLaundry::current();
        if (! $pengaturan->latitude || ! $pengaturan->longitude) {
            $pengaturan->update([
                'alamat' => $pengaturan->alamat ?: 'Jl. Diponegoro No. 18, Kadipaten, Kec. Bojonegoro, Kab. Bojonegoro',
                'latitude' => -7.1507000,
                'longitude' => 111.8818000,
            ]);
        }

        $users = User::orderBy('shift')->get();
        $shift1 = $users->first();
        $shift2 = $users->count() > 1 ? $users->last() : $shift1;

        $regLipat = Layanan::where('kategori', 'kiloan')->where('kecepatan', 'reguler')->orderBy('harga')->first();
        $regSetrika = Layanan::where('kategori', 'kiloan')->where('kecepatan', 'reguler')->orderByDesc('harga')->first();
        $eksSetrika = Layanan::where('kategori', 'kiloan')->where('kecepatan', 'ekspres')->orderByDesc('harga')->first() ?? $regSetrika;
        $bedCover = Layanan::where('nama_layanan', 'like', '%Bed Cover%')->first() ?? Layanan::where('kategori', 'satuan')->first();
        $selimut = Layanan::where('nama_layanan', 'like', '%Selimut%')->first() ?? $bedCover;
        $jas = Layanan::where('nama_layanan', 'like', '%Jas%')->first() ?? $bedCover;

        foreach ([
            ['jarak_km' => 3.0, 'biaya' => 5000, 'keterangan' => 'Radius 3 km (Sukorejo / Campurejo)'],
            ['jarak_km' => 4.0, 'biaya' => 7000, 'keterangan' => 'Radius 4 km (Pacul / Ngrowo)'],
            ['jarak_km' => 5.0, 'biaya' => 10000, 'keterangan' => 'Radius 5 km (Kapas / Kalitidu dekat)'],
        ] as $t) {
            TarifJarak::firstOrCreate(['jarak_km' => $t['jarak_km']], $t);
        }

        $dummyPelanggan = [
            'siti' => ['nama' => 'Siti Aminah', 'no_hp' => '081234560002', 'alamat' => 'Jl. Dr. Sutomo No. 22, Kepatihan, Kec. Bojonegoro', 'latitude' => -7.1489000, 'longitude' => 111.8852000],
            'ahmad' => ['nama' => 'Ahmad Fauzi', 'no_hp' => '081234560003', 'alamat' => 'Jl. Veteran No. 88, Jambean, Sukorejo, Bojonegoro', 'latitude' => -7.1635000, 'longitude' => 111.8945000],
            'dewi' => ['nama' => 'Dewi Lestari', 'no_hp' => '081234560004', 'alamat' => 'Jl. Lettu Suyitno No. 12, Campurejo, Kec. Bojonegoro', 'latitude' => -7.1432000, 'longitude' => 111.9038000],
            'rizal' => ['nama' => 'Rizal Pratama', 'no_hp' => '081234560005', 'alamat' => 'Jl. Untung Suropati No. 31, Sumbang, Kec. Bojonegoro', 'latitude' => -7.1588000, 'longitude' => 111.8695000],
            'nadia' => ['nama' => 'Nadia Kusuma', 'no_hp' => '081234560006', 'alamat' => 'Jl. Basuki Rahmat No. 70, Mojokampung, Kec. Bojonegoro', 'latitude' => -7.1572000, 'longitude' => 111.8920000],
        ];

        $p = [];
        foreach ($dummyPelanggan as $k => $row) {
            $p[$k] = Pelanggan::firstOrCreate(['no_hp' => $row['no_hp']], $row);
        }

        $kemarin = now()->subDay();
        $duaHariLalu = now()->subDays(2);

        // 1. Order Lintas Shift (selesai & diambil)
        if (! Order::where('kode_order', 'LDR-BJN-0001')->exists() && $regSetrika) {
            $sub = (int) (2.5 * $regSetrika->harga);
            $o1 = Order::create([
                'kode_order' => 'LDR-BJN-0001',
                'pelanggan_id' => $p['ahmad']->id,
                'nama_pelanggan_snapshot' => $p['ahmad']->nama,
                'no_hp_pelanggan_snapshot' => $p['ahmad']->no_hp,
                'karyawan_terima_id' => $shift1->id,
                'nama_karyawan_terima_snapshot' => $shift1->name,
                'shift_terima_snapshot' => $shift1->shift,
                'karyawan_bayar_id' => $shift2->id,
                'nama_karyawan_bayar_snapshot' => $shift2->name,
                'karyawan_ambil_id' => $shift2->id,
                'nama_karyawan_ambil_snapshot' => $shift2->name,
                'tanggal_masuk' => $duaHariLalu->copy()->setTime(9, 15),
                'estimasi_selesai' => $duaHariLalu->copy()->setTime(9, 15)->addHours(48),
                'tanggal_selesai' => $kemarin->copy()->setTime(16, 30),
                'tanggal_bayar' => $kemarin->copy()->setTime(18, 10),
                'tanggal_ambil' => $kemarin->copy()->setTime(18, 10),
                'is_antar_jemput' => false,
                'biaya_antar_jemput_snapshot' => 0,
                'subtotal_items_snapshot' => $sub,
                'total_harga_snapshot' => $sub,
                'status' => 'diambil',
            ]);
            OrderItem::create([
                'order_id' => $o1->id,
                'layanan_id' => $regSetrika->id,
                'nama_layanan_snapshot' => $regSetrika->nama_layanan,
                'kategori_snapshot' => 'kiloan',
                'kecepatan_snapshot' => 'reguler',
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $regSetrika->harga,
                'berat_awal' => 2.3,
                'qty_final' => 2.5,
                'subtotal_snapshot' => $sub,
            ]);
            Pembayaran::create([
                'order_id' => $o1->id,
                'user_id' => $shift2->id,
                'nama_karyawan_snapshot' => $shift2->name,
                'shift_snapshot' => $shift2->shift,
                'jumlah_bayar' => $sub,
                'metode' => 'tunai',
                'tanggal_bayar' => $kemarin->copy()->setTime(18, 10),
            ]);
        }

        // 2. Order Ekspres + Jas (bayar di depan QRIS, sedang dicuci)
        if (! Order::where('kode_order', 'LDR-BJN-0002')->exists() && $eksSetrika && $jas) {
            $masuk2 = now()->subHours(2);
            $subA = (int) (3.0 * $eksSetrika->harga);
            $subB = (int) $jas->harga;
            $total = $subA + $subB;
            $o2 = Order::create([
                'kode_order' => 'LDR-BJN-0002',
                'pelanggan_id' => $p['siti']->id,
                'nama_pelanggan_snapshot' => $p['siti']->nama,
                'no_hp_pelanggan_snapshot' => $p['siti']->no_hp,
                'karyawan_terima_id' => $shift1->id,
                'nama_karyawan_terima_snapshot' => $shift1->name,
                'shift_terima_snapshot' => $shift1->shift,
                'karyawan_bayar_id' => $shift1->id,
                'nama_karyawan_bayar_snapshot' => $shift1->name,
                'tanggal_masuk' => $masuk2,
                'estimasi_selesai' => $masuk2->copy()->addHours(48),
                'tanggal_bayar' => $masuk2,
                'is_antar_jemput' => false,
                'biaya_antar_jemput_snapshot' => 0,
                'subtotal_items_snapshot' => $total,
                'total_harga_snapshot' => $total,
                'status' => 'dicuci',
            ]);
            OrderItem::create([
                'order_id' => $o2->id,
                'layanan_id' => $eksSetrika->id,
                'nama_layanan_snapshot' => $eksSetrika->nama_layanan,
                'kategori_snapshot' => 'kiloan',
                'kecepatan_snapshot' => 'ekspres',
                'estimasi_jam_snapshot' => 6,
                'harga_satuan_snapshot' => $eksSetrika->harga,
                'berat_awal' => 2.6,
                'qty_final' => 3.0,
                'subtotal_snapshot' => $subA,
            ]);
            OrderItem::create([
                'order_id' => $o2->id,
                'layanan_id' => $jas->id,
                'nama_layanan_snapshot' => $jas->nama_layanan,
                'kategori_snapshot' => 'satuan',
                'kecepatan_snapshot' => null,
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $jas->harga,
                'berat_awal' => null,
                'qty_final' => 1,
                'subtotal_snapshot' => $subB,
            ]);
            Pembayaran::create([
                'order_id' => $o2->id,
                'user_id' => $shift1->id,
                'nama_karyawan_snapshot' => $shift1->name,
                'shift_snapshot' => $shift1->shift,
                'jumlah_bayar' => $total,
                'metode' => 'qris',
                'tanggal_bayar' => $masuk2,
            ]);
        }

        // 3. Order Antar-Jemput GRATIS (1.7 km <= 2 km & 5.5 kg >= 5 kg), bayar saat ambil, status selesai
        if (! Order::where('kode_order', 'LDR-BJN-0003')->exists() && $regLipat) {
            $sub = (int) (5.5 * $regLipat->harga);
            $o3 = Order::create([
                'kode_order' => 'LDR-BJN-0003',
                'pelanggan_id' => $p['rizal']->id,
                'nama_pelanggan_snapshot' => $p['rizal']->nama,
                'no_hp_pelanggan_snapshot' => $p['rizal']->no_hp,
                'karyawan_terima_id' => $shift1->id,
                'nama_karyawan_terima_snapshot' => $shift1->name,
                'shift_terima_snapshot' => $shift1->shift,
                'tanggal_masuk' => $kemarin->copy()->setTime(10, 0),
                'estimasi_selesai' => $kemarin->copy()->setTime(10, 0)->addHours(48),
                'tanggal_selesai' => now()->subHour(),
                'is_antar_jemput' => true,
                'alamat_antar_jemput' => $p['rizal']->alamat,
                'tujuan_lat_snapshot' => $p['rizal']->latitude,
                'tujuan_lng_snapshot' => $p['rizal']->longitude,
                'jarak_km' => 1.7,
                'biaya_antar_jemput_snapshot' => 0,
                'subtotal_items_snapshot' => $sub,
                'total_harga_snapshot' => $sub,
                'status' => 'selesai',
            ]);
            OrderItem::create([
                'order_id' => $o3->id,
                'layanan_id' => $regLipat->id,
                'nama_layanan_snapshot' => $regLipat->nama_layanan,
                'kategori_snapshot' => 'kiloan',
                'kecepatan_snapshot' => 'reguler',
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $regLipat->harga,
                'berat_awal' => 5.2,
                'qty_final' => 5.5,
                'subtotal_snapshot' => $sub,
            ]);
        }

        // 4. Order Antar-Jemput Berbayar 3.2 km (Campurejo), Bed Cover + Selimut
        if (! Order::where('kode_order', 'LDR-BJN-0004')->exists() && $bedCover && $selimut) {
            $masuk4 = now()->subHours(4);
            $subItems = (int) ($bedCover->harga + $selimut->harga);
            $ongkir = 5000;
            $total = $subItems + $ongkir;
            $o4 = Order::create([
                'kode_order' => 'LDR-BJN-0004',
                'pelanggan_id' => $p['dewi']->id,
                'nama_pelanggan_snapshot' => $p['dewi']->nama,
                'no_hp_pelanggan_snapshot' => $p['dewi']->no_hp,
                'karyawan_terima_id' => $shift2->id,
                'nama_karyawan_terima_snapshot' => $shift2->name,
                'shift_terima_snapshot' => $shift2->shift,
                'karyawan_bayar_id' => $shift2->id,
                'nama_karyawan_bayar_snapshot' => $shift2->name,
                'tanggal_masuk' => $masuk4,
                'estimasi_selesai' => $masuk4->copy()->addHours(48),
                'tanggal_bayar' => $masuk4,
                'is_antar_jemput' => true,
                'alamat_antar_jemput' => $p['dewi']->alamat,
                'tujuan_lat_snapshot' => $p['dewi']->latitude,
                'tujuan_lng_snapshot' => $p['dewi']->longitude,
                'jarak_km' => 3.2,
                'biaya_antar_jemput_snapshot' => $ongkir,
                'subtotal_items_snapshot' => $subItems,
                'total_harga_snapshot' => $total,
                'status' => 'disetrika',
            ]);
            OrderItem::create([
                'order_id' => $o4->id,
                'layanan_id' => $bedCover->id,
                'nama_layanan_snapshot' => $bedCover->nama_layanan,
                'kategori_snapshot' => 'satuan',
                'kecepatan_snapshot' => null,
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $bedCover->harga,
                'berat_awal' => null,
                'qty_final' => 1,
                'subtotal_snapshot' => $bedCover->harga,
            ]);
            OrderItem::create([
                'order_id' => $o4->id,
                'layanan_id' => $selimut->id,
                'nama_layanan_snapshot' => $selimut->nama_layanan,
                'kategori_snapshot' => 'satuan',
                'kecepatan_snapshot' => null,
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $selimut->harga,
                'berat_awal' => null,
                'qty_final' => 1,
                'subtotal_snapshot' => $selimut->harga,
            ]);
            Pembayaran::create([
                'order_id' => $o4->id,
                'user_id' => $shift2->id,
                'nama_karyawan_snapshot' => $shift2->name,
                'shift_snapshot' => $shift2->shift,
                'jumlah_bayar' => $total,
                'metode' => 'transfer',
                'tanggal_bayar' => $masuk4,
            ]);
        }

        // 5. Order Diambil + Klaim Ganti Rugi Rp 15.000 (pemotong laba)
        if (! Order::where('kode_order', 'LDR-BJN-0005')->exists() && $bedCover) {
            $o5 = Order::create([
                'kode_order' => 'LDR-BJN-0005',
                'pelanggan_id' => $p['nadia']->id,
                'nama_pelanggan_snapshot' => $p['nadia']->nama,
                'no_hp_pelanggan_snapshot' => $p['nadia']->no_hp,
                'karyawan_terima_id' => $shift1->id,
                'nama_karyawan_terima_snapshot' => $shift1->name,
                'shift_terima_snapshot' => $shift1->shift,
                'karyawan_bayar_id' => $shift1->id,
                'nama_karyawan_bayar_snapshot' => $shift1->name,
                'karyawan_ambil_id' => $shift2->id,
                'nama_karyawan_ambil_snapshot' => $shift2->name,
                'tanggal_masuk' => $kemarin->copy()->setTime(13, 0),
                'estimasi_selesai' => $kemarin->copy()->setTime(13, 0)->addHours(48),
                'tanggal_selesai' => now()->subHours(3),
                'tanggal_bayar' => $kemarin->copy()->setTime(13, 0),
                'tanggal_ambil' => now()->subHours(2),
                'is_antar_jemput' => false,
                'biaya_antar_jemput_snapshot' => 0,
                'subtotal_items_snapshot' => $bedCover->harga,
                'total_harga_snapshot' => $bedCover->harga,
                'status' => 'diambil',
            ]);
            $item5 = OrderItem::create([
                'order_id' => $o5->id,
                'layanan_id' => $bedCover->id,
                'nama_layanan_snapshot' => $bedCover->nama_layanan,
                'kategori_snapshot' => 'satuan',
                'kecepatan_snapshot' => null,
                'estimasi_jam_snapshot' => 48,
                'harga_satuan_snapshot' => $bedCover->harga,
                'berat_awal' => null,
                'qty_final' => 1,
                'subtotal_snapshot' => $bedCover->harga,
            ]);
            Pembayaran::create([
                'order_id' => $o5->id,
                'user_id' => $shift1->id,
                'nama_karyawan_snapshot' => $shift1->name,
                'shift_snapshot' => $shift1->shift,
                'jumlah_bayar' => $bedCover->harga,
                'metode' => 'tunai',
                'tanggal_bayar' => $kemarin->copy()->setTime(13, 0),
            ]);
            KlaimGantiRugi::create([
                'order_id' => $o5->id,
                'order_item_id' => $item5->id,
                'user_id' => $shift2->id,
                'nama_karyawan_snapshot' => $shift2->name,
                'shift_snapshot' => $shift2->shift,
                'tanggal_klaim' => now()->subHours(2),
                'keterangan' => 'Noda luntur kecil pada tepi bed cover',
                'nominal_ganti_rugi' => 15000,
            ]);
        }
    }
}

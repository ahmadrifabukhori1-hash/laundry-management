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
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanLaundry::create([
            'nama_laundry' => 'Laundry Bersih Bojonegoro',
            'alamat' => 'Jl. Diponegoro No. 18, Kadipaten, Kec. Bojonegoro, Kab. Bojonegoro',
            'latitude' => -7.1507000,
            'longitude' => 111.8818000,
            'no_telp' => '081234567890',
            'jam_operasional' => '07.00 - 21.00',
            'catatan_nota' => 'Cucian yang tidak diambil lebih dari 30 hari bukan lagi menjadi tanggung jawab laundry.',
            'pin_otorisasi' => Hash::make('123456'),
        ]);

        $shift1 = User::create([
            'name' => 'Rina Kartika',
            'username' => 'shift1',
            'email' => 'shift1@laundry.test',
            'password' => Hash::make('password'),
            'shift' => 'Shift 1',
        ]);

        $shift2 = User::create([
            'name' => 'Dimas Saputra',
            'username' => 'shift2',
            'email' => 'shift2@laundry.test',
            'password' => Hash::make('password'),
            'shift' => 'Shift 2',
        ]);

        $layananMap = [];
        $layananData = [
            'reg_lipat' => ['nama_layanan' => 'Reguler - Cuci Kering Lipat', 'kategori' => 'kiloan', 'kecepatan' => 'reguler', 'estimasi_jam' => 48, 'harga' => 5000],
            'reg_setrika' => ['nama_layanan' => 'Reguler - Cuci Kering Setrika', 'kategori' => 'kiloan', 'kecepatan' => 'reguler', 'estimasi_jam' => 48, 'harga' => 7000],
            'eks_lipat' => ['nama_layanan' => 'Ekspres - Cuci Kering Lipat', 'kategori' => 'kiloan', 'kecepatan' => 'ekspres', 'estimasi_jam' => 6, 'harga' => 12000],
            'eks_setrika' => ['nama_layanan' => 'Ekspres - Cuci Kering Setrika', 'kategori' => 'kiloan', 'kecepatan' => 'ekspres', 'estimasi_jam' => 6, 'harga' => 14000],
            'bed_cover' => ['nama_layanan' => 'Bed Cover', 'kategori' => 'satuan', 'kecepatan' => null, 'estimasi_jam' => 48, 'harga' => 25000],
            'selimut' => ['nama_layanan' => 'Selimut', 'kategori' => 'satuan', 'kecepatan' => null, 'estimasi_jam' => 48, 'harga' => 15000],
            'jas' => ['nama_layanan' => 'Jas', 'kategori' => 'satuan', 'kecepatan' => null, 'estimasi_jam' => 48, 'harga' => 20000],
        ];

        foreach ($layananData as $key => $item) {
            $layananMap[$key] = Layanan::create($item + ['status_aktif' => true]);
        }

        // Contoh master tarif jarak (> 2 km)
        TarifJarak::insert([
            ['jarak_km' => 3.0, 'biaya' => 5000, 'keterangan' => 'Radius 3 km (Sukorejo / Campurejo)', 'created_at' => now(), 'updated_at' => now()],
            ['jarak_km' => 4.0, 'biaya' => 7000, 'keterangan' => 'Radius 4 km (Pacul / Ngrowo)', 'created_at' => now(), 'updated_at' => now()],
            ['jarak_km' => 5.0, 'biaya' => 10000, 'keterangan' => 'Radius 5 km (Kapas / Kalitidu dekat)', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 6 Pelanggan sekitaran Bojonegoro lengkap dengan koordinat peta
        $pelanggan = [
            'budi' => Pelanggan::create([
                'nama' => 'Budi Santoso',
                'no_hp' => '081234560001',
                'alamat' => 'Jl. Panglima Sudirman No. 45, Klangon, Kec. Bojonegoro',
                'latitude' => -7.1539000,
                'longitude' => 111.8785000,
            ]),
            'siti' => Pelanggan::create([
                'nama' => 'Siti Aminah',
                'no_hp' => '081234560002',
                'alamat' => 'Jl. Dr. Sutomo No. 22, Kepatihan, Kec. Bojonegoro',
                'latitude' => -7.1489000,
                'longitude' => 111.8852000,
            ]),
            'ahmad' => Pelanggan::create([
                'nama' => 'Ahmad Fauzi',
                'no_hp' => '081234560003',
                'alamat' => 'Jl. Veteran No. 88, Jambean, Sukorejo, Bojonegoro',
                'latitude' => -7.1635000,
                'longitude' => 111.8945000,
            ]),
            'dewi' => Pelanggan::create([
                'nama' => 'Dewi Lestari',
                'no_hp' => '081234560004',
                'alamat' => 'Jl. Lettu Suyitno No. 12, Campurejo, Kec. Bojonegoro',
                'latitude' => -7.1432000,
                'longitude' => 111.9038000,
            ]),
            'rizal' => Pelanggan::create([
                'nama' => 'Rizal Pratama',
                'no_hp' => '081234560005',
                'alamat' => 'Jl. Untung Suropati No. 31, Sumbang, Kec. Bojonegoro',
                'latitude' => -7.1588000,
                'longitude' => 111.8695000,
            ]),
            'nadia' => Pelanggan::create([
                'nama' => 'Nadia Kusuma',
                'no_hp' => '081234560006',
                'alamat' => 'Jl. Basuki Rahmat No. 70, Mojokampung, Kec. Bojonegoro',
                'latitude' => -7.1572000,
                'longitude' => 111.8920000,
            ]),
        ];

        $today = now()->format('Ymd');
        $kemarin = now()->subDay();
        $duaHariLalu = now()->subDays(2);

        // Order 1: Lintas Shift (Shift 1 terima, Shift 2 bayar & serah), status diambil
        $o1 = Order::create([
            'kode_order' => 'LDR-' . $duaHariLalu->format('Ymd') . '-0001',
            'pelanggan_id' => $pelanggan['budi']->id,
            'nama_pelanggan_snapshot' => $pelanggan['budi']->nama,
            'no_hp_pelanggan_snapshot' => $pelanggan['budi']->no_hp,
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
            'subtotal_items_snapshot' => 17500,
            'total_harga_snapshot' => 17500,
            'status' => 'diambil',
        ]);
        OrderItem::create([
            'order_id' => $o1->id,
            'layanan_id' => $layananMap['reg_setrika']->id,
            'nama_layanan_snapshot' => $layananMap['reg_setrika']->nama_layanan,
            'kategori_snapshot' => 'kiloan',
            'kecepatan_snapshot' => 'reguler',
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 7000,
            'berat_awal' => 2.3,
            'qty_final' => 2.5,
            'subtotal_snapshot' => 17500,
        ]);
        Pembayaran::create([
            'order_id' => $o1->id,
            'user_id' => $shift2->id,
            'nama_karyawan_snapshot' => $shift2->name,
            'shift_snapshot' => $shift2->shift,
            'jumlah_bayar' => 17500,
            'metode' => 'tunai',
            'tanggal_bayar' => $kemarin->copy()->setTime(18, 10),
        ]);

        // Order 2: Ekspres 6 jam + Jas, bayar di depan (QRIS), sedang dicuci
        $masuk2 = now()->subHours(2);
        $o2 = Order::create([
            'kode_order' => 'LDR-' . $today . '-0001',
            'pelanggan_id' => $pelanggan['siti']->id,
            'nama_pelanggan_snapshot' => $pelanggan['siti']->nama,
            'no_hp_pelanggan_snapshot' => $pelanggan['siti']->no_hp,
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
            'subtotal_items_snapshot' => 62000,
            'total_harga_snapshot' => 62000,
            'status' => 'dicuci',
        ]);
        OrderItem::create([
            'order_id' => $o2->id,
            'layanan_id' => $layananMap['eks_setrika']->id,
            'nama_layanan_snapshot' => $layananMap['eks_setrika']->nama_layanan,
            'kategori_snapshot' => 'kiloan',
            'kecepatan_snapshot' => 'ekspres',
            'estimasi_jam_snapshot' => 6,
            'harga_satuan_snapshot' => 14000,
            'berat_awal' => 2.6,
            'qty_final' => 3.0,
            'subtotal_snapshot' => 42000,
        ]);
        OrderItem::create([
            'order_id' => $o2->id,
            'layanan_id' => $layananMap['jas']->id,
            'nama_layanan_snapshot' => $layananMap['jas']->nama_layanan,
            'kategori_snapshot' => 'satuan',
            'kecepatan_snapshot' => null,
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 20000,
            'berat_awal' => null,
            'qty_final' => 1,
            'subtotal_snapshot' => 20000,
        ]);
        Pembayaran::create([
            'order_id' => $o2->id,
            'user_id' => $shift1->id,
            'nama_karyawan_snapshot' => $shift1->name,
            'shift_snapshot' => $shift1->shift,
            'jumlah_bayar' => 62000,
            'metode' => 'qris',
            'tanggal_bayar' => $masuk2,
        ]);

        // Order 3: Antar-Jemput GRATIS (1.7 km <= 2 km & 5.5 kg >= 5 kg), bayar saat ambil, status selesai
        $o3 = Order::create([
            'kode_order' => 'LDR-' . $kemarin->format('Ymd') . '-0001',
            'pelanggan_id' => $pelanggan['rizal']->id,
            'nama_pelanggan_snapshot' => $pelanggan['rizal']->nama,
            'no_hp_pelanggan_snapshot' => $pelanggan['rizal']->no_hp,
            'karyawan_terima_id' => $shift1->id,
            'nama_karyawan_terima_snapshot' => $shift1->name,
            'shift_terima_snapshot' => $shift1->shift,
            'tanggal_masuk' => $kemarin->copy()->setTime(10, 0),
            'estimasi_selesai' => $kemarin->copy()->setTime(10, 0)->addHours(48),
            'tanggal_selesai' => now()->subHour(),
            'is_antar_jemput' => true,
            'alamat_antar_jemput' => $pelanggan['rizal']->alamat,
            'tujuan_lat_snapshot' => $pelanggan['rizal']->latitude,
            'tujuan_lng_snapshot' => $pelanggan['rizal']->longitude,
            'jarak_km' => 1.7,
            'biaya_antar_jemput_snapshot' => 0,
            'subtotal_items_snapshot' => 27500,
            'total_harga_snapshot' => 27500,
            'status' => 'selesai',
        ]);
        OrderItem::create([
            'order_id' => $o3->id,
            'layanan_id' => $layananMap['reg_lipat']->id,
            'nama_layanan_snapshot' => $layananMap['reg_lipat']->nama_layanan,
            'kategori_snapshot' => 'kiloan',
            'kecepatan_snapshot' => 'reguler',
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 5000,
            'berat_awal' => 5.2,
            'qty_final' => 5.5,
            'subtotal_snapshot' => 27500,
        ]);

        // Order 4: Antar-Jemput Berbayar 3.2 km (Campurejo), Bed Cover + Selimut, bayar di depan (Transfer)
        $masuk4 = now()->subHours(4);
        $o4 = Order::create([
            'kode_order' => 'LDR-' . $today . '-0002',
            'pelanggan_id' => $pelanggan['dewi']->id,
            'nama_pelanggan_snapshot' => $pelanggan['dewi']->nama,
            'no_hp_pelanggan_snapshot' => $pelanggan['dewi']->no_hp,
            'karyawan_terima_id' => $shift2->id,
            'nama_karyawan_terima_snapshot' => $shift2->name,
            'shift_terima_snapshot' => $shift2->shift,
            'karyawan_bayar_id' => $shift2->id,
            'nama_karyawan_bayar_snapshot' => $shift2->name,
            'tanggal_masuk' => $masuk4,
            'estimasi_selesai' => $masuk4->copy()->addHours(48),
            'tanggal_bayar' => $masuk4,
            'is_antar_jemput' => true,
            'alamat_antar_jemput' => $pelanggan['dewi']->alamat,
            'tujuan_lat_snapshot' => $pelanggan['dewi']->latitude,
            'tujuan_lng_snapshot' => $pelanggan['dewi']->longitude,
            'jarak_km' => 3.2,
            'biaya_antar_jemput_snapshot' => 5000,
            'subtotal_items_snapshot' => 40000,
            'total_harga_snapshot' => 45000,
            'status' => 'disetrika',
        ]);
        OrderItem::create([
            'order_id' => $o4->id,
            'layanan_id' => $layananMap['bed_cover']->id,
            'nama_layanan_snapshot' => $layananMap['bed_cover']->nama_layanan,
            'kategori_snapshot' => 'satuan',
            'kecepatan_snapshot' => null,
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 25000,
            'berat_awal' => null,
            'qty_final' => 1,
            'subtotal_snapshot' => 25000,
        ]);
        OrderItem::create([
            'order_id' => $o4->id,
            'layanan_id' => $layananMap['selimut']->id,
            'nama_layanan_snapshot' => $layananMap['selimut']->nama_layanan,
            'kategori_snapshot' => 'satuan',
            'kecepatan_snapshot' => null,
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 15000,
            'berat_awal' => null,
            'qty_final' => 1,
            'subtotal_snapshot' => 15000,
        ]);
        Pembayaran::create([
            'order_id' => $o4->id,
            'user_id' => $shift2->id,
            'nama_karyawan_snapshot' => $shift2->name,
            'shift_snapshot' => $shift2->shift,
            'jumlah_bayar' => 45000,
            'metode' => 'transfer',
            'tanggal_bayar' => $masuk4,
        ]);

        // Order 5: Selesai + Ada Klaim Ganti Rugi Rp 15.000 (memotong laba di Laporan)
        $o5 = Order::create([
            'kode_order' => 'LDR-' . $kemarin->format('Ymd') . '-0002',
            'pelanggan_id' => $pelanggan['nadia']->id,
            'nama_pelanggan_snapshot' => $pelanggan['nadia']->nama,
            'no_hp_pelanggan_snapshot' => $pelanggan['nadia']->no_hp,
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
            'subtotal_items_snapshot' => 25000,
            'total_harga_snapshot' => 25000,
            'status' => 'diambil',
        ]);
        $item5 = OrderItem::create([
            'order_id' => $o5->id,
            'layanan_id' => $layananMap['bed_cover']->id,
            'nama_layanan_snapshot' => $layananMap['bed_cover']->nama_layanan,
            'kategori_snapshot' => 'satuan',
            'kecepatan_snapshot' => null,
            'estimasi_jam_snapshot' => 48,
            'harga_satuan_snapshot' => 25000,
            'berat_awal' => null,
            'qty_final' => 1,
            'subtotal_snapshot' => 25000,
        ]);
        Pembayaran::create([
            'order_id' => $o5->id,
            'user_id' => $shift1->id,
            'nama_karyawan_snapshot' => $shift1->name,
            'shift_snapshot' => $shift1->shift,
            'jumlah_bayar' => 25000,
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

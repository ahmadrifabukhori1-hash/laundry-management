@extends('layouts.laundry')
@section('title', 'Detail Order ' . $order->kode_order)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">
        {{ $order->kode_order }}
        <span class="badge text-bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
        @if($order->lunas)
            <span class="badge text-bg-success">Lunas</span>
        @else
            <span class="badge text-bg-danger">Belum Lunas</span>
        @endif
    </h4>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.nota', $order) }}" target="_blank" class="btn btn-outline-dark">
            @if($order->status === 'diambil')
                Cetak Struk Pengambilan
            @elseif($order->lunas)
                Cetak Struk Lunas
            @else
                Cetak Nota Pengambilan
            @endif
        </a>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Informasi Order &amp; Jejak Shift</strong></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><th style="width:38%">Pelanggan</th><td>{{ $order->nama_pelanggan_snapshot }} ({{ $order->no_hp_pelanggan_snapshot ?: '-' }})</td></tr>
                    <tr><th>Tanggal Masuk</th><td>{{ $order->tanggal_masuk->format('d/m/Y H:i') }}</td></tr>
                    @if($order->tanggal_selesai)
                        <tr>
                            <th>Selesai Pada</th>
                            <td>
                                <span class="fw-semibold text-success">{{ $order->tanggal_selesai->format('d/m/Y H:i') }}</span>
                                <small class="text-muted d-block">(Estimasi awal: {{ $order->estimasi_selesai?->format('d/m/Y H:i') ?? '-' }})</small>
                            </td>
                        </tr>
                    @else
                        <tr><th>Estimasi Selesai</th><td>{{ $order->estimasi_selesai?->format('d/m/Y H:i') ?? '-' }}</td></tr>
                    @endif
                    <tr><th>Kasir Terima</th><td>{{ $order->nama_karyawan_terima_snapshot }} <span class="badge text-bg-light border">{{ $order->shift_terima_snapshot }}</span></td></tr>
                    <tr><th>Kasir Pelunasan</th><td>{{ $order->nama_karyawan_bayar_snapshot ?? '-' }} @if($order->tanggal_bayar) <small class="text-muted">({{ $order->tanggal_bayar->format('d/m/Y H:i') }})</small> @endif</td></tr>
                    <tr><th>Kasir Serah/Ambil</th><td>{{ $order->nama_karyawan_ambil_snapshot ?? '-' }} @if($order->tanggal_ambil) <small class="text-muted">({{ $order->tanggal_ambil->format('d/m/Y H:i') }})</small> @endif</td></tr>
                    @if($order->is_antar_jemput)
                        <tr>
                            <th>Antar-Jemput</th>
                            <td>
                                {{ $order->alamat_antar_jemput }}<br>
                                <small class="text-muted">Jarak: {{ rtrim(rtrim($order->jarak_km, '0'), '.') }} km &bull; Ongkir: {{ $order->biaya_antar_jemput_snapshot == 0 ? 'GRATIS' : 'Rp ' . number_format($order->biaya_antar_jemput_snapshot, 0, ',', '.') }}</small>
                                @if($order->tujuan_lat_snapshot && $order->tujuan_lng_snapshot)
                                    <div class="mt-1">
                                        @php
                                            $gmapsUrl = ($pengaturan->latitude && $pengaturan->longitude)
                                                ? "https://www.google.com/maps/dir/?api=1&origin={$pengaturan->latitude},{$pengaturan->longitude}&destination={$order->tujuan_lat_snapshot},{$order->tujuan_lng_snapshot}"
                                                : "https://www.google.com/maps/search/?api=1&query={$order->tujuan_lat_snapshot},{$order->tujuan_lng_snapshot}";
                                        @endphp
                                        <a href="{{ $gmapsUrl }}" target="_blank" class="btn btn-sm btn-outline-success">Buka Rute di Google Maps</a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Rincian Item (Harga Saat Transaksi)</strong></div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Qty / Berat</th>
                            <th class="text-end">Tarif</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_layanan_snapshot }}</div>
                                <small class="text-muted">{{ ucfirst($item->kategori_snapshot) }}@if($item->kecepatan_snapshot) - {{ ucfirst($item->kecepatan_snapshot) }}@endif</small>
                            </td>
                            <td>
                                {{ rtrim(rtrim($item->qty_final, '0'), '.') }} {{ $item->satuan_label }}
                                @if($item->berat_awal && (float)$item->berat_awal != (float)$item->qty_final)
                                    <div class="small text-muted">awal {{ rtrim(rtrim($item->berat_awal, '0'), '.') }} kg</div>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($item->harga_satuan_snapshot, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item->subtotal_snapshot, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="text-end">Subtotal Layanan</td><td class="text-end">Rp {{ number_format($order->subtotal_items_snapshot, 0, ',', '.') }}</td></tr>
                        @if($order->is_antar_jemput)
                            <tr><td colspan="3" class="text-end">Ongkir Antar-Jemput</td><td class="text-end">{{ $order->biaya_antar_jemput_snapshot == 0 ? 'GRATIS' : 'Rp ' . number_format($order->biaya_antar_jemput_snapshot, 0, ',', '.') }}</td></tr>
                        @endif
                        <tr class="fw-bold"><td colspan="3" class="text-end">TOTAL</td><td class="text-end">Rp {{ number_format($order->total_harga_snapshot, 0, ',', '.') }}</td></tr>
                        <tr><td colspan="3" class="text-end">Sudah Dibayar</td><td class="text-end">Rp {{ number_format($order->total_dibayar, 0, ',', '.') }}</td></tr>
                        <tr><td colspan="3" class="text-end">Sisa Tagihan</td><td class="text-end fw-bold {{ $order->lunas ? 'text-success' : 'text-danger' }}">{{ $order->lunas ? 'LUNAS' : 'Rp ' . number_format($order->sisa, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Ubah Status Cucian</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('orders.status', $order) }}" class="input-group">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach($statusList as $s)
                            <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Simpan</button>
                </form>
                <div class="form-text">Memilih status <strong>Diambil</strong> akan mencatat {{ auth()->user()->name }} sebagai kasir penyerah.</div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Riwayat Pembayaran</strong></div>
            <div class="card-body">
                @if($order->pembayaran->isNotEmpty())
                    <table class="table table-sm">
                        <thead><tr><th>Tanggal</th><th>Kasir / Shift</th><th>Metode</th><th class="text-end">Jumlah</th></tr></thead>
                        <tbody>
                        @foreach($order->pembayaran as $b)
                            <tr>
                                <td class="small">{{ $b->tanggal_bayar->format('d/m/Y H:i') }}</td>
                                <td class="small">{{ $b->nama_karyawan_snapshot }} ({{ $b->shift_snapshot }})</td>
                                <td class="small">{{ strtoupper($b->metode) }}</td>
                                <td class="text-end small">Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted small">Belum ada pembayaran (bayar saat pengambilan).</p>
                @endif

                @unless($order->lunas)
                    <form method="POST" action="{{ route('pembayaran.store', $order) }}" class="row g-2">
                        @csrf
                        <div class="col-12">
                            <label class="form-label small mb-1">Nominal Pembayaran (Rp)</label>
                            <input type="number" name="jumlah_bayar" min="1" max="{{ $order->sisa }}" value="{{ old('jumlah_bayar', $order->sisa) }}" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <select name="metode" class="form-select form-select-sm">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <input type="date" name="tanggal_bayar" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-success btn-sm">Catat Pembayaran</button>
                        </div>
                    </form>
                @endunless
            </div>
        </div>

        <div class="card shadow-sm border-danger-subtle">
            <div class="card-header bg-danger-subtle text-danger-emphasis"><strong>Klaim Ganti Rugi (Hilang / Rusak)</strong></div>
            <div class="card-body">
                @if($order->klaimGantiRugi->isNotEmpty())
                    <table class="table table-sm mb-3">
                        <thead><tr><th>Item</th><th>Keterangan</th><th class="text-end">Nominal</th></tr></thead>
                        <tbody>
                        @foreach($order->klaimGantiRugi as $k)
                            <tr>
                                <td class="small">{{ $k->orderItem->nama_layanan_snapshot ?? '-' }}</td>
                                <td class="small">{{ $k->keterangan }}<div class="text-muted">{{ $k->nama_karyawan_snapshot }} ({{ $k->tanggal_klaim->format('d/m/Y') }})</div></td>
                                <td class="text-end small text-danger fw-semibold">-Rp {{ number_format($k->nominal_ganti_rugi, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif

                <form method="POST" action="{{ route('klaim.store', $order) }}" class="row g-2">
                    @csrf
                    <div class="col-12">
                        <label class="form-label small mb-1">Item yang Hilang / Rusak</label>
                        <select name="order_item_id" class="form-select form-select-sm" required>
                            @foreach($order->items as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_layanan_snapshot }} (Maks 10x: Rp {{ number_format($item->batas_maks_ganti_rugi, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small mb-1">Nominal Ganti Rugi (Rp)</label>
                        <input type="number" name="nominal_ganti_rugi" min="1" class="form-control form-control-sm" placeholder="Maks 10x ongkos cuci item" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small mb-1">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="contoh: Bed cover sobek / baju hilang" required>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-outline-danger btn-sm">Catat Ganti Rugi</button>
                    </div>
                </form>
                <div class="form-text mt-2">Ganti rugi maksimal 10&times; ongkos cuci barang terkait dan otomatis memotong laba bersih pada laporan.</div>
            </div>
        </div>
    </div>
</div>
@endsection

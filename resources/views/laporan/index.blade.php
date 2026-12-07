@extends('layouts.laundry')
@section('title', 'Laporan Keuangan & Shift')
@section('content')
<h4 class="mb-3">Laporan Keuangan &amp; Rekap Shift</h4>

<form method="GET" class="row g-2 mb-4">
    <div class="col-6 col-md-4">
        <label class="form-label small mb-0">Dari</label>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control">
    </div>
    <div class="col-6 col-md-4">
        <label class="form-label small mb-0">Sampai</label>
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
    </div>
    <div class="col-6 col-md-2 d-grid"><button class="btn btn-primary mt-auto">Tampilkan</button></div>
    <div class="col-6 col-md-2 d-grid"><button type="button" class="btn btn-outline-dark mt-auto" onclick="window.print()">Cetak</button></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100"><div class="card-body">
            <div class="small text-muted">Jumlah Order</div>
            <div class="fs-4 fw-bold">{{ $orders->count() }}</div>
            <div class="small text-muted">{{ rtrim(rtrim(number_format($totalBerat, 2, '.', ''), '0'), '.') }} kg kiloan</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100"><div class="card-body">
            <div class="small text-muted">Pendapatan Masuk</div>
            <div class="fs-5 fw-bold text-primary">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="small text-muted">Nilai order: Rp {{ number_format($totalOrder, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-danger-subtle h-100"><div class="card-body">
            <div class="small text-danger">Total Ganti Rugi</div>
            <div class="fs-5 fw-bold text-danger">- Rp {{ number_format($totalGantiRugi, 0, ',', '.') }}</div>
            <div class="small text-muted">{{ $klaim->count() }} klaim</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-success h-100"><div class="card-body">
            <div class="small">Laba Bersih</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
            <div class="small">Pendapatan - Ganti Rugi</div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header"><strong>Transaksi Order (Data Historis Snapshot)</strong></div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Kasir Terima</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td class="text-nowrap">{{ $o->tanggal_masuk->format('d/m/Y') }}</td>
                            <td class="text-nowrap"><a href="{{ route('orders.show', $o) }}">{{ $o->kode_order }}</a></td>
                            <td>{{ $o->nama_pelanggan_snapshot }}</td>
                            <td>{{ $o->ringkasan_layanan }}</td>
                            <td class="small">{{ $o->nama_karyawan_terima_snapshot }}</td>
                            <td class="text-end text-nowrap">Rp {{ number_format($o->total_harga_snapshot, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($o->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Pemasukan per Shift / Kasir</strong></div>
            <table class="table table-sm mb-0">
                @forelse($perShift as $label => $info)
                    <tr>
                        <td>{{ $label }} <small class="text-muted">({{ $info['jumlah_transaksi'] }}x)</small></td>
                        <td class="text-end text-nowrap">Rp {{ number_format($info['total'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-muted py-2">Belum ada pembayaran.</td></tr>
                @endforelse
            </table>
        </div>

        <div class="card shadow-sm">
            <div class="card-header"><strong>Pendapatan per Hari</strong></div>
            <table class="table table-sm mb-0">
                @forelse($perHari as $tgl => $jumlah)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($tgl)->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-muted py-2">Belum ada pembayaran.</td></tr>
                @endforelse
                <tr class="table-light fw-bold"><td>Total</td><td class="text-end text-nowrap">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td></tr>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm border-danger-subtle">
    <div class="card-header bg-danger-subtle text-danger-emphasis"><strong>Daftar Klaim Ganti Rugi (Pemotong Laba)</strong></div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Order</th>
                    <th>Item</th>
                    <th>Keterangan</th>
                    <th>Dicatat Oleh</th>
                    <th class="text-end">Nominal</th>
                </tr>
            </thead>
            <tbody>
            @forelse($klaim as $k)
                <tr>
                    <td class="text-nowrap">{{ $k->tanggal_klaim->format('d/m/Y H:i') }}</td>
                    <td>{{ $k->order->kode_order ?? '-' }}</td>
                    <td>{{ $k->orderItem->nama_layanan_snapshot ?? '-' }}</td>
                    <td>{{ $k->keterangan }}</td>
                    <td>{{ $k->nama_karyawan_snapshot }} ({{ $k->shift_snapshot }})</td>
                    <td class="text-end text-danger fw-semibold text-nowrap">- Rp {{ number_format($k->nominal_ganti_rugi, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada klaim ganti rugi pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.laundry')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Dashboard</h4>
        <small class="text-muted">Kasir Aktif: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->shift }})</small>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Order Baru</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-bg-primary h-100"><div class="card-body">
            <div class="small">Order Hari Ini</div>
            <div class="fs-3 fw-bold">{{ $orderHariIni }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-warning h-100"><div class="card-body">
            <div class="small">Belum Selesai</div>
            <div class="fs-3 fw-bold">{{ $belumSelesai }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-success h-100"><div class="card-body">
            <div class="small">Masuk Hari Ini</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-bg-dark h-100"><div class="card-body">
            <div class="small">Laba Bersih Bulan Ini</div>
            <div class="fs-5 fw-bold">Rp {{ number_format($labaBersihBulanIni, 0, ',', '.') }}</div>
            @if($gantiRugiBulanIni > 0)
                <div class="small text-warning">Potongan ganti rugi: Rp {{ number_format($gantiRugiBulanIni, 0, ',', '.') }}</div>
            @endif
        </div></div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Order Terbaru</strong>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($terbaru as $o)
                <tr>
                    <td class="text-nowrap">{{ $o->kode_order }}</td>
                    <td>{{ $o->nama_pelanggan_snapshot }}</td>
                    <td>{{ $o->ringkasan_layanan }}</td>
                    <td class="text-nowrap">Rp {{ number_format($o->total_harga_snapshot, 0, ',', '.') }}</td>
                    <td>
                        @if($o->lunas)
                            <span class="badge text-bg-success">Lunas</span>
                        @else
                            <span class="badge text-bg-danger">Belum</span>
                        @endif
                    </td>
                    <td><span class="badge text-bg-{{ $o->status_badge }}">{{ ucfirst($o->status) }}</span></td>
                    <td><a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada order.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

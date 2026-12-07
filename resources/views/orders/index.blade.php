@extends('layouts.laundry')
@section('title', 'Daftar Order')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">Daftar Order</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Order Baru</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode order / nama pelanggan">
    </div>
    <div class="col-md-4">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach($statusList as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Filter</button></div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Masuk</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($orders as $o)
                <tr>
                    <td class="text-nowrap fw-semibold">
                        {{ $o->kode_order }}
                        @if($o->is_antar_jemput)
                            <span class="badge text-bg-info ms-1">Antar-Jemput</span>
                        @endif
                    </td>
                    <td class="text-nowrap small">{{ $o->tanggal_masuk->format('d/m/Y H:i') }}</td>
                    <td>{{ $o->nama_pelanggan_snapshot }}</td>
                    <td>
                        {{ $o->ringkasan_layanan }}
                        @if($o->total_berat_kiloan > 0)
                            <div class="small text-muted">{{ rtrim(rtrim(number_format($o->total_berat_kiloan, 2, '.', ''), '0'), '.') }} kg</div>
                        @endif
                    </td>
                    <td class="text-nowrap">Rp {{ number_format($o->total_harga_snapshot, 0, ',', '.') }}</td>
                    <td>
                        @if($o->lunas)
                            <span class="badge text-bg-success">Lunas</span>
                        @else
                            <span class="badge text-bg-danger">Belum</span>
                        @endif
                    </td>
                    <td><span class="badge text-bg-{{ $o->status_badge }}">{{ ucfirst($o->status) }}</span></td>
                    <td class="text-nowrap">
                        <a href="{{ route('orders.show', $o) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-3">Belum ada order.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection

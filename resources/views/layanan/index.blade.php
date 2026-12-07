@extends('layouts.laundry')
@section('title', 'Data Layanan & Tarif')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0">Data Layanan & Tarif</h4>
        <small class="text-muted">Perubahan harga hanya berlaku untuk transaksi baru (data transaksi lama tetap utuh).</small>
    </div>
    <a href="{{ route('layanan.create') }}" class="btn btn-primary">+ Tambah Layanan</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Estimasi</th>
                    <th>Tarif</th>
                    <th>Status</th>
                    <th style="width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $l)
                <tr>
                    <td class="fw-semibold">{{ $l->nama_layanan }}</td>
                    <td>
                        @if($l->kategori === 'kiloan')
                            <span class="badge text-bg-primary">Kiloan ({{ ucfirst($l->kecepatan ?? 'reguler') }})</span>
                        @else
                            <span class="badge text-bg-info">Satuan / Potong</span>
                        @endif
                    </td>
                    <td>{{ $l->estimasi_label }}</td>
                    <td class="text-nowrap">Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan_label }}</td>
                    <td>
                        @if($l->status_aktif)
                            <span class="badge text-bg-success">Aktif</span>
                        @else
                            <span class="badge text-bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('layanan.edit', $l) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('layanan.destroy', $l) }}" onsubmit="return confirm('Hapus layanan ini? Data transaksi lama tetap aman.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

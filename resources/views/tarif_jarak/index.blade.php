@extends('layouts.laundry')
@section('title', 'Tarif Antar-Jemput')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Master Tarif Antar-Jemput</h4>
    <p class="text-muted small mb-0">
        Aturan gratis: <strong>Jarak &le; 2 km dan berat kiloan &ge; 5 kg = Rp 0 (Gratis)</strong>.
        Untuk jarak &gt; 2 km (atau di luar syarat gratis), atur daftar tarif per km di bawah ini atau isi manual saat membuat order.
    </p>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header"><strong>Tambah Tarif Jarak</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('tarif-jarak.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jarak (km)</label>
                        <input type="number" step="0.5" min="0.5" name="jarak_km" class="form-control" placeholder="contoh: 3" value="{{ old('jarak_km') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif Ongkir (Rp)</label>
                        <input type="number" min="0" name="biaya" class="form-control" placeholder="contoh: 5000" value="{{ old('biaya') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan (opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="contoh: Radius 3 km" value="{{ old('keterangan') }}">
                    </div>
                    <button class="btn btn-primary w-100">Simpan Tarif</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header"><strong>Daftar Tarif Jarak</strong></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Jarak</th>
                            <th>Biaya</th>
                            <th>Keterangan</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($tarif as $t)
                        <tr>
                            <td class="fw-semibold">{{ rtrim(rtrim($t->jarak_km, '0'), '.') }} km</td>
                            <td>Rp {{ number_format($t->biaya, 0, ',', '.') }}</td>
                            <td>{{ $t->keterangan ?: '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('tarif-jarak.destroy', $t) }}" onsubmit="return confirm('Hapus tarif jarak ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada master tarif jarak. Karyawan tetap bisa mengisi ongkir manual saat membuat order.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

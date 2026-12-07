@extends('layouts.laundry')
@section('title', 'Pengaturan Laundry & Akun Shift')
@section('content')
<div class="mb-3">
    <h4 class="mb-1">Pengaturan Laundry &amp; Akun Shift</h4>
    <p class="text-muted small mb-0">Semua perubahan profil laundry dan data akun karyawan wajib memasukkan <strong>PIN Otorisasi Khusus</strong> (default awal: <code>123456</code>).</p>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm mb-3">
            <div class="card-header"><strong>Profil Laundry &amp; Klausul Nota</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan.profil') }}">
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small mb-1">Nama Laundry</label>
                        <input type="text" name="nama_laundry" class="form-control" value="{{ old('nama_laundry', $pengaturan->nama_laundry) }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small mb-1">Alamat</label>
                        <textarea name="alamat" id="alamat-laundry" rows="2" class="form-control">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                    </div>
                    @include('partials.map-picker', [
                        'mapId' => 'map-laundry',
                        'label' => 'Titik Lokasi Laundry di Peta (untuk hitung jarak antar-jemput)',
                        'lat' => $pengaturan->latitude,
                        'lng' => $pengaturan->longitude,
                        'alamatInputId' => 'alamat-laundry',
                    ])
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small mb-1">No. Telepon</label>
                            <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $pengaturan->no_telp) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small mb-1">Jam Operasional</label>
                            <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $pengaturan->jam_operasional) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small mb-1">Catatan / Klausul Wajib pada Nota</label>
                        <textarea name="catatan_nota" rows="2" class="form-control" required>{{ old('catatan_nota', $pengaturan->catatan_nota) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small mb-1 fw-semibold text-primary">PIN Otorisasi Khusus</label>
                        <input type="password" name="pin_otorisasi" class="form-control" placeholder="Masukkan PIN khusus" required>
                    </div>
                    <button class="btn btn-primary">Simpan Profil Laundry</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header"><strong>Ubah PIN Otorisasi Khusus</strong></div>
            <div class="card-body">
                <form method="POST" action="{{ route('pengaturan.pin') }}">
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small mb-1">PIN Lama</label>
                        <input type="password" name="pin_lama" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small mb-1">PIN Baru</label>
                            <input type="password" name="pin_baru" class="form-control" minlength="4" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small mb-1">Konfirmasi PIN Baru</label>
                            <input type="password" name="pin_baru_confirmation" class="form-control" minlength="4" required>
                        </div>
                    </div>
                    <button class="btn btn-outline-primary">Ganti PIN</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="alert alert-info small">
            <strong>Info Pergantian Karyawan:</strong> Sistem memakai 2 akun tetap (Shift 1 &amp; Shift 2). Jika karyawan berganti, cukup ubah nama/password akun di bawah ini menggunakan PIN khusus. Seluruh nota dan laporan lama tetap menyimpan nama karyawan saat transaksi dibuat (<em>snapshot</em>).
        </div>

        @foreach($karyawan as $k)
            <div class="card shadow-sm mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Akun {{ $k->shift }}</strong>
                    @if(auth()->id() === $k->id)
                        <span class="badge text-bg-success">Sedang Login</span>
                    @endif
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengaturan.karyawan', $k) }}">
                        @csrf @method('PUT')
                        <div class="mb-2">
                            <label class="form-label small mb-1">Nama Karyawan</label>
                            <input type="text" name="name" class="form-control" value="{{ $k->name }}" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Username Login</label>
                                <input type="text" name="username" class="form-control" value="{{ $k->username }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small mb-1">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $k->email }}" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-1">Password Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small mb-1 fw-semibold text-primary">PIN Otorisasi Khusus</label>
                            <input type="password" name="pin_otorisasi" class="form-control" placeholder="Masukkan PIN khusus" required>
                        </div>
                        <button class="btn btn-warning btn-sm">Perbarui Akun {{ $k->shift }}</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

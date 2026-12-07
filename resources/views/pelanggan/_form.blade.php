@csrf
<input type="hidden" name="return_to" value="{{ old('return_to', request('return_to')) }}">

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <strong class="text-primary"><i class="bi bi-person-vcard me-1"></i> Identitas Pelanggan</strong>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama" class="form-control" placeholder="contoh: Budi Santoso" value="{{ old('nama', $pelanggan->nama ?? '') }}" required autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                        <input type="text" name="no_hp" class="form-control" placeholder="contoh: 081234567890" value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat-pelanggan" rows="3" class="form-control" placeholder="Nama jalan, RT/RW, patokan rumah...">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                    <div class="form-text">Otomatis terisi saat Anda memilih titik di peta (jika masih kosong).</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>Simpan Pelanggan
                    </button>
                    <a href="{{ request('return_to') === 'orders.create' ? route('orders.create') : route('pelanggan.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <strong class="text-primary"><i class="bi bi-geo-alt-fill me-1"></i> Pin Lokasi Rumah (Antar-Jemput)</strong>
            </div>
            <div class="card-body">
                @include('partials.map-picker', [
                    'mapId' => 'map-pelanggan',
                    'label' => 'Tandai titik rumah pelanggan di peta (opsional)',
                    'lat' => $pelanggan->latitude ?? null,
                    'lng' => $pelanggan->longitude ?? null,
                    'alamatInputId' => 'alamat-pelanggan',
                ])
            </div>
        </div>
    </div>
</div>

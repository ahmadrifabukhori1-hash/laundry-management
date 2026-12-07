@csrf
<div class="mb-3">
    <label class="form-label">Nama Layanan</label>
    <input type="text" name="nama_layanan" class="form-control" placeholder="contoh: Reguler - Cuci Kering Setrika atau Sepatu" value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori" id="kategori" class="form-select" required>
            <option value="kiloan" @selected(old('kategori', $layanan->kategori ?? 'kiloan') === 'kiloan')>Kiloan (per kg, min. 2 kg)</option>
            <option value="satuan" @selected(old('kategori', $layanan->kategori ?? '') === 'satuan')>Satuan (per potong)</option>
        </select>
    </div>
    <div class="col-md-6 mb-3" id="wrap-kecepatan">
        <label class="form-label">Kecepatan (Kiloan)</label>
        <select name="kecepatan" id="kecepatan" class="form-select">
            <option value="reguler" @selected(old('kecepatan', $layanan->kecepatan ?? 'reguler') === 'reguler')>Reguler (48 jam / 2 hari)</option>
            <option value="ekspres" @selected(old('kecepatan', $layanan->kecepatan ?? '') === 'ekspres')>Ekspres (6 jam)</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Estimasi Selesai (Jam)</label>
        <input type="number" name="estimasi_jam" id="estimasi_jam" min="1" max="720" class="form-control" value="{{ old('estimasi_jam', $layanan->estimasi_jam ?? 48) }}" required>
        <div class="form-text">48 jam = 2 hari (Reguler), 6 jam = Ekspres.</div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tarif (Rp / <span id="label-satuan">kg</span>)</label>
        <input type="number" name="harga" min="500" class="form-control" value="{{ old('harga', $layanan->harga ?? '') }}" required>
    </div>
</div>

<div class="form-check mb-3">
    <input type="hidden" name="status_aktif" value="0">
    <input class="form-check-input" type="checkbox" name="status_aktif" id="status_aktif" value="1" @checked(old('status_aktif', $layanan->status_aktif ?? true))>
    <label class="form-check-label" for="status_aktif">Layanan aktif (tampil di form order)</label>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>

@push('scripts')
<script>
    const kategoriEl = document.getElementById('kategori');
    const kecepatanEl = document.getElementById('kecepatan');
    const wrapKecepatan = document.getElementById('wrap-kecepatan');
    const estimasiEl = document.getElementById('estimasi_jam');
    const labelSatuan = document.getElementById('label-satuan');

    function syncKategori() {
        const isKiloan = kategoriEl.value === 'kiloan';
        wrapKecepatan.style.display = isKiloan ? '' : 'none';
        labelSatuan.textContent = isKiloan ? 'kg' : 'potong';
    }

    kecepatanEl.addEventListener('change', () => {
        if (kategoriEl.value === 'kiloan') {
            estimasiEl.value = kecepatanEl.value === 'ekspres' ? 6 : 48;
        }
    });
    kategoriEl.addEventListener('change', syncKategori);
    syncKategori();
</script>
@endpush

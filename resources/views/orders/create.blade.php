@extends('layouts.laundry')
@section('title', 'Order Baru')

@push('styles')
<style>
    .service-card { cursor: pointer; transition: all .15s ease; border: 1px solid #dee2e6; }
    .service-card:hover { border-color: #0d6efd; background-color: #f8fbff; transform: translateY(-1px); }
    .customer-dropdown { position: absolute; z-index: 1050; width: 100%; max-height: 240px; overflow-y: auto; }
    .customer-option { cursor: pointer; }
    .customer-option:hover { background-color: #f1f5ff; }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-cart-plus-fill text-primary me-2"></i>Buat Order Baru</h4>
        <small class="text-muted">Kiloan minimal 2 kg (pembulatan 0,5 kg ke atas). Gratis antar-jemput radius &le; 2 km &amp; minimal 5 kg.</small>
    </div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Daftar Order</a>
</div>

@if($layanan->isEmpty())
    <div class="alert alert-warning">Belum ada layanan aktif. <a href="{{ route('layanan.create') }}">Tambahkan layanan</a> terlebih dahulu.</div>
@endif

<form method="POST" action="{{ route('orders.store') }}" id="form-order">
    @csrf
    <div class="row g-3">
        <!-- Kolom Kiri: Pelanggan & Katalog Layanan -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <strong class="text-primary"><i class="bi bi-person-fill me-1"></i> 1. Pilih Pelanggan &amp; Waktu Masuk</strong>
                    <a href="{{ route('pelanggan.create', ['return_to' => 'orders.create']) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-person-plus-fill me-1"></i>Pelanggan Baru
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold mb-1">Cari Pelanggan (Nama / No. HP) <span class="text-danger">*</span></label>
                            <input type="hidden" name="pelanggan_id" id="pelanggan_id" value="{{ old('pelanggan_id', request('pelanggan_id')) }}" required>
                            <div class="position-relative">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                    <input type="text" id="pelanggan-search" class="form-control" placeholder="Ketik nama atau nomor HP..." autocomplete="off">
                                    <button type="button" class="btn btn-outline-secondary" id="btn-clear-pelanggan" title="Ganti pelanggan" style="display:none"><i class="bi bi-x-lg"></i></button>
                                </div>
                                <div id="pelanggan-dropdown" class="list-group shadow customer-dropdown mt-1" style="display:none"></div>
                            </div>
                            <div id="pelanggan-selected-info" class="small mt-1"></div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold mb-1">Tanggal &amp; Jam Masuk</label>
                            <input type="datetime-local" name="tanggal_masuk" id="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <strong class="text-primary"><i class="bi bi-grid-fill me-1"></i> 2. Pilih Layanan / Barang</strong>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-sm-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" id="layanan-search" class="form-control" placeholder="Cari layanan/barang (ekspres, setrika, bed cover, jas)...">
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <button type="button" class="btn btn-primary filter-kat" data-kat="semua">Semua</button>
                                <button type="button" class="btn btn-outline-primary filter-kat" data-kat="kiloan">Kiloan</button>
                                <button type="button" class="btn btn-outline-primary filter-kat" data-kat="satuan">Satuan</button>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2" id="katalog-layanan">
                        @foreach($layanan as $l)
                            <div class="col-sm-6 layanan-card-wrap" data-nama="{{ strtolower($l->nama_layanan) }}" data-kategori="{{ $l->kategori }}">
                                <div class="card service-card h-100" onclick="tambahKeKeranjang({{ $l->id }})">
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                                                <span class="fw-semibold small">{{ $l->nama_layanan }}</span>
                                                @if($l->kategori === 'kiloan')
                                                    <span class="badge {{ $l->kecepatan === 'ekspres' ? 'text-bg-warning' : 'text-bg-primary' }}">{{ ucfirst($l->kecepatan ?? 'reguler') }}</span>
                                                @else
                                                    <span class="badge text-bg-info">Satuan</span>
                                                @endif
                                            </div>
                                            <div class="small text-muted">Estimasi: {{ $l->estimasi_label }}</div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-1 border-top">
                                            <strong class="text-primary small">Rp {{ number_format($l->harga, 0, ',', '.') }} / {{ $l->satuan_label }}</strong>
                                            <span class="badge bg-primary-subtle text-primary"><i class="bi bi-plus-lg"></i> Tambah</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="katalog-kosong" class="text-center text-muted small py-3" style="display:none">Layanan tidak ditemukan.</div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Keranjang, Antar-Jemput & Pembayaran -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <strong class="text-primary"><i class="bi bi-basket2-fill me-1"></i> Keranjang Cucian</strong>
                    <span class="badge text-bg-secondary" id="badge-item-count">0 item</span>
                </div>
                <div class="card-body">
                    <div id="cart-empty" class="text-center text-muted small py-3 border rounded bg-light">
                        Klik layanan/barang di katalog untuk menambahkan ke order.
                    </div>
                    <div id="items-container"></div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="form-check form-switch mb-2">
                        <input type="hidden" name="is_antar_jemput" value="0">
                        <input class="form-check-input" type="checkbox" name="is_antar_jemput" id="is_antar_jemput" value="1" @checked(old('is_antar_jemput'))>
                        <label class="form-check-label fw-semibold" for="is_antar_jemput">
                            <i class="bi bi-truck text-primary me-1"></i>Layanan Antar-Jemput
                        </label>
                    </div>

                    <div id="wrap-antar-jemput" style="display:none">
                        <input type="hidden" name="tujuan_lat_snapshot" id="tujuan_lat_snapshot" value="{{ old('tujuan_lat_snapshot') }}">
                        <input type="hidden" name="tujuan_lng_snapshot" id="tujuan_lng_snapshot" value="{{ old('tujuan_lng_snapshot') }}">
                        <div class="mb-2">
                            <label class="form-label small mb-1">Alamat Antar-Jemput</label>
                            <textarea name="alamat_antar_jemput" id="alamat_antar_jemput" rows="2" class="form-control form-control-sm" placeholder="Alamat lengkap pelanggan">{{ old('alamat_antar_jemput') }}</textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small mb-1">Jarak (km)</label>
                                <input type="number" step="0.1" min="0" name="jarak_km" id="jarak_km" class="form-control form-control-sm" value="{{ old('jarak_km') }}" placeholder="contoh: 3">
                                <div id="info-jarak" class="form-text"></div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small mb-1">Ongkir (Rp)</label>
                                <input type="number" min="0" name="biaya_antar_jemput" id="biaya_antar_jemput" class="form-control form-control-sm" value="{{ old('biaya_antar_jemput') }}" placeholder="Otomatis / manual">
                                <div id="info-ongkir" class="form-text"></div>
                            </div>
                        </div>
                        <a href="#" id="link-gmaps" target="_blank" class="btn btn-sm btn-outline-success w-100 mt-2" style="display:none">
                            <i class="bi bi-geo-alt-fill me-1"></i>Lihat Rute di Google Maps
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <label class="form-label small fw-semibold d-block mb-2">Waktu Pembayaran</label>
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="radio" name="waktu_bayar" id="bayar_depan" value="depan" @checked(old('waktu_bayar', 'depan') === 'depan')>
                        <label class="form-check-label small" for="bayar_depan">Bayar di Depan (Cetak Struk Lunas)</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="waktu_bayar" id="bayar_akhir" value="akhir" @checked(old('waktu_bayar') === 'akhir')>
                        <label class="form-check-label small" for="bayar_akhir">Bayar Saat Ambil (Cetak Nota Pengambilan)</label>
                    </div>
                    <div id="wrap-metode" class="mb-3">
                        <label class="form-label small mb-1">Metode Pembayaran</label>
                        <select name="metode_bayar" class="form-select form-select-sm">
                            <option value="tunai" @selected(old('metode_bayar') === 'tunai')>Tunai</option>
                            <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer</option>
                            <option value="qris" @selected(old('metode_bayar') === 'qris')>QRIS</option>
                        </select>
                    </div>

                    <div class="bg-primary-subtle rounded p-3 mb-3">
                        <div class="d-flex justify-content-between small"><span>Subtotal Layanan</span><strong id="txt-subtotal">Rp 0</strong></div>
                        <div class="d-flex justify-content-between small"><span>Ongkir Antar-Jemput</span><strong id="txt-ongkir">Rp 0</strong></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-5 fw-bold text-primary"><span>TOTAL</span><span id="txt-total">Rp 0</span></div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg" id="btn-submit">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const pelangganList = @json($pelanggan);
const layananList = @json($layanan);
const layananById = Object.fromEntries(layananList.map(l => [String(l.id), l]));
const tarifJarakList = @json($tarifJarak);
const oldItems = @json(old('items', []));
const laundryLat = @json($pengaturan->latitude);
const laundryLng = @json($pengaturan->longitude);

// --- 1. Pencarian Pelanggan ---
const pelangganIdEl = document.getElementById('pelanggan_id');
const pelangganSearchEl = document.getElementById('pelanggan-search');
const pelangganDropdown = document.getElementById('pelanggan-dropdown');
const pelangganInfoEl = document.getElementById('pelanggan-selected-info');
const btnClearPelanggan = document.getElementById('btn-clear-pelanggan');
let selectedPelanggan = null;

function pilihPelanggan(p, triggerDistance = true) {
    selectedPelanggan = p;
    pelangganIdEl.value = p.id;
    pelangganSearchEl.value = `${p.nama} (${p.no_hp})`;
    pelangganDropdown.style.display = 'none';
    btnClearPelanggan.style.display = '';
    const pinBadge = (p.latitude && p.longitude)
        ? '<span class="badge text-bg-success ms-1">Pin Peta OK</span>'
        : '<span class="badge text-bg-secondary ms-1">Belum ada pin peta</span>';
    pelangganInfoEl.innerHTML = `<span class="text-muted">Alamat: ${p.alamat || '-'}</span> ${pinBadge}`;

    if (cbAntar.checked && triggerDistance) {
        alamatEl.value = p.alamat || '';
        hitungJarakOtomatis();
    }
}

function renderPelangganDropdown(keyword = '') {
    const q = keyword.trim().toLowerCase();
    const matches = pelangganList.filter(p =>
        p.nama.toLowerCase().includes(q) || (p.no_hp || '').toLowerCase().includes(q)
    ).slice(0, 15);

    pelangganDropdown.innerHTML = '';
    if (matches.length === 0) {
        pelangganDropdown.innerHTML = '<div class="list-group-item small text-muted">Pelanggan tidak ditemukan. Klik "Pelanggan Baru" di kanan atas.</div>';
    } else {
        matches.forEach(p => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action customer-option py-2';
            const pin = (p.latitude && p.longitude) ? '<span class="badge text-bg-success float-end">Peta OK</span>' : '';
            item.innerHTML = `<div class="fw-semibold small">${p.nama}${pin}</div><div class="small text-muted">${p.no_hp} &bull; ${p.alamat || '-'}</div>`;
            item.addEventListener('click', () => pilihPelanggan(p, true));
            pelangganDropdown.appendChild(item);
        });
    }
    pelangganDropdown.style.display = '';
}

pelangganSearchEl.addEventListener('focus', () => renderPelangganDropdown(pelangganSearchEl.value));
pelangganSearchEl.addEventListener('input', () => {
    pelangganIdEl.value = '';
    selectedPelanggan = null;
    btnClearPelanggan.style.display = 'none';
    pelangganInfoEl.textContent = '';
    renderPelangganDropdown(pelangganSearchEl.value);
});
btnClearPelanggan.addEventListener('click', () => {
    pelangganIdEl.value = '';
    selectedPelanggan = null;
    pelangganSearchEl.value = '';
    btnClearPelanggan.style.display = 'none';
    pelangganInfoEl.textContent = '';
    pelangganSearchEl.focus();
    renderPelangganDropdown('');
});
document.addEventListener('click', (e) => {
    if (!pelangganSearchEl.contains(e.target) && !pelangganDropdown.contains(e.target)) {
        pelangganDropdown.style.display = 'none';
    }
});

// --- 2. Pencarian & Filter Katalog Layanan ---
const layananSearchEl = document.getElementById('layanan-search');
let activeKategori = 'semua';

function filterKatalog() {
    const q = layananSearchEl.value.trim().toLowerCase();
    let visible = 0;
    document.querySelectorAll('.layanan-card-wrap').forEach(el => {
        const matchNama = el.dataset.nama.includes(q);
        const matchKat = activeKategori === 'semua' || el.dataset.kategori === activeKategori;
        const show = matchNama && matchKat;
        el.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('katalog-kosong').style.display = visible === 0 ? '' : 'none';
}

layananSearchEl.addEventListener('input', filterKatalog);
document.querySelectorAll('.filter-kat').forEach(btn => {
    btn.addEventListener('click', () => {
        activeKategori = btn.dataset.kat;
        document.querySelectorAll('.filter-kat').forEach(b => {
            b.classList.remove('btn-primary');
            b.classList.add('btn-outline-primary');
        });
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary');
        filterKatalog();
    });
});

// --- 3. Keranjang Cucian ---
const container = document.getElementById('items-container');
const cartEmpty = document.getElementById('cart-empty');
const badgeCount = document.getElementById('badge-item-count');
const cbAntar = document.getElementById('is_antar_jemput');
const wrapAntar = document.getElementById('wrap-antar-jemput');
const alamatEl = document.getElementById('alamat_antar_jemput');
const jarakEl = document.getElementById('jarak_km');
const ongkirEl = document.getElementById('biaya_antar_jemput');
const infoOngkir = document.getElementById('info-ongkir');
const infoJarak = document.getElementById('info-jarak');
const linkGmaps = document.getElementById('link-gmaps');
const tujuanLatEl = document.getElementById('tujuan_lat_snapshot');
const tujuanLngEl = document.getElementById('tujuan_lng_snapshot');
const wrapMetode = document.getElementById('wrap-metode');

let itemIdx = 0;
let ongkirManualEdited = false;

function bulatkanBerat(val) {
    return Math.ceil(val * 2 - 1e-9) / 2;
}

function formatRp(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

function tambahKeKeranjang(layananId, jumlahDefault = null) {
    const l = layananById[String(layananId)];
    if (!l) return;

    const idx = itemIdx++;
    const isKiloan = l.kategori === 'kiloan';
    const satuan = isKiloan ? 'kg' : 'potong';
    const initVal = jumlahDefault !== null ? jumlahDefault : (isKiloan ? 2 : 1);

    const row = document.createElement('div');
    row.className = 'border rounded p-2 mb-2 bg-light item-row';
    row.dataset.kategori = l.kategori;
    row.dataset.harga = l.harga;

    row.innerHTML = `
        <input type="hidden" name="items[${idx}][layanan_id]" value="${l.id}">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
            <div>
                <div class="fw-semibold small">${l.nama_layanan}</div>
                <div class="small text-muted">${formatRp(l.harga)} / ${satuan}</div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 btn-remove" title="Hapus"><i class="bi bi-trash"></i></button>
        </div>
        <div class="row g-2 align-items-center">
            <div class="col-7">
                <div class="input-group input-group-sm">
                    <input type="number" step="${isKiloan ? '0.1' : '1'}" min="${isKiloan ? '0.1' : '1'}" name="items[${idx}][jumlah]" class="form-control item-jumlah" value="${initVal}" required>
                    <span class="input-group-text">${satuan}</span>
                </div>
                <div class="small item-note mt-1"></div>
            </div>
            <div class="col-5 text-end">
                <strong class="item-subtotal text-primary">Rp 0</strong>
            </div>
        </div>
    `;

    row.querySelector('.item-jumlah').addEventListener('input', hitungTotal);
    row.querySelector('.btn-remove').addEventListener('click', () => {
        row.remove();
        hitungTotal();
    });

    container.appendChild(row);
    hitungTotal();
}

function hitungTotal() {
    const rows = container.querySelectorAll('.item-row');
    cartEmpty.style.display = rows.length === 0 ? '' : 'none';
    badgeCount.textContent = `${rows.length} item`;

    let subtotal = 0;
    let totalBeratKiloan = 0;

    rows.forEach(row => {
        const kategori = row.dataset.kategori;
        const harga = parseInt(row.dataset.harga || 0);
        const jumlahEl = row.querySelector('.item-jumlah');
        const noteEl = row.querySelector('.item-note');
        const subEl = row.querySelector('.item-subtotal');
        const val = parseFloat(jumlahEl.value || 0);

        if (val <= 0) {
            noteEl.textContent = '';
            subEl.textContent = 'Rp 0';
            return;
        }

        if (kategori === 'kiloan') {
            if (val < 2) {
                noteEl.innerHTML = '<span class="text-danger fw-semibold">Minimal 2 kg!</span>';
                subEl.textContent = 'Rp 0';
                return;
            }
            const bulat = bulatkanBerat(val);
            totalBeratKiloan += bulat;
            const sub = Math.round(bulat * harga);
            subtotal += sub;
            noteEl.innerHTML = `<span class="text-muted">Dibulatkan: <strong>${bulat} kg</strong></span>`;
            subEl.textContent = formatRp(sub);
        } else {
            const qty = Math.floor(val);
            const sub = qty * harga;
            subtotal += sub;
            noteEl.innerHTML = `<span class="text-muted">${qty} potong</span>`;
            subEl.textContent = formatRp(sub);
        }
    });

    let ongkir = 0;
    if (cbAntar.checked) {
        const jarak = parseFloat(jarakEl.value || 0);
        if (jarakEl.value !== '' && jarak <= 2 && totalBeratKiloan >= 5) {
            ongkir = 0;
            ongkirEl.value = 0;
            ongkirEl.readOnly = true;
            infoOngkir.innerHTML = '<span class="text-success fw-semibold">Gratis (&le; 2 km &amp; &ge; 5 kg)</span>';
        } else {
            ongkirEl.readOnly = false;
            const match = tarifJarakList.find(t => parseFloat(t.jarak_km) === jarak);
            if (match && !ongkirManualEdited) {
                ongkirEl.value = match.biaya;
                infoOngkir.innerHTML = '<span class="text-primary">Dari master tarif jarak</span>';
            } else if (!match && jarakEl.value !== '') {
                infoOngkir.innerHTML = '<span class="text-muted">Isi ongkir manual</span>';
            } else {
                infoOngkir.textContent = '';
            }
            ongkir = parseInt(ongkirEl.value || 0);
        }
    }

    document.getElementById('txt-subtotal').textContent = formatRp(subtotal);
    document.getElementById('txt-ongkir').textContent = formatRp(ongkir);
    document.getElementById('txt-total').textContent = formatRp(subtotal + ongkir);
}

// --- 4. Antar-Jemput & Hitung Jarak Otomatis ---
function haversineKm(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLon = (lon2 - lon1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

async function hitungJarakOtomatis() {
    if (!cbAntar.checked) return;
    const pLat = selectedPelanggan?.latitude;
    const pLng = selectedPelanggan?.longitude;
    tujuanLatEl.value = pLat || '';
    tujuanLngEl.value = pLng || '';

    if (!laundryLat || !laundryLng) {
        infoJarak.innerHTML = '<span class="text-warning">Atur pin laundry di <a href="{{ route('pengaturan.index') }}">Pengaturan</a>.</span>';
        linkGmaps.style.display = 'none';
        return;
    }
    if (!pLat || !pLng) {
        infoJarak.textContent = 'Pelanggan belum punya pin peta (isi jarak manual).';
        linkGmaps.style.display = 'none';
        return;
    }

    linkGmaps.href = `https://www.google.com/maps/dir/?api=1&origin=${laundryLat},${laundryLng}&destination=${pLat},${pLng}`;
    linkGmaps.style.display = '';
    infoJarak.textContent = 'Menghitung jarak jalan...';

    try {
        const url = `https://router.project-osrm.org/route/v1/driving/${laundryLng},${laundryLat};${pLng},${pLat}?overview=false`;
        const res = await fetch(url);
        const json = await res.json();
        if (json.code === 'Ok' && json.routes?.length) {
            const km = (json.routes[0].distance / 1000).toFixed(1);
            jarakEl.value = km;
            ongkirManualEdited = false;
            infoJarak.innerHTML = `<span class="text-success">Jarak jalan: <strong>${km} km</strong></span>`;
            hitungTotal();
            return;
        }
    } catch (e) {}

    const kmFallback = haversineKm(parseFloat(laundryLat), parseFloat(laundryLng), parseFloat(pLat), parseFloat(pLng)).toFixed(1);
    jarakEl.value = kmFallback;
    ongkirManualEdited = false;
    infoJarak.innerHTML = `<span class="text-info">Estimasi jarak: <strong>${kmFallback} km</strong></span>`;
    hitungTotal();
}

cbAntar.addEventListener('change', () => {
    wrapAntar.style.display = cbAntar.checked ? '' : 'none';
    if (cbAntar.checked) {
        if (!alamatEl.value.trim() && selectedPelanggan) {
            alamatEl.value = selectedPelanggan.alamat || '';
        }
        hitungJarakOtomatis();
    }
    hitungTotal();
});
jarakEl.addEventListener('input', () => {
    ongkirManualEdited = false;
    hitungTotal();
});
ongkirEl.addEventListener('input', () => {
    ongkirManualEdited = true;
    hitungTotal();
});

document.querySelectorAll('input[name="waktu_bayar"]').forEach(r => {
    r.addEventListener('change', () => {
        wrapMetode.style.display = document.getElementById('bayar_depan').checked ? '' : 'none';
    });
});

document.getElementById('form-order').addEventListener('submit', (e) => {
    if (!pelangganIdEl.value) {
        e.preventDefault();
        alert('Silakan pilih pelanggan terlebih dahulu.');
        pelangganSearchEl.focus();
        return;
    }
    if (container.querySelectorAll('.item-row').length === 0) {
        e.preventDefault();
        alert('Silakan tambahkan minimal 1 layanan/barang dari katalog.');
    }
});

// Inisialisasi state awal
wrapAntar.style.display = cbAntar.checked ? '' : 'none';
wrapMetode.style.display = document.getElementById('bayar_depan').checked ? '' : 'none';

if (pelangganIdEl.value) {
    const initialP = pelangganList.find(p => String(p.id) === String(pelangganIdEl.value));
    if (initialP) pilihPelanggan(initialP, false);
}
if (Array.isArray(oldItems) && oldItems.length > 0) {
    oldItems.forEach(item => tambahKeKeranjang(item.layanan_id, item.jumlah));
}

@unless(old('tanggal_masuk'))
(function() {
    const now = new Date();
    const pad = n => String(n).padStart(2, '0');
    document.getElementById('tanggal_masuk').value = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
})();
@endunless
</script>
@endpush

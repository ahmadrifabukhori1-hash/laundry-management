@php
    if ($order->status === 'diambil') {
        $judulDokumen = 'Struk Pengambilan';
        $bannerStatus = '*** STRUK PENGAMBILAN (SELESAI) ***';
    } elseif ($order->lunas) {
        $judulDokumen = 'Struk Lunas';
        $bannerStatus = '*** STRUK LUNAS ***';
    } else {
        $judulDokumen = 'Nota Pengambilan';
        $bannerStatus = '*** NOTA PENGAMBILAN ***';
    }
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judulDokumen }} {{ $order->kode_order }}</title>
    <style>
        body { font-family: monospace; max-width: 340px; margin: 16px auto; font-size: 13px; padding: 0 8px; }
        h3, p { text-align: center; margin: 3px 0; }
        .status-box { text-align: center; font-weight: bold; border: 1px solid #000; padding: 4px; margin: 8px 0; }
        hr { border: 0; border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        td:last-child { text-align: right; }
        .clause { font-size: 11px; text-align: center; border-top: 1px dashed #000; padding-top: 8px; margin-top: 8px; }
        .btn { display: block; margin: 16px auto; padding: 8px 18px; cursor: pointer; }
        @media print { .btn { display: none; } body { margin: 0 auto; } }
    </style>
</head>
<body>
    <h3>{{ strtoupper($pengaturan->nama_laundry) }}</h3>
    @if($pengaturan->alamat)<p>{{ $pengaturan->alamat }}</p>@endif
    @if($pengaturan->no_telp)<p>Telp: {{ $pengaturan->no_telp }}</p>@endif
    <p>Buka: {{ $pengaturan->jam_operasional }}</p>

    <div class="status-box">{{ $bannerStatus }}</div>

    <table>
        <tr><td>Kode</td><td>{{ $order->kode_order }}</td></tr>
        <tr><td>Masuk</td><td>{{ $order->tanggal_masuk->format('d/m/Y H:i') }}</td></tr>
        @if($order->tanggal_selesai)
            <tr><td>Selesai</td><td>{{ $order->tanggal_selesai->format('d/m/Y H:i') }}</td></tr>
        @elseif($order->estimasi_selesai)
            <tr><td>Estimasi</td><td>{{ $order->estimasi_selesai->format('d/m/Y H:i') }}</td></tr>
        @endif
        @if($order->tanggal_ambil)
            <tr><td>Diambil</td><td>{{ $order->tanggal_ambil->format('d/m/Y H:i') }}</td></tr>
        @endif
        <tr><td>Pelanggan</td><td>{{ $order->nama_pelanggan_snapshot }}</td></tr>
        <tr><td>Kasir Terima</td><td>{{ $order->nama_karyawan_terima_snapshot }} ({{ $order->shift_terima_snapshot }})</td></tr>
        @if($order->nama_karyawan_bayar_snapshot)
            <tr><td>Kasir Bayar</td><td>{{ $order->nama_karyawan_bayar_snapshot }}</td></tr>
        @endif
        @if($order->nama_karyawan_ambil_snapshot)
            <tr><td>Kasir Serah</td><td>{{ $order->nama_karyawan_ambil_snapshot }}</td></tr>
        @endif
    </table>

    <hr>
    <table>
        @foreach($order->items as $item)
            <tr><td colspan="2"><strong>{{ $item->nama_layanan_snapshot }}</strong></td></tr>
            <tr>
                <td>
                    {{ rtrim(rtrim($item->qty_final, '0'), '.') }} {{ $item->satuan_label }}
                    x Rp {{ number_format($item->harga_satuan_snapshot, 0, ',', '.') }}
                </td>
                <td>Rp {{ number_format($item->subtotal_snapshot, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        @if($order->is_antar_jemput)
            <tr>
                <td>Antar-Jemput ({{ rtrim(rtrim($order->jarak_km, '0'), '.') }} km)</td>
                <td>{{ $order->biaya_antar_jemput_snapshot == 0 ? 'GRATIS' : 'Rp ' . number_format($order->biaya_antar_jemput_snapshot, 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <hr>
    <table>
        <tr><td><strong>TOTAL</strong></td><td><strong>Rp {{ number_format($order->total_harga_snapshot, 0, ',', '.') }}</strong></td></tr>
        <tr><td>Dibayar</td><td>Rp {{ number_format($order->total_dibayar, 0, ',', '.') }}</td></tr>
        <tr><td>Status Bayar</td><td><strong>{{ $order->lunas ? 'LUNAS' : 'SISA Rp ' . number_format($order->sisa, 0, ',', '.') }}</strong></td></tr>
    </table>

    <div class="clause">
        <strong>PERHATIAN:</strong><br>
        {{ $pengaturan->catatan_nota }}
    </div>

    <p style="margin-top:8px;">Terima kasih</p>
    <button class="btn" onclick="window.print()">Cetak {{ $judulDokumen }}</button>
</body>
</html>

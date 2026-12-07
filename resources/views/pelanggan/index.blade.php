@extends('layouts.laundry')
@section('title', 'Data Pelanggan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Pelanggan</h4>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

<form method="GET" class="input-group mb-3">
    <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari nama / no. HP">
    <button class="btn btn-outline-secondary">Cari</button>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nama</th><th>No. HP</th><th>Alamat</th><th style="width:150px">Aksi</th></tr></thead>
            <tbody>
            @forelse($data as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>{{ $p->alamat }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                        <form method="POST" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Data tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $data->links('pagination::bootstrap-5') }}</div>
@endsection
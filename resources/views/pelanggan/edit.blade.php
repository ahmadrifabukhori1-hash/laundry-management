@extends('layouts.laundry')
@section('title', 'Ubah Pelanggan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Ubah Data Pelanggan</h4>
        <small class="text-muted">Perbarui informasi kontak, alamat, atau titik lokasi rumah pelanggan.</small>
    </div>
    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<form method="POST" action="{{ route('pelanggan.update', $pelanggan) }}">
    @method('PUT')
    @include('pelanggan._form')
</form>
@endsection

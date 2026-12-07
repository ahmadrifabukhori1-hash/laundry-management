@extends('layouts.laundry')
@section('title', 'Tambah Pelanggan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="mb-0"><i class="bi bi-person-plus-fill text-primary me-2"></i>Tambah Pelanggan Baru</h4>
        <small class="text-muted">
            @if(request('return_to') === 'orders.create')
                Setelah disimpan, Anda akan langsung kembali ke halaman Order Baru.
            @else
                Lengkapi identitas pelanggan dan tandai titik rumah di peta untuk hitung jarak otomatis.
            @endif
        </small>
    </div>
    <a href="{{ request('return_to') === 'orders.create' ? route('orders.create') : route('pelanggan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<form method="POST" action="{{ route('pelanggan.store') }}">
    @include('pelanggan._form')
</form>
@endsection

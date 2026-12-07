@extends('layouts.laundry')
@section('title', 'Ubah Layanan')
@section('content')
<div class="card shadow-sm col-md-6"><div class="card-body">
    <h5 class="mb-3">Ubah Layanan</h5>
    <form method="POST" action="{{ route('layanan.update', $layanan) }}">
        @method('PUT')
        @include('layanan._form')
    </form>
</div></div>
@endsection
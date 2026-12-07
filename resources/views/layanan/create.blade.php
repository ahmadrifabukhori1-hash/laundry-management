@extends('layouts.laundry')
@section('title', 'Tambah Layanan')
@section('content')
<div class="card shadow-sm col-md-6"><div class="card-body">
    <h5 class="mb-3">Tambah Layanan</h5>
    <form method="POST" action="{{ route('layanan.store') }}">
        @include('layanan._form')
    </form>
</div></div>
@endsection
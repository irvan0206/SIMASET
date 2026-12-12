@extends('layouts.app')
@section('title', 'Tambah Lokasi')

@section('content')
<h4 class="mb-3">Tambah Lokasi</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        @include('locations._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
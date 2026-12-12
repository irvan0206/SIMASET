@extends('layouts.app')
@section('title', 'Tambah Pemeliharaan')

@section('content')
<h4 class="mb-3">Tambah Pemeliharaan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('maintenances.store') }}" method="POST">
        @csrf
        @include('maintenances._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
@extends('layouts.app')
@section('title', 'Tambah Aset')

@section('content')
<h4 class="mb-3">Tambah Aset</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('assets.store') }}" method="POST">
        @csrf
        @include('assets._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('assets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
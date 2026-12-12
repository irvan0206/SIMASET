@extends('layouts.app')
@section('title', 'Edit Lokasi')

@section('content')
<h4 class="mb-3">Edit Lokasi</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf @method('PUT')
        @include('locations._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
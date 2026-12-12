@extends('layouts.app')
@section('title', 'Edit Pemeliharaan')

@section('content')
<h4 class="mb-3">Edit Pemeliharaan</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('maintenances.update', $maintenance) }}" method="POST">
        @csrf @method('PUT')
        @include('maintenances._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
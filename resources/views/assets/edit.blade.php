@extends('layouts.app')
@section('title', 'Edit Aset')

@section('content')
<h4 class="mb-3">Edit Aset</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('assets.update', $asset) }}" method="POST">
        @csrf @method('PUT')
        @include('assets._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('assets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
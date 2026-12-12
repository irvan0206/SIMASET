@extends('layouts.app')
@section('title', 'Tambah Supplier')

@section('content')
<h4 class="mb-3">Tambah Supplier</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        @include('suppliers._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
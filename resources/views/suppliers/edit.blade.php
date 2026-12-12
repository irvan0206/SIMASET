@extends('layouts.app')
@section('title', 'Edit Supplier')

@section('content')
<h4 class="mb-3">Edit Supplier</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
        @csrf @method('PUT')
        @include('suppliers._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<h4 class="mb-3">Edit Kategori</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        @include('categories._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
@extends('layouts.app')
@section('title', 'Edit User')

@section('content')
<h4 class="mb-3">Edit User</h4>
<div class="card"><div class="card-body">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        @include('users._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
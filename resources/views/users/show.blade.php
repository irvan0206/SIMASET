@extends('layouts.app')
@section('title', 'Detail User')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>User: {{ $user->name }}</h4>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card"><div class="card-body">
    <p class="mb-1"><strong>Nama:</strong> {{ $user->name }}</p>
    <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
    <p class="mb-0"><strong>Terdaftar:</strong> {{ $user->created_at->format('d M Y') }}</p>
</div></div>
@endsection
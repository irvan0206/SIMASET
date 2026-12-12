@extends('layouts.app')
@section('title', 'Detail Lokasi')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Lokasi: {{ $location->name }}</h4>
    <a href="{{ route('locations.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-4"><div class="card-body">
    <p class="mb-1"><strong>Gedung:</strong> {{ $location->building }}</p>
    <p class="mb-0"><strong>Lantai:</strong> {{ $location->floor ?? '-' }}</p>
</div></div>

<div class="card">
    <h5 class="card-header">Daftar Aset ({{ $location->assets->count() }})</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Kondisi</th></tr></thead>
            <tbody>
                @forelse ($location->assets as $a)
                <tr>
                    <td>{{ $a->asset_code }}</td>
                    <td>{{ $a->name }}</td>
                    <td>{{ $a->category->name }}</td>
                    <td>{{ $a->condition }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada aset.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
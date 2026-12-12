@extends('layouts.app')
@section('title', 'Detail Pemeliharaan')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Pemeliharaan: {{ $maintenance->maintenance_code }}</h4>
    <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card"><div class="card-body">
    <p class="mb-1"><strong>Aset:</strong> {{ $maintenance->asset->asset_code }} - {{ $maintenance->asset->name }}</p>
    <p class="mb-1"><strong>Tanggal Servis:</strong> {{ $maintenance->maintenance_date->format('d M Y') }}</p>
    <p class="mb-1"><strong>Biaya:</strong> Rp {{ number_format($maintenance->cost, 0, ',', '.') }}</p>
    <p class="mb-1"><strong>Petugas:</strong> {{ $maintenance->user->name }}</p>
    <p class="mb-0"><strong>Keterangan:</strong> {{ $maintenance->description }}</p>
</div></div>
@endsection
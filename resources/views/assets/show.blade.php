@extends('layouts.app')
@section('title', 'Detail Aset')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Aset: {{ $asset->name }}</h4>
    <a href="{{ route('assets.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-4"><div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <p class="mb-1"><strong>Kode Aset:</strong> {{ $asset->asset_code }}</p>
            <p class="mb-1"><strong>Kategori:</strong> {{ $asset->category->name }}</p>
            <p class="mb-1"><strong>Lokasi:</strong> {{ $asset->location->name }}</p>
            <p class="mb-0"><strong>Supplier:</strong> {{ $asset->supplier->name }}</p>
        </div>
        <div class="col-md-6">
            <p class="mb-1"><strong>Tanggal Pengadaan:</strong> {{ $asset->purchase_date->format('d M Y') }}</p>
            <p class="mb-1"><strong>Harga Beli:</strong> Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</p>
            <p class="mb-0"><strong>Kondisi:</strong> {{ $asset->condition }}</p>
        </div>
    </div>
</div></div>

<div class="card">
    <h5 class="card-header">Riwayat Pemeliharaan ({{ $asset->maintenances->count() }})</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Biaya</th><th>Keterangan</th><th>Petugas</th></tr></thead>
            <tbody>
                @forelse ($asset->maintenances as $m)
                <tr>
                    <td>{{ $m->maintenance_code }}</td>
                    <td>{{ $m->maintenance_date->format('d M Y') }}</td>
                    <td>Rp {{ number_format($m->cost, 0, ',', '.') }}</td>
                    <td>{{ $m->description }}</td>
                    <td>{{ $m->user->name }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat pemeliharaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
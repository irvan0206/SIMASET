@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Kartu statistik --}}
<div class="row mb-4">
    @php
        $stats = [
            ['label' => 'Total Kategori',     'value' => $totalCategories,   'icon' => 'bx-category', 'color' => 'primary'],
            ['label' => 'Total Lokasi',       'value' => $totalLocations,    'icon' => 'bx-map',      'color' => 'success'],
            ['label' => 'Total Aset',         'value' => $totalAssets,       'icon' => 'bx-package',  'color' => 'warning'],
            ['label' => 'Total Pemeliharaan', 'value' => $totalMaintenances, 'icon' => 'bx-wrench',   'color' => 'danger'],
        ];
    @endphp

    @foreach ($stats as $s)
    <div class="col-lg-3 col-md-6 col-12 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-semibold d-block mb-1">{{ $s['label'] }}</span>
                        <h3 class="card-title mb-0">{{ $s['value'] }}</h3>
                    </div>
                    <div class="avatar flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-{{ $s['color'] }}" style="width:52px;height:52px;">
                            <i class="bx {{ $s['icon'] }} bx-md"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- 5 pemeliharaan terbaru --}}
<div class="card">
    <h5 class="card-header">5 Pemeliharaan Aset Terbaru</h5>
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Aset</th>
                    <th>Tanggal</th>
                    <th>Biaya</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse ($latestMaintenances as $m)
                <tr>
                    <td>{{ $m->maintenance_code }}</td>
                    <td>{{ $m->asset->name }}</td>
                    <td>{{ $m->maintenance_date->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($m->cost, 0, ',', '.') }}</td>
                    <td>{{ $m->user->name }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada data pemeliharaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
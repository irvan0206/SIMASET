@extends('layouts.app')
@section('title', 'Pemeliharaan Aset')

@section('content')
<x-card title="Pemeliharaan Aset">
    <x-slot:actions>
        <a href="{{ route('maintenances.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Kode', 'Aset', 'Tanggal', 'Biaya', 'Petugas', 'Aksi']">
        @forelse ($maintenances as $m)
        <tr>
            <td>{{ $maintenances->firstItem() + $loop->index }}</td>
            <td>{{ $m->maintenance_code }}</td>
            <td>{{ $m->asset->name }}</td>
            <td>{{ $m->maintenance_date->format('d M Y') }}</td>
            <td>Rp {{ number_format($m->cost, 0, ',', '.') }}</td>
            <td>{{ $m->user->name }}</td>
            <td>
                <a href="{{ route('maintenances.show', $m) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('maintenances.edit', $m) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('maintenances.destroy', $m) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus data pemeliharaan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $maintenances->links() }}</div>
</x-card>
@endsection
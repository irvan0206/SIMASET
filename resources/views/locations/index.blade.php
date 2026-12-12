@extends('layouts.app')
@section('title', 'Lokasi / Ruangan')

@section('content')
<x-card title="Lokasi / Ruangan">
    <x-slot:actions>
        <a href="{{ route('locations.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Nama', 'Gedung', 'Lantai', 'Jumlah Aset', 'Aksi']">
        @forelse ($locations as $l)
        <tr>
            <td>{{ $locations->firstItem() + $loop->index }}</td>
            <td>{{ $l->name }}</td>
            <td>{{ $l->building }}</td>
            <td>{{ $l->floor ?? '-' }}</td>
            <td>{{ $l->assets_count }}</td>
            <td>
                <a href="{{ route('locations.show', $l) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('locations.edit', $l) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('locations.destroy', $l) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus lokasi ini? Aset terkait ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $locations->links() }}</div>
</x-card>
@endsection
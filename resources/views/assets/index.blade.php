@extends('layouts.app')
@section('title', 'Aset Inventaris')

@section('content')
<x-card title="Data Aset Inventaris">
    <x-slot:actions>
        <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Kode', 'Nama', 'Kategori', 'Lokasi', 'Supplier', 'Kondisi', 'Aksi']">
        @forelse ($assets as $a)
        <tr>
            <td>{{ $assets->firstItem() + $loop->index }}</td>
            <td>{{ $a->asset_code }}</td>
            <td>{{ $a->name }}</td>
            <td>{{ $a->category->name }}</td>
            <td>{{ $a->location->name }}</td>
            <td>{{ $a->supplier->name }}</td>
            <td>{{ $a->condition }}</td>
            <td>
                <a href="{{ route('assets.show', $a) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('assets.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('assets.destroy', $a) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus aset ini? Riwayat pemeliharaannya ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $assets->links() }}</div>
</x-card>
@endsection
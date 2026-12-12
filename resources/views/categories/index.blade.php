@extends('layouts.app')
@section('title', 'Kategori Aset')

@section('content')
<x-card title="Kategori Aset">
    <x-slot:actions>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Nama', 'Slug', 'Jumlah Aset', 'Aksi']">
        @forelse ($categories as $c)
        <tr>
            <td>{{ $categories->firstItem() + $loop->index }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->slug }}</td>
            <td>{{ $c->assets_count }}</td>
            <td>
                <a href="{{ route('categories.show', $c) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('categories.destroy', $c) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus kategori ini? Aset terkait ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $categories->links() }}</div>
</x-card>
@endsection
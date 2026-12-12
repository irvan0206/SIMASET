@extends('layouts.app')
@section('title', 'Supplier')

@section('content')
<x-card title="Data Supplier">
    <x-slot:actions>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Nama Vendor', 'Kontak Person', 'Telepon', 'Jumlah Aset', 'Aksi']">
        @forelse ($suppliers as $s)
        <tr>
            <td>{{ $suppliers->firstItem() + $loop->index }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->contact_person }}</td>
            <td>{{ $s->phone }}</td>
            <td>{{ $s->assets_count }}</td>
            <td>
                <a href="{{ route('suppliers.show', $s) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('suppliers.destroy', $s) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus supplier ini? Aset terkait ikut terhapus.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $suppliers->links() }}</div>
</x-card>
@endsection
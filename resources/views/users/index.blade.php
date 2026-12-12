@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
<x-card title="Manajemen Pengguna">
    <x-slot:actions>
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">+ Tambah</a>
    </x-slot:actions>

    <x-table :headers="['#', 'Nama', 'Email', 'Aksi']">
        @forelse ($users as $u)
        <tr>
            <td>{{ $users->firstItem() + $loop->index }}</td>
            <td>{{ $u->name }} @if ($u->id === Auth::id()) <span class="badge bg-label-primary">Anda</span> @endif</td>
            <td>{{ $u->email }}</td>
            <td>
                <a href="{{ route('users.show', $u) }}" class="btn btn-sm btn-info">Detail</a>
                <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus user ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
    </x-table>

    <div class="mt-3">{{ $users->links() }}</div>
</x-card>
@endsection
@extends('layouts.app')
@section('title', 'Detail Supplier')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Supplier: {{ $supplier->name }}</h4>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card mb-4"><div class="card-body">
    <p class="mb-1"><strong>Kontak Person:</strong> {{ $supplier->contact_person }}</p>
    <p class="mb-1"><strong>Telepon:</strong> {{ $supplier->phone }}</p>
    <p class="mb-0"><strong>Alamat:</strong> {{ $supplier->address }}</p>
</div></div>

<div class="card">
    <h5 class="card-header">Aset yang Dipasok ({{ $supplier->assets->count() }})</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Kondisi</th></tr></thead>
            <tbody>
                @forelse ($supplier->assets as $a)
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
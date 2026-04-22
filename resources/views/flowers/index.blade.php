@extends('layouts.master')

@section('content')
<style>
    .table-sticky-wrapper {
        max-height: 520px;
        overflow: auto;
    }

    .table-sticky-wrapper thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f8f9fa;
        box-shadow: inset 0 -1px 0 #dee2e6;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3 d-flex align-items-center justify-content-between">
                        <div class="col-lg-6">
                            <h5 class="card-title d-flex align-items-center gap-2"> List Bunga </h5>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-end">
                            <a href="{{ route('flowers.create') }}" class="btn btn-primary text-end d-flex align-items-center gap-2">
                                <iconify-icon icon="mdi:plus"></iconify-icon> Tambah Bunga
                            </a>
                        </div>  
                    </div>
                    <form action="{{ route('flowers.index') }}" method="get" class="row g-2 mb-3">
                        <div class="col-md-6">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search ?? '' }}"
                                class="form-control"
                                placeholder="Cari nama bunga atau deskripsi..."
                            >
                        </div>
                        <div class="col-md-auto">
                            <button type="submit" class="btn btn-info text-white">Search</button>
                        </div>
                        @if(!empty($search))
                            <div class="col-md-auto">
                                <a href="{{ route('flowers.index') }}" class="btn btn-outline-secondary">Reset</a>
                            </div>
                        @endif
                    </form>
                    <div id="flower-list" class="table-responsive table-sticky-wrapper">
                        <table class="table align-middle table-hover">
                            <thead>
                                <tr class="table-light">
                                    <th scope="col">No</th>
                                    <th scope="col">Nama Bunga</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Gambar</th>
                                    <th scope="col" class="text-center">Stok</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($flowers as $flower)
                                    <tr>
                                        <th scope="row">{{ $flowers->firstItem() + $loop->index }}</th>
                                        <td class="fw-semibold">{{ $flower->name }}</td>
                                        <td>Rp {{ number_format($flower->price, 0, ',', '.') }}</td>
                                        <td>
                                            <img src="{{ $flower->image }}" alt="{{ $flower->name }}" class="rounded" width="60" height="60">
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ $flower->stock }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('flowers.edit', $flower->id) }}" class="btn btn-link text-warning">
                                                <iconify-icon icon="mdi:pencil"></iconify-icon>
                                            </a>
                                            <a href="{{ route('flowers.destroy', $flower->id) }}" class="btn btn-link text-danger">
                                                <iconify-icon icon="mdi:delete"></iconify-icon>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Data bunga belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                        <small class="text-muted">
                            Menampilkan {{ $flowers->firstItem() ?? 0 }} - {{ $flowers->lastItem() ?? 0 }}
                            dari {{ $flowers->total() }} data
                        </small>
                        {{ $flowers->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
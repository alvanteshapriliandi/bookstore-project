@extends('layouts.master')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 class="card-title d-flex align-items-center gap-2 mb-4"> Tambah Bunga </h5>
                        </div> 
                    </div>
                    <div id="flower-list">
                        <form action="{{ route('flowers.store') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Nama Bunga <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="price" class="form-label">Harga <span class="text-danger">*</span></label>
                                        <input type="number" name="price" id="price" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                        <textarea name="description" id="description" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="image" class="form-label">Gambar <span class="text-danger">*</span></label>
                                        <input type="file" name="image" id="image" class="form-control" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-group">
                                        <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                                        <input type="number" name="stock" id="stock" class="form-control" required>
                                    </div>
                                </div>  
                            </div>
                            <div class="row">
                                <div class="col">
                                    <a href="{{ route('flowers.index') }}" class="btn btn-secondary">
                                        <span class="d-flex align-items-center gap-2">
                                            <iconify-icon icon="mdi:arrow-left"></iconify-icon>
                                            Kembali
                                        </span>
                                    </a>
                                </div>
                                <div class="col d-flex justify-content-end">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                                            <iconify-icon icon="mdi:content-save"></iconify-icon>
                                            Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
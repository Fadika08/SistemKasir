@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                {{-- FORM UTAMA --}}
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Informasi Produk</h5>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select name="category_id" id="category_id" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="supplier_id" class="form-label">Supplier</label>
                                    <select name="supplier_id" id="supplier_id" class="form-select">
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="code" class="form-label">Kode Produk <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="code"
                                           id="code"
                                           class="form-control"
                                           value="{{ old('code') }}"
                                           placeholder="Contoh: PRD001"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           class="form-control"
                                           value="{{ old('name') }}"
                                           placeholder="Masukkan nama produk"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="purchase_price" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number"
                                               name="purchase_price"
                                               id="purchase_price"
                                               class="form-control"
                                               value="{{ old('purchase_price', 0) }}"
                                               min="0"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="selling_price" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number"
                                               name="selling_price"
                                               id="selling_price"
                                               class="form-control"
                                               value="{{ old('selling_price', 0) }}"
                                               min="0"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="stock"
                                           id="stock"
                                           class="form-control"
                                           value="{{ old('stock', 0) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="minimum_stock" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                                    <input type="number"
                                           name="minimum_stock"
                                           id="minimum_stock"
                                           class="form-control"
                                           value="{{ old('minimum_stock', 5) }}"
                                           min="0"
                                           required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="unit"
                                           id="unit"
                                           class="form-control"
                                           value="{{ old('unit', 'pcs') }}"
                                           placeholder="pcs, dus, pack"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="is_active" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="is_active" id="is_active" class="form-select" required>
                                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- GAMBAR PRODUK --}}
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Gambar Produk</h5>
                        </div>

                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="position-relative d-inline-block">
                                    <img id="imagePreview"
                                         src="{{ asset('assets/images/no-image.png') }}"
                                         alt="Preview Gambar"
                                         class="rounded border"
                                         style="width: 180px; height: 180px; object-fit: cover;"
                                         onerror="this.src='https://placehold.co/180x180?text=No+Image'">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Gambar</label>
                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control"
                                       accept="image/png, image/jpg, image/jpeg, image/webp">
                                <small class="text-muted">
                                    Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2MB.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="ri-save-line align-bottom me-1"></i>
                                    Simpan
                                </button>

                                <a href="{{ route('products.index') }}" class="btn btn-light w-100">
                                    <i class="ri-arrow-go-back-line align-bottom me-1"></i>
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function () {
                const file = this.files[0];

                if (file) {
                    imagePreview.src = URL.createObjectURL(file);
                }
            });
        }
    });
</script>
@endpush

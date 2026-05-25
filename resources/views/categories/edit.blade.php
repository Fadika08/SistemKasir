@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Form Edit Kategori</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $category->name) }}" placeholder="Masukkan nama kategori" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi
                            </label>
                            <textarea name="description" id="description" class="form-control" rows="4"
                                placeholder="Masukkan deskripsi kategori">{{ old('description', $category->description) }}</textarea>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line align-bottom me-1"></i>
                                Update
                            </button>

                            <a href="{{ route('categories.index') }}" class="btn btn-light">
                                <i class="ri-arrow-go-back-line align-bottom me-1"></i>
                                Kembali
                            </a>
                        </div>

                    </form>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Kategori</h5>
                </div>

                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-lg mx-auto">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-2">
                                <i class="ri-price-tag-3-line"></i>
                            </div>
                        </div>

                        <h5 class="mt-3 mb-1">
                            {{ $category->name }}
                        </h5>

                        <p class="text-muted mb-0">
                            Kategori Produk
                        </p>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <i class="ri-file-text-line text-muted fs-18"></i>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Deskripsi</h6>
                                <p class="text-muted mb-0">
                                    {{ $category->description ?? 'Belum ada deskripsi.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

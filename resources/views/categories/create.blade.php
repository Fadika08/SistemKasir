@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Form Tambah Kategori</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name') }}" placeholder="Masukkan nama kategori" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi
                            </label>
                            <textarea name="description" id="description" class="form-control" rows="4"
                                placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line align-bottom me-1"></i>
                                Simpan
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
                    <h5 class="card-title mb-0">Informasi</h5>
                </div>

                <div class="card-body">
                    <div class="alert alert-info border-0 mb-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="ri-information-line fs-4"></i>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading">Catatan Kategori</h6>
                                <p class="mb-0">
                                    Kategori digunakan untuk mengelompokkan produk agar data barang lebih mudah dikelola.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

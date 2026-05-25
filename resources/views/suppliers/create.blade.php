@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page-title', 'Tambah Supplier')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Form Tambah Supplier</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('suppliers.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Supplier <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name') }}" placeholder="Masukkan nama supplier" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                No HP
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ri-phone-line"></i>
                                </span>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">
                                Alamat
                            </label>
                            <textarea name="address" id="address" class="form-control" rows="4" placeholder="Masukkan alamat supplier">{{ old('address') }}</textarea>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line align-bottom me-1"></i>
                                Simpan
                            </button>

                            <a href="{{ route('suppliers.index') }}" class="btn btn-light">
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
                                <h6 class="alert-heading">Catatan Supplier</h6>
                                <p class="mb-0">
                                    Data supplier digunakan untuk mencatat sumber produk dan memudahkan pengelolaan stok
                                    masuk.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

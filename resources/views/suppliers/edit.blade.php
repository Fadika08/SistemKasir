@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Form Edit Supplier</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Supplier <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $supplier->name) }}" placeholder="Masukkan nama supplier" required>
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
                                    value="{{ old('phone', $supplier->phone) }}" placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">
                                Alamat
                            </label>
                            <textarea name="address" id="address" class="form-control" rows="4" placeholder="Masukkan alamat supplier">{{ old('address', $supplier->address) }}</textarea>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line align-bottom me-1"></i>
                                Update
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
                    <h5 class="card-title mb-0">Informasi Supplier</h5>
                </div>

                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-lg mx-auto">
                            <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-2">
                                {{ strtoupper(substr($supplier->name, 0, 1)) }}
                            </div>
                        </div>

                        <h5 class="mt-3 mb-1">
                            {{ $supplier->name }}
                        </h5>

                        <p class="text-muted mb-0">
                            Supplier Produk
                        </p>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <i class="ri-phone-line text-muted fs-18"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">No HP</h6>
                                <p class="text-muted mb-0">
                                    {{ $supplier->phone ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <i class="ri-map-pin-line text-muted fs-18"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Alamat</h6>
                                <p class="text-muted mb-0">
                                    {{ $supplier->address ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

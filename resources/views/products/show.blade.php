@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')

    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Gambar Produk</h5>
                </div>

                <div class="card-body text-center">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="img-fluid rounded border" style="width: 260px; height: 260px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light border rounded mx-auto"
                            style="width: 260px; height: 260px;">
                            <div class="text-center text-muted">
                                <i class="ri-image-line fs-1"></i>
                                <p class="mt-2 mb-0">Tidak ada gambar</p>
                            </div>
                        </div>
                    @endif

                    <div class="mt-4">
                        @if ($product->is_active)
                            <span class="badge bg-success-subtle text-success fs-13">
                                Produk Aktif
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger fs-13">
                                Produk Tidak Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0">Detail Produk</h5>

                        <span class="badge bg-primary-subtle text-primary">
                            {{ $product->code }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 220px;" class="text-muted">Kode Produk</th>
                                    <td class="fw-semibold text-primary">
                                        {{ $product->code }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Nama Produk</th>
                                    <td class="fw-semibold">
                                        {{ $product->name }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Kategori</th>
                                    <td>
                                        {{ $product->category?->name ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Supplier</th>
                                    <td>
                                        {{ $product->supplier?->name ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Harga Beli</th>
                                    <td>
                                        Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Harga Jual</th>
                                    <td class="fw-semibold">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Stok</th>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ $product->stock }} {{ $product->unit }}
                                        </span>

                                        @if ($product->stock <= $product->minimum_stock)
                                            <span class="badge bg-danger-subtle text-danger ms-2">
                                                Stok hampir habis
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success ms-2">
                                                Stok aman
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Stok Minimum</th>
                                    <td>
                                        {{ $product->minimum_stock }} {{ $product->unit }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Satuan</th>
                                    <td>
                                        {{ $product->unit }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Status</th>
                                    <td>
                                        @if ($product->is_active)
                                            <span class="badge bg-success-subtle text-success">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
                                                Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                            <i class="ri-pencil-line align-bottom me-1"></i>
                            Edit
                        </a>

                        <a href="{{ route('products.index') }}" class="btn btn-light">
                            <i class="ri-arrow-go-back-line align-bottom me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

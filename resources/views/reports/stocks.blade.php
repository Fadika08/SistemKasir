@extends('layouts.app')

@section('title', 'Laporan Stok Produk')
@section('page-title', 'Laporan Stok Produk')

@section('content')

    <div class="row">
        <div class="col-12">

            {{-- RINGKASAN STOK --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="text-uppercase fw-medium text-muted mb-0">
                                        Produk Stok Hampir Habis
                                    </p>
                                </div>

                                <div class="flex-shrink-0">
                                    <div class="avatar-sm">
                                        <div class="avatar-title bg-danger-subtle text-danger rounded-circle fs-3">
                                            <i class="ri-error-warning-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <h4 class="fs-22 fw-semibold mb-0">
                                    {{ $lowStockProducts }} Produk
                                </h4>
                                <p class="text-muted mb-0 mt-2">
                                    Produk dengan stok kurang dari atau sama dengan stok minimum.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL STOK --}}
            <div class="card">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Laporan Stok Produk</h5>
                        </div>

                        <div class="col-sm-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Produk: {{ $products->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari kode, produk, kategori, supplier..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="stockTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 80px;">Gambar</th>
                                    <th>Kode</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Supplier</th>
                                    <th>Stok</th>
                                    <th>Stok Minimum</th>
                                    <th>Status Stok</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            {{ $products->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}" class="rounded border"
                                                    style="width: 55px; height: 55px; object-fit: cover;">
                                            @else
                                                <div class="avatar-sm">
                                                    <div class="avatar-title bg-light text-muted rounded border">
                                                        <i class="ri-image-line fs-20"></i>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="fw-semibold text-primary">
                                                {{ $product->code }}
                                            </span>
                                        </td>

                                        <td>
                                            <div>
                                                <h6 class="mb-0 fs-14">
                                                    {{ $product->name }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $product->unit }}
                                                </small>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $product->category?->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $product->supplier?->name ?? '-' }}
                                        </td>

                                        <td>
                                            <span class="fw-semibold">
                                                {{ $product->stock }} {{ $product->unit }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $product->minimum_stock }} {{ $product->unit }}
                                        </td>

                                        <td>
                                            @if ($product->stock <= $product->minimum_stock)
                                                <span class="badge bg-danger-subtle text-danger">
                                                    <i class="ri-error-warning-line align-bottom me-1"></i>
                                                    Hampir Habis
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">
                                                    <i class="ri-checkbox-circle-line align-bottom me-1"></i>
                                                    Aman
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Data produk belum tersedia</h5>
                                                <p class="text-muted mb-0">
                                                    Belum ada produk yang dapat ditampilkan pada laporan stok.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchTable');
            const table = document.getElementById('stockTable');

            if (searchInput && table) {
                searchInput.addEventListener('keyup', function() {
                    const keyword = this.value.toLowerCase();
                    const rows = table.querySelectorAll('tbody tr');

                    rows.forEach(function(row) {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(keyword) ? '' : 'none';
                    });
                });
            }
        });
    </script>
@endpush

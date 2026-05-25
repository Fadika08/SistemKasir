@extends('layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Data Produk')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Data Produk</h5>
                        </div>

                        <div class="col-sm-auto">
                            <a href="{{ route('products.create') }}" class="btn btn-success">
                                <i class="ri-add-line align-bottom me-1"></i>
                                Tambah Produk
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari produk, kode, kategori..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-auto ms-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Produk: {{ $products->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="productTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 80px;">Gambar</th>
                                    <th>Kode</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Supplier</th>
                                    <th>Harga Beli</th>
                                    <th>Harga Jual</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th class="text-center" style="width: 180px;">Aksi</th>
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
                                            <div class="fw-medium">
                                                {{ $product->name }}
                                            </div>
                                        </td>

                                        <td>
                                            {{ $product->category?->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $product->supplier?->name ?? '-' }}
                                        </td>

                                        <td>
                                            Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            <span class="fw-semibold">
                                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td>
                                            <div>
                                                <span class="fw-semibold">
                                                    {{ $product->stock }} {{ $product->unit }}
                                                </span>

                                                @if ($product->stock <= $product->minimum_stock)
                                                    <div class="mt-1">
                                                        <span class="badge bg-danger-subtle text-danger">
                                                            Stok hampir habis
                                                        </span>
                                                    </div>
                                                @else
                                                    <div class="mt-1">
                                                        <span class="badge bg-success-subtle text-success">
                                                            Stok aman
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>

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

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('products.show', $product) }}"
                                                    class="btn btn-sm btn-soft-secondary" title="Detail">
                                                    <i class="ri-eye-line"></i>
                                                </a>

                                                <a href="{{ route('products.edit', $product) }}"
                                                    class="btn btn-sm btn-soft-warning" title="Edit">
                                                    <i class="ri-pencil-line"></i>
                                                </a>

                                                <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                    onsubmit="return confirm('Yakin hapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-soft-danger"
                                                        title="Hapus">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Data produk belum tersedia</h5>
                                                <p class="text-muted mb-3">
                                                    Silakan tambahkan produk terlebih dahulu.
                                                </p>

                                                <a href="{{ route('products.create') }}" class="btn btn-success">
                                                    <i class="ri-add-line align-bottom me-1"></i>
                                                    Tambah Produk
                                                </a>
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
            const table = document.getElementById('productTable');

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

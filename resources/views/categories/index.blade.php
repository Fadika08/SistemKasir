@extends('layouts.app')

@section('title', 'Data Kategori')
@section('page-title', 'Data Kategori')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Data Kategori</h5>
                        </div>

                        <div class="col-sm-auto">
                            <a href="{{ route('categories.create') }}" class="btn btn-success">
                                <i class="ri-add-line align-bottom me-1"></i>
                                Tambah Kategori
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari kategori atau deskripsi..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-auto ms-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Kategori: {{ $categories->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="categoryTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td>
                                            {{ $categories->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-xs me-2">
                                                    <div class="avatar-title bg-success-subtle text-success rounded-circle">
                                                        <i class="ri-price-tag-3-line"></i>
                                                    </div>
                                                </div>

                                                <div>
                                                    <h6 class="mb-0 fs-14">
                                                        {{ $category->name }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        Kategori Produk
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($category->description)
                                                <span class="text-muted">
                                                    {{ $category->description }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('categories.edit', $category) }}"
                                                    class="btn btn-sm btn-soft-warning" title="Edit">
                                                    <i class="ri-pencil-line"></i>
                                                </a>

                                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                                    onsubmit="return confirm('Yakin hapus kategori ini?')">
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
                                        <td colspan="4">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Data kategori belum tersedia</h5>
                                                <p class="text-muted mb-3">
                                                    Silakan tambahkan kategori terlebih dahulu.
                                                </p>

                                                <a href="{{ route('categories.create') }}" class="btn btn-success">
                                                    <i class="ri-add-line align-bottom me-1"></i>
                                                    Tambah Kategori
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $categories->links() }}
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
            const table = document.getElementById('categoryTable');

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

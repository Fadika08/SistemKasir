@extends('layouts.app')

@section('title', 'Data Supplier')
@section('page-title', 'Data Supplier')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Data Supplier</h5>
                        </div>

                        <div class="col-sm-auto">
                            <a href="{{ route('suppliers.create') }}" class="btn btn-success">
                                <i class="ri-add-line align-bottom me-1"></i>
                                Tambah Supplier
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari supplier, no HP, alamat..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-auto ms-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Supplier: {{ $suppliers->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="supplierTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Nama Supplier</th>
                                    <th>No HP</th>
                                    <th>Alamat</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($suppliers as $supplier)
                                    <tr>
                                        <td>
                                            {{ $suppliers->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-xs me-2">
                                                    <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                                        {{ strtoupper(substr($supplier->name, 0, 1)) }}
                                                    </div>
                                                </div>

                                                <div>
                                                    <h6 class="mb-0 fs-14">
                                                        {{ $supplier->name }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        Supplier
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($supplier->phone)
                                                <span class="badge bg-info-subtle text-info">
                                                    <i class="ri-phone-line align-bottom me-1"></i>
                                                    {{ $supplier->phone }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="text-muted">
                                                {{ $supplier->address ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('suppliers.edit', $supplier) }}"
                                                    class="btn btn-sm btn-soft-warning" title="Edit">
                                                    <i class="ri-pencil-line"></i>
                                                </a>

                                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                                    onsubmit="return confirm('Yakin hapus supplier ini?')">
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
                                        <td colspan="5">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Data supplier belum tersedia</h5>
                                                <p class="text-muted mb-3">
                                                    Silakan tambahkan supplier terlebih dahulu.
                                                </p>

                                                <a href="{{ route('suppliers.create') }}" class="btn btn-success">
                                                    <i class="ri-add-line align-bottom me-1"></i>
                                                    Tambah Supplier
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $suppliers->links() }}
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
            const table = document.getElementById('supplierTable');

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

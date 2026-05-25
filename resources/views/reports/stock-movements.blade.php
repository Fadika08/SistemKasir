@extends('layouts.app')

@section('title', 'Riwayat Pergerakan Stok')
@section('page-title', 'Riwayat Pergerakan Stok')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Riwayat Pergerakan Stok</h5>
                        </div>

                        <div class="col-sm-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Riwayat: {{ $stockMovements->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari produk, tipe, keterangan..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="stockMovementTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Tanggal</th>
                                    <th>Produk</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($stockMovements as $movement)
                                    <tr>
                                        <td>
                                            {{ $stockMovements->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <span class="text-muted">
                                                {{ $movement->created_at->format('d-m-Y H:i') }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($movement->product?->image)
                                                    <img src="{{ asset('storage/' . $movement->product->image) }}"
                                                        alt="{{ $movement->product?->name }}" class="rounded border me-2"
                                                        style="width: 42px; height: 42px; object-fit: cover;">
                                                @else
                                                    <div class="avatar-xs me-2">
                                                        <div class="avatar-title bg-light text-muted rounded border">
                                                            <i class="ri-image-line"></i>
                                                        </div>
                                                    </div>
                                                @endif

                                                <div>
                                                    <h6 class="mb-0 fs-14">
                                                        {{ $movement->product?->name ?? '-' }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $movement->product?->code ?? 'Kode tidak tersedia' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($movement->type === 'in')
                                                <span class="badge bg-success-subtle text-success">
                                                    <i class="ri-arrow-down-circle-line align-bottom me-1"></i>
                                                    Masuk
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger">
                                                    <i class="ri-arrow-up-circle-line align-bottom me-1"></i>
                                                    Keluar
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($movement->type === 'in')
                                                <span class="fw-semibold text-success">
                                                    +{{ $movement->quantity }}
                                                </span>
                                            @else
                                                <span class="fw-semibold text-danger">
                                                    -{{ $movement->quantity }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="text-muted">
                                                {{ $movement->description ?? '-' }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Riwayat stok belum tersedia</h5>
                                                <p class="text-muted mb-0">
                                                    Belum ada data pergerakan stok yang tercatat.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $stockMovements->links() }}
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
            const table = document.getElementById('stockMovementTable');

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

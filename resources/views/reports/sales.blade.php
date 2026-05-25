@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

    <div class="row">
        <div class="col-12">

            {{-- FILTER --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filter Laporan</h5>
                </div>

                <div class="card-body">
                    <form method="GET" action="{{ route('reports.sales') }}">
                        <div class="row g-3 align-items-end">

                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control"
                                    value="{{ request('start_date') }}">
                            </div>

                            <div class="col-md-4">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" name="end_date" id="end_date" class="form-control"
                                    value="{{ request('end_date') }}">
                            </div>

                            <div class="col-md-4">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-filter-3-line align-bottom me-1"></i>
                                        Filter
                                    </button>

                                    <a href="{{ route('reports.sales') }}" class="btn btn-light">
                                        <i class="ri-refresh-line align-bottom me-1"></i>
                                        Reset
                                    </a>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">
                                Total Transaksi
                            </p>
                        </div>

                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle text-primary rounded fs-3">
                                <i class="ri-shopping-bag-3-line"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h4 class="fs-22 fw-semibold ff-secondary mb-0">
                            {{ $totalTransactions }}
                        </h4>
                        <p class="text-muted mb-0 mt-2">
                            Jumlah transaksi penjualan
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">
                                Total Penjualan
                            </p>
                        </div>

                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle text-success rounded fs-3">
                                <i class="ri-money-dollar-circle-line"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h4 class="fs-22 fw-semibold ff-secondary mb-0">
                            Rp {{ number_format($totalSales, 0, ',', '.') }}
                        </h4>
                        <p class="text-muted mb-0 mt-2">
                            Akumulasi total penjualan
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Data Penjualan</h5>
                        </div>

                        <div class="col-sm-auto">
                            <span class="badge bg-primary-subtle text-primary fs-12">
                                Total Data: {{ $sales->total() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="search-box">
                                <input type="text" class="form-control search"
                                    placeholder="Cari invoice, kasir, pelanggan..." id="searchTable">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card mb-1">
                        <table class="table table-nowrap align-middle" id="salesTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Pelanggan</th>
                                    <th>Metode Bayar</th>
                                    <th>Total</th>
                                    <th class="text-center" style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($sales as $sale)
                                    <tr>
                                        <td>
                                            {{ $sales->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <span class="fw-semibold text-primary">
                                                {{ $sale->invoice_number }}
                                            </span>
                                        </td>

                                        <td>
                                            <div>
                                                <span class="fw-medium">
                                                    {{ $sale->created_at->format('d-m-Y') }}
                                                </span>
                                                <div class="text-muted fs-12">
                                                    {{ $sale->created_at->format('H:i') }}
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            {{ $sale->user?->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $sale->customer?->name ?? 'Umum' }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info-subtle text-info">
                                                {{ strtoupper($sale->payment?->method ?? '-') }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="fw-semibold">
                                                Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('reports.sales.detail', $sale) }}"
                                                    class="btn btn-sm btn-soft-secondary" title="Detail">
                                                    <i class="ri-eye-line"></i>
                                                </a>

                                                <a href="{{ route('sales.receipt', $sale) }}"
                                                    class="btn btn-sm btn-soft-primary" title="Struk">
                                                    <i class="ri-printer-line"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8">
                                            <div class="text-center py-5">
                                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                                    colors="primary:#405189,secondary:#0ab39c"
                                                    style="width:75px;height:75px">
                                                </lord-icon>

                                                <h5 class="mt-3">Data penjualan belum tersedia</h5>
                                                <p class="text-muted mb-0">
                                                    Belum ada transaksi penjualan pada periode ini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $sales->links() }}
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
            const table = document.getElementById('salesTable');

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

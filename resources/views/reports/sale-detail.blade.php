@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('page-title', 'Detail Penjualan')

@section('content')

    <div class="row">
        <div class="col-lg-8">

            {{-- INFORMASI TRANSAKSI --}}
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">
                            Informasi Transaksi
                        </h5>

                        <span class="badge bg-primary-subtle text-primary">
                            {{ $sale->invoice_number }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th class="text-muted" style="width: 220px;">Invoice</th>
                                    <td class="fw-semibold text-primary">
                                        {{ $sale->invoice_number }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Tanggal</th>
                                    <td>
                                        {{ $sale->created_at->format('d-m-Y H:i') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Kasir</th>
                                    <td>
                                        {{ $sale->user?->name ?? '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Pelanggan</th>
                                    <td>
                                        {{ $sale->customer?->name ?? 'Umum' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">Metode Pembayaran</th>
                                    <td>
                                        @php
                                            $method = strtolower($sale->payment?->method ?? '-');
                                        @endphp

                                        @if ($method === 'cash')
                                            <span class="badge bg-success-subtle text-success">CASH</span>
                                        @elseif ($method === 'transfer')
                                            <span class="badge bg-info-subtle text-info">TRANSFER</span>
                                        @elseif ($method === 'qris')
                                            <span class="badge bg-primary-subtle text-primary">QRIS</span>
                                        @elseif ($method === 'ewallet')
                                            <span class="badge bg-warning-subtle text-warning">E-WALLET</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">
                                                {{ strtoupper($sale->payment?->method ?? '-') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ITEM PRODUK --}}
            <div class="card">
                <div class="card-header border-0">
                    <h5 class="card-title mb-0">Item Produk</h5>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($item->product?->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}"
                                                        alt="{{ $item->product?->name }}" class="rounded border me-2"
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
                                                        {{ $item->product?->name ?? '-' }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $item->product?->code ?? '-' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            <span class="badge bg-info-subtle text-info">
                                                {{ $item->quantity }}
                                            </span>
                                        </td>

                                        <td class="text-end fw-semibold">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- RINGKASAN PEMBAYARAN --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header border-0">
                    <h5 class="card-title mb-0">Ringkasan Pembayaran</h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-end">
                                        Rp {{ number_format($sale->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Diskon</td>
                                    <td class="text-end">
                                        Rp {{ number_format($sale->discount, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Pajak</td>
                                    <td class="text-end">
                                        Rp {{ number_format($sale->tax, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr class="border-top">
                                    <th>Grand Total</th>
                                    <th class="text-end text-primary fs-16">
                                        Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                                    </th>
                                </tr>

                                <tr>
                                    <td class="text-muted">Bayar</td>
                                    <td class="text-end">
                                        Rp {{ number_format($sale->payment?->amount_paid ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Kembalian</td>
                                    <td class="text-end fw-semibold text-success">
                                        Rp {{ number_format($sale->payment?->change_amount ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-success border-0 mt-4 mb-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="ri-checkbox-circle-line fs-4"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading mb-1">Transaksi Selesai</h6>
                                <p class="mb-0">
                                    Pembayaran telah tercatat pada sistem.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- AKSI --}}
            <div class="card">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('sales.receipt', $sale) }}" class="btn btn-success">
                            <i class="ri-printer-line align-bottom me-1"></i>
                            Cetak Struk
                        </a>

                        <a href="{{ route('reports.sales') }}" class="btn btn-light">
                            <i class="ri-arrow-go-back-line align-bottom me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

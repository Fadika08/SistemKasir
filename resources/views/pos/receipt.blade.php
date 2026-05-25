@extends('layouts.app')

@section('title', 'Struk Transaksi')
@section('page-title', 'Struk Transaksi')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">
                            Detail Struk Transaksi
                        </h5>

                        <span class="badge bg-primary-subtle text-primary">
                            {{ $sale->invoice_number }}
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    {{-- AREA STRUK --}}
                    <div id="receipt-area" class="border rounded p-4 bg-white mx-auto" style="max-width: 420px;">

                        <div class="text-center mb-3">
                            <h4 class="mb-1 fw-bold">Sistem Kasir</h4>
                            <p class="text-muted mb-0 fs-13">
                                Struk Transaksi Penjualan
                            </p>
                        </div>

                        <hr>

                        <div class="mb-3 fs-13">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">No Invoice</span>
                                <span class="fw-semibold">{{ $sale->invoice_number }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Tanggal</span>
                                <span>{{ $sale->created_at->format('d-m-Y H:i') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Kasir</span>
                                <span>{{ $sale->user?->name ?? '-' }}</span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Pelanggan</span>
                                <span>{{ $sale->customer?->name ?? 'Umum' }}</span>
                            </div>
                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless align-middle mb-0">
                                <thead class="border-bottom">
                                    <tr>
                                        <th class="ps-0">Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end pe-0">Subtotal</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($sale->items as $item)
                                        <tr>
                                            <td class="ps-0">
                                                <div class="fw-semibold">
                                                    {{ $item->product?->name ?? '-' }}
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                {{ $item->quantity }}
                                            </td>

                                            <td class="text-end pe-0">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="fs-13">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Subtotal</span>
                                <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Diskon</span>
                                <span>Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Pajak</span>
                                <span>Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
                            </div>

                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold text-primary">
                                    Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mt-2 mb-1">
                                <span class="text-muted">Bayar</span>
                                <span>
                                    Rp {{ number_format($sale->payment?->amount_paid ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Kembalian</span>
                                <span>
                                    Rp {{ number_format($sale->payment?->change_amount ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Metode</span>
                                <span class="badge bg-success-subtle text-success">
                                    {{ strtoupper($sale->payment?->method ?? '-') }}
                                </span>
                            </div>
                        </div>

                        <hr>

                        <div class="text-center">
                            <p class="mb-1 fw-semibold">
                                Terima kasih sudah berbelanja.
                            </p>
                            <p class="text-muted fs-12 mb-0">
                                Barang yang sudah dibeli tidak dapat dikembalikan.
                            </p>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-center gap-2 mt-4 no-print">
                        <button onclick="window.print()" class="btn btn-success">
                            <i class="ri-printer-line align-bottom me-1"></i>
                            Cetak Struk
                        </button>

                        <a href="{{ route('pos.index') }}" class="btn btn-light">
                            <i class="ri-shopping-cart-2-line align-bottom me-1"></i>
                            Transaksi Baru
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection

@push('styles')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #receipt-area,
            #receipt-area * {
                visibility: visible;
            }

            #receipt-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100% !important;
                border: none !important;
                padding: 10px !important;
            }

            .no-print {
                display: none !important;
            }

            .card {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
@endpush

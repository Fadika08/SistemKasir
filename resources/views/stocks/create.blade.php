@extends('layouts.app')

@section('title', 'Stok Masuk')
@section('page-title', 'Stok Masuk')

@section('content')

    <div class="row">
        <div class="col-lg-8">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Form Stok Masuk</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('stocks.in.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="product_id" class="form-label">
                                Produk <span class="text-danger">*</span>
                            </label>

                            <select name="product_id" id="product_id" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-stock="{{ $product->stock }}"
                                        data-unit="{{ $product->unit }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->code }} - {{ $product->name }}
                                        | Stok: {{ $product->stock }} {{ $product->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="current_stock" class="form-label">Stok Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ri-archive-line"></i>
                                </span>
                                <input type="text" id="current_stock" class="form-control" value="-" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">
                                Jumlah Stok Masuk <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="quantity" id="quantity" class="form-control"
                                value="{{ old('quantity', 1) }}" min="1" placeholder="Masukkan jumlah stok masuk"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Keterangan</label>

                            <textarea name="description" id="description" class="form-control" rows="4"
                                placeholder="Contoh: Pembelian barang dari supplier">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line align-bottom me-1"></i>
                                Simpan Stok Masuk
                            </button>

                            <a href="{{ route('reports.stock-movements') }}" class="btn btn-light">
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
                    <h5 class="card-title mb-0">Informasi</h5>
                </div>

                <div class="card-body">
                    <div class="alert alert-info border-0 mb-0">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="ri-information-line fs-4"></i>
                            </div>

                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading">Catatan Stok Masuk</h6>
                                <p class="mb-0">
                                    Stok masuk akan otomatis menambah jumlah stok produk dan mencatat riwayat pergerakan
                                    stok.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <div class="avatar-lg mx-auto">
                            <div class="avatar-title bg-success-subtle text-success rounded-circle fs-2">
                                <i class="ri-arrow-down-circle-line"></i>
                            </div>
                        </div>

                        <h5 class="mt-3 mb-1">Stok Bertambah</h5>
                        <p class="text-muted mb-0">
                            Jumlah stok produk akan langsung diperbarui setelah data disimpan.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('product_id');
            const currentStockInput = document.getElementById('current_stock');

            function updateCurrentStock() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];

                if (!selectedOption || !selectedOption.value) {
                    currentStockInput.value = '-';
                    return;
                }

                const stock = selectedOption.getAttribute('data-stock') || 0;
                const unit = selectedOption.getAttribute('data-unit') || '';

                currentStockInput.value = stock + ' ' + unit;
            }

            productSelect.addEventListener('change', updateCurrentStock);
            updateCurrentStock();
        });
    </script>
@endpush

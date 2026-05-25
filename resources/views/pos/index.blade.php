@extends('layouts.app')

@section('title', 'Kasir / POS')
@section('page-title', 'Kasir / POS')

@section('content')

    <div class="row">
        {{-- DAFTAR PRODUK --}}
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header border-0">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">
                            Daftar Produk
                        </h5>

                        <span class="badge bg-primary-subtle text-primary fs-12">
                            Total Produk: {{ $products->count() }}
                        </span>
                    </div>
                </div>

                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="searchProduct"
                                    placeholder="Cari produk, kode, harga...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive table-card">
                        <table class="table table-hover table-nowrap align-middle mb-0" id="productTable">
                            <thead class="table-light text-muted">
                                <tr>
                                    <th>Kode</th>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold text-primary">
                                                {{ $product->code }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}" class="rounded border me-2"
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
                                                        {{ $product->name }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $product->category?->name ?? 'Tanpa kategori' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="fw-semibold">
                                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($product->stock > 0)
                                                <span class="badge bg-success-subtle text-success">
                                                    {{ $product->stock }} {{ $product->unit }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger">
                                                    Stok Habis
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-success"
                                                onclick="addToCart({{ $product->id }})"
                                                {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                                <i class="ri-add-line align-bottom me-1"></i>
                                                Tambah
                                            </button>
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

                                                <h5 class="mt-3">Produk belum tersedia</h5>
                                                <p class="text-muted mb-0">
                                                    Silakan tambahkan produk terlebih dahulu.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- KERANJANG --}}
        <div class="col-xl-4">
            <form action="{{ route('pos.checkout') }}" method="POST" onsubmit="return validateCart()">
                @csrf

                <div class="card">
                    <div class="card-header border-0">
                        <div class="d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">
                                Keranjang
                            </h5>

                            <span class="badge bg-info-subtle text-info fs-12">
                                Checkout
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">
                                Pelanggan
                            </label>
                            <select name="customer_id" id="customer_id" class="form-select">
                                <option value="">Umum</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light text-muted">
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody id="cart-body">
                                    <tr>
                                        <td colspan="4">
                                            <div class="text-center py-4 text-muted">
                                                <i class="ri-shopping-cart-line fs-2 d-block mb-2"></i>
                                                Keranjang masih kosong.
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-primary border-0 mt-4 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="mb-1 text-uppercase fw-semibold fs-12">
                                        Total Pembayaran
                                    </p>
                                    <h4 class="mb-0">
                                        Rp <span id="grand-total">0</span>
                                    </h4>
                                </div>

                                <div class="avatar-sm">
                                    <div class="avatar-title bg-primary text-white rounded-circle fs-4">
                                        <i class="ri-money-dollar-circle-line"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">
                                Metode Pembayaran
                            </label>
                            <select name="payment_method" id="payment_method" class="form-select" required>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="qris">QRIS</option>
                                <option value="ewallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="amount_paid" class="form-label">
                                Uang Bayar
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="amount_paid" id="amount_paid" class="form-control"
                                    min="0" required>
                            </div>
                        </div>

                        <div id="cart-inputs"></div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="ri-shopping-cart-2-line align-bottom me-1"></i>
                            Checkout
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const products = @js($productData);
        let cart = {};

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function addToCart(productId) {
            const product = products.find(item => item.id === productId);

            if (!product) {
                alert('Produk tidak ditemukan.');
                return;
            }

            if (Number(product.stock) <= 0) {
                alert('Stok produk habis.');
                return;
            }

            if (!cart[productId]) {
                cart[productId] = {
                    product_id: product.id,
                    name: product.name,
                    price: Number(product.selling_price),
                    stock: Number(product.stock),
                    quantity: 1
                };
            } else {
                if (cart[productId].quantity >= cart[productId].stock) {
                    alert('Jumlah melebihi stok tersedia.');
                    return;
                }

                cart[productId].quantity++;
            }

            renderCart();
        }

        function increaseQty(productId) {
            if (cart[productId].quantity >= cart[productId].stock) {
                alert('Jumlah melebihi stok tersedia.');
                return;
            }

            cart[productId].quantity++;
            renderCart();
        }

        function decreaseQty(productId) {
            cart[productId].quantity--;

            if (cart[productId].quantity <= 0) {
                delete cart[productId];
            }

            renderCart();
        }

        function removeItem(productId) {
            delete cart[productId];
            renderCart();
        }

        function renderCart() {
            const cartBody = document.getElementById('cart-body');
            const cartInputs = document.getElementById('cart-inputs');
            const grandTotalEl = document.getElementById('grand-total');

            cartBody.innerHTML = '';
            cartInputs.innerHTML = '';

            const items = Object.values(cart);
            let grandTotal = 0;

            if (items.length === 0) {
                cartBody.innerHTML = `
                <tr>
                    <td colspan="4">
                        <div class="text-center py-4 text-muted">
                            <i class="ri-shopping-cart-line fs-2 d-block mb-2"></i>
                            Keranjang masih kosong.
                        </div>
                    </td>
                </tr>
            `;

                grandTotalEl.innerText = '0';
                return;
            }

            items.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                grandTotal += subtotal;

                cartBody.innerHTML += `
                <tr>
                    <td>
                        <span class="fw-semibold">${item.name}</span>
                        <div class="text-muted fs-12">
                            Rp ${formatRupiah(item.price)}
                        </div>
                    </td>

                    <td class="text-center">
                        <div class="d-inline-flex align-items-center gap-1">
                            <button type="button"
                                    class="btn btn-sm btn-soft-secondary px-2"
                                    onclick="decreaseQty(${item.product_id})">
                                -
                            </button>

                            <span class="fw-semibold px-1">${item.quantity}</span>

                            <button type="button"
                                    class="btn btn-sm btn-soft-secondary px-2"
                                    onclick="increaseQty(${item.product_id})">
                                +
                            </button>
                        </div>
                    </td>

                    <td>
                        <span class="fw-semibold">
                            Rp ${formatRupiah(subtotal)}
                        </span>
                    </td>

                    <td class="text-end">
                        <button type="button"
                                class="btn btn-sm btn-soft-danger"
                                onclick="removeItem(${item.product_id})">
                            <i class="ri-close-line"></i>
                        </button>
                    </td>
                </tr>
            `;

                cartInputs.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            `;
            });

            grandTotalEl.innerText = formatRupiah(grandTotal);
        }

        function validateCart() {
            const items = Object.values(cart);

            if (items.length === 0) {
                alert('Keranjang masih kosong.');
                return false;
            }

            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchProduct');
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

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        $productData = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'code' => $product->code,
                'name' => $product->name,
                'selling_price' => $product->selling_price,
                'stock' => $product->stock,
                'unit' => $product->unit,
            ];
        })->values();

        return view('pos.index', compact('products', 'customers', 'productData'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,transfer,qris,ewallet',
            'amount_paid' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $userId = auth()->id() ?? User::query()->value('id');

        if (!$userId) {
            throw ValidationException::withMessages([
                'user_id' => 'Data user belum ada. Buat minimal satu user terlebih dahulu.',
            ]);
        }

        $sale = DB::transaction(function () use ($validated, $userId) {
            $subtotal = 0;
            $saleItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak ditemukan.',
                    ]);
                }

                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Produk {$product->name} tidak aktif.",
                    ]);
                }

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $itemSubtotal = $product->selling_price * $item['quantity'];
                $subtotal += $itemSubtotal;

                $saleItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $discount = 0;
            $tax = 0;
            $grandTotal = $subtotal - $discount + $tax;

            if ($validated['amount_paid'] < $grandTotal) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Uang pembayaran kurang dari total belanja.',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis'),
                'user_id' => $userId,
                'customer_id' => $validated['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'grand_total' => $grandTotal,
            ]);

            foreach ($saleItems as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);

                StockMovement::create([
                    'product_id' => $item['product']->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'description' => 'Penjualan invoice ' . $sale->invoice_number,
                ]);
            }

            Payment::create([
                'sale_id' => $sale->id,
                'method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'change_amount' => $validated['amount_paid'] - $grandTotal,
                'status' => 'paid',
            ]);

            return $sale;
        });

        return redirect()
            ->route('sales.receipt', $sale)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['items.product', 'payment', 'customer', 'user']);

        return view('pos.receipt', compact('sale'));
    }
}
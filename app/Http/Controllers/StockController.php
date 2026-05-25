<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function create()
    {
        $products = Product::where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        return view('stocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            // Tambah stok otomatis
            $product->increment('stock', $validated['quantity']);

            // Catat riwayat stok masuk
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'description' => $validated['description'] ?? 'Stok masuk',
            ]);
        });

        return redirect()
            ->route('reports.stock-movements')
            ->with('success', 'Stok masuk berhasil disimpan dan stok produk otomatis bertambah.');
    }
}

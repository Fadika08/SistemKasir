<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'payment'])
            ->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $sales = $query->paginate(10)->withQueryString();

        $totalSales = (clone $query)->sum('grand_total');
        $totalTransactions = (clone $query)->count();

        return view('reports.sales', compact(
            'sales',
            'totalSales',
            'totalTransactions'
        ));
    }

    public function saleDetail(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'user', 'payment']);

        return view('reports.sale-detail', compact('sale'));
    }

    public function stocks()
    {
        $products = Product::with(['category', 'supplier'])
            ->orderBy('stock', 'asc')
            ->paginate(10);

        $lowStockProducts = Product::whereColumn('stock', '<=', 'minimum_stock')->count();

        return view('reports.stocks', compact('products', 'lowStockProducts'));
    }

    public function stockMovements()
    {
        $stockMovements = StockMovement::with('product')
            ->latest()
            ->paginate(10);

        return view('reports.stock-movements', compact('stockMovements'));
    }
}

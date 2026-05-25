<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Kasir',
            'email' => 'admin@kasir.com',
            'password' => Hash::make('password'),
        ]);

        $makanan = Category::create([
            'name' => 'Makanan',
            'description' => 'Produk makanan',
        ]);

        $minuman = Category::create([
            'name' => 'Minuman',
            'description' => 'Produk minuman',
        ]);

        $supplier = Supplier::create([
            'name' => 'Supplier Utama',
            'phone' => '08123456789',
            'address' => 'Gresik',
        ]);

        Customer::create([
            'name' => 'Umum',
            'phone' => null,
            'address' => null,
        ]);

        Product::create([
            'category_id' => $makanan->id,
            'supplier_id' => $supplier->id,
            'code' => 'PRD001',
            'name' => 'Roti Coklat',
            'purchase_price' => 3000,
            'selling_price' => 5000,
            'stock' => 50,
            'minimum_stock' => 5,
            'unit' => 'pcs',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'supplier_id' => $supplier->id,
            'code' => 'PRD002',
            'name' => 'Air Mineral',
            'purchase_price' => 2500,
            'selling_price' => 4000,
            'stock' => 100,
            'minimum_stock' => 10,
            'unit' => 'botol',
            'is_active' => true,
        ]);
    }
}
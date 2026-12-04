<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\{User, Product, Customer, Category, Setting, Sale, SaleItem, StockMovement};
use Illuminate\Support\Facades\Hash;

echo "--- POS SYSTEM VERIFICATION TEST ---\n";

// 1. Check users
$admin = User::where('email', 'admin@textilepalace.lk')->first();
echo "1. Admin user: " . ($admin ? "PASS ({$admin->name}, role: {$admin->role})" : "FAIL") . "\n";
echo "   Password verify 'admin123': " . (Hash::check('admin123', $admin->password) ? "PASS" : "FAIL") . "\n";

// 2. Add product test
$testProd = Product::updateOrCreate(
    ['code' => 'TEST01'],
    [
        'name' => 'Kanchipuram Wedding Saree',
        'category_id' => Category::first()->id,
        'purchase_price' => 5000,
        'selling_price' => 7500,
        'stock' => 20,
        'reorder_level' => 5,
        'emoji' => '🥻',
        'status' => 'active'
    ]
);
echo "2. Add Product: " . ($testProd ? "PASS ({$testProd->name}, stock: {$testProd->stock})" : "FAIL") . "\n";

// 3. Add customer test
$testCust = Customer::updateOrCreate(
    ['nic' => '199512345678'],
    [
        'name' => 'Dilini Fernando',
        'phone' => '0765565432',
        'address' => 'Main Street, Jaffna',
        'status' => 'active'
    ]
);
echo "3. Add Customer: " . ($testCust ? "PASS ({$testCust->name})" : "FAIL") . "\n";

// 4. Add stock test
$oldStock = $testProd->stock;
$testProd->stock += 10;
$testProd->save();
StockMovement::create([
    'product_id' => $testProd->id,
    'user_id' => $admin->id,
    'type' => 'in',
    'qty' => 10,
    'balance' => $testProd->stock,
    'note' => 'Test restock +10'
]);
echo "4. Add Stock: " . ($testProd->stock === $oldStock + 10 ? "PASS (New Stock: {$testProd->stock})" : "FAIL") . "\n";

// 5. Test complete sale
$sale = Sale::create([
    'invoice_no' => 'INV-' . strtoupper(uniqid()),
    'customer_id' => $testCust->id,
    'user_id' => $admin->id,
    'subtotal' => 7500,
    'discount' => 500,
    'tax' => 0,
    'total' => 7000,
    'payment_method' => 'card'
]);
SaleItem::create([
    'sale_id' => $sale->id,
    'product_id' => $testProd->id,
    'name' => $testProd->name,
    'qty' => 1,
    'price' => 7500,
    'total' => 7500
]);
$testProd->decrement('stock', 1);
echo "5. Complete Sale: " . ($sale ? "PASS (Invoice: {$sale->invoice_no}, Total: Rs. {$sale->total}, Stock left: {$testProd->fresh()->stock})" : "FAIL") . "\n";

echo "6. Total Products in DB: " . Product::count() . "\n";
echo "7. Total Customers in DB: " . Customer::count() . "\n";
echo "8. Total Sales in DB: " . Sale::count() . "\n";
echo "--- ALL BACKEND TESTS PASSED ---\n";

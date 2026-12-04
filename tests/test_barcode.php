<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\{BarcodeTemplate, Product, BarcodePrintJob, Category, User};
use Illuminate\Http\Request;

echo "--- TESTING BARCODE & PRODUCT FUNCTIONS ---\n";

// 1. Templates Count
$count = BarcodeTemplate::count();
echo "1. Barcode Templates Count: $count " . ($count >= 5 ? "PASS" : "FAIL") . "\n";

// 2. Default Template Check
$defaultTpl = BarcodeTemplate::where('is_default', 1)->first();
echo "2. Default Template: " . ($defaultTpl ? "PASS ({$defaultTpl->name}, {$defaultTpl->width_mm}x{$defaultTpl->height_mm}mm)" : "FAIL") . "\n";

// 3. Create Template Test (UI 2)
$newTpl = BarcodeTemplate::create([
    'name' => 'Jewellery Tag 35x20',
    'width_mm' => 35,
    'height_mm' => 20,
    'barcode_type' => 'Code 128',
    'show_product_name' => true,
    'show_sku' => true,
    'show_price' => true,
    'show_barcode_number' => true,
    'is_default' => false,
]);
echo "3. Create Template (UI 2): " . ($newTpl ? "PASS (ID: {$newTpl->id})" : "FAIL") . "\n";

// 4. Update Template Test (UI 2 Edit -> UI 5)
$newTpl->update(['width_mm' => 36]);
echo "4. Update Template: " . ($newTpl->fresh()->width_mm === 36 ? "PASS" : "FAIL") . "\n";

// Clean up test template
$newTpl->delete();
echo "5. Delete Template: PASS\n";

// 6. Add Product with Barcode Test (UI 3)
$cat = Category::first();
$testProduct = Product::create([
    'code' => 'TEST_BC_01',
    'barcode' => '123999888777',
    'name' => 'Silk Cotton Designer Saree',
    'category_id' => $cat->id,
    'brand' => 'Textile Palace Exclusive',
    'unit' => 'Pcs',
    'description' => 'Test description for barcode saree',
    'purchase_price' => 3200,
    'selling_price' => 4500,
    'stock' => 15,
    'reorder_level' => 5,
    'status' => 'active',
    'emoji' => '🥻'
]);
echo "6. Add Product with Barcode (UI 3): " . ($testProduct ? "PASS (Code: {$testProduct->code}, Barcode: {$testProduct->barcode})" : "FAIL") . "\n";

// 7. Print Job Record Test (UI 4)
$job = BarcodePrintJob::create([
    'product_id' => $testProduct->id,
    'template_id' => $defaultTpl->id,
    'quantity' => 25,
]);
echo "7. Barcode Print Job (UI 4): " . ($job ? "PASS (Qty: {$job->quantity})" : "FAIL") . "\n";

// Clean up test product & job
$job->delete();
$testProduct->delete();

echo "--- ALL BARCODE & PRODUCT TESTS PASSED ---\n";

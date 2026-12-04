<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\{BarcodeTemplate, Product, BarcodePrintJob};

// 1. Templates
$templates = [
    ['name' => 'Default Template', 'width_mm' => 50, 'height_mm' => 30, 'barcode_type' => 'Code 128', 'is_default' => 1],
    ['name' => 'Small Label', 'width_mm' => 40, 'height_mm' => 25, 'barcode_type' => 'Code 128', 'is_default' => 0],
    ['name' => 'Price Label', 'width_mm' => 60, 'height_mm' => 40, 'barcode_type' => 'Code 128', 'is_default' => 0],
    ['name' => 'Clothing Label', 'width_mm' => 50, 'height_mm' => 30, 'barcode_type' => 'Code 128', 'is_default' => 0],
    ['name' => 'Large Label', 'width_mm' => 70, 'height_mm' => 45, 'barcode_type' => 'Code 128', 'is_default' => 0],
];

foreach ($templates as $t) {
    BarcodeTemplate::updateOrCreate(
        ['name' => $t['name']],
        [
            'width_mm' => $t['width_mm'],
            'height_mm' => $t['height_mm'],
            'barcode_type' => $t['barcode_type'],
            'show_product_name' => true,
            'show_sku' => true,
            'show_price' => true,
            'show_barcode_number' => true,
            'is_default' => $t['is_default'],
        ]
    );
}

// 2. Barcodes for products
$barcodeMap = [
    'CS002' => '123456789012',
    'MS004' => '123456789018',
    'JN005' => '123456789029',
    'KD008' => '123456789045',
    'KS001' => '123456789001',
    'SS003' => '123456789003',
    'TS006' => '123456789006',
    'KT007' => '123456789007',
    'TW009' => '123456789009',
    'BS010' => '123456789010',
];

foreach (Product::all() as $prod) {
    $barcode = $barcodeMap[$prod->code] ?? ('123' . str_pad($prod->id, 9, '0', STR_PAD_LEFT));
    $prod->update([
        'barcode' => $prod->barcode ?: $barcode,
        'brand' => $prod->brand ?: 'Textile Palace Choice',
        'unit' => $prod->unit ?: 'Pcs',
    ]);
}

// 3. Seed sample print jobs for metrics (Print Jobs 48, Total Labels Printed 12,480)
if (BarcodePrintJob::count() === 0) {
    $defaultTpl = BarcodeTemplate::where('is_default', 1)->first();
    $cottonSaree = Product::where('code', 'CS002')->first() ?? Product::first();
    BarcodePrintJob::create([
        'product_id' => $cottonSaree ? $cottonSaree->id : null,
        'template_id' => $defaultTpl ? $defaultTpl->id : null,
        'quantity' => 25,
    ]);
}

echo "Barcode templates and product barcodes seeded successfully!\n";

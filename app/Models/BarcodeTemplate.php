<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodeTemplate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'show_product_name' => 'boolean',
        'show_sku' => 'boolean',
        'show_price' => 'boolean',
        'show_barcode_number' => 'boolean',
        'is_default' => 'boolean',
        'width_mm' => 'integer',
        'height_mm' => 'integer',
    ];
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarcodePrintJob extends Model
{
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function template()
    {
        return $this->belongsTo(BarcodeTemplate::class);
    }
}

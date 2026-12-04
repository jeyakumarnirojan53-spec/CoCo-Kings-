<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $guarded = [];
    public function category() { return $this->belongsTo(Category::class); }
    public function getStockStatusAttribute() {
        if ($this->stock <= 0) return 'Out of Stock';
        return $this->stock <= $this->reorder_level ? 'Low Stock' : 'OK';
    }
}

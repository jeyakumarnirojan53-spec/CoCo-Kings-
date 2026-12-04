<?php
namespace App\Http\Controllers;
use App\Models\{Product,StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class StockController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::with('category')->orderBy('name');
        if ($s = $r->q) $q->where(fn($x) => $x->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%"));
        if ($r->filter === 'low') $q->whereColumn('stock', '<=', 'reorder_level');
        return view('stock.index', [
            'products' => $q->paginate(12)->withQueryString(), 'all' => Product::orderBy('name')->get(['id', 'code', 'name', 'stock']),
            'moves' => StockMovement::with(['product', 'user'])->latest('id')->take(10)->get(),
            'lowCount' => Product::whereColumn('stock', '<=', 'reorder_level')->count(), 'total' => Product::count(),
        ]);
    }
    public function store(Request $r)
    {
        $d = $r->validate(['product_id' => 'required|exists:products,id', 'type' => 'required|in:in,out,set',
            'qty' => 'required|integer|min:0', 'cost' => 'nullable|numeric|min:0', 'note' => 'nullable|max:255']);
        DB::transaction(function () use ($d) {
            $p = Product::lockForUpdate()->find($d['product_id']);
            $new = match ($d['type']) { 'in' => $p->stock + $d['qty'], 'out' => $p->stock - $d['qty'], 'set' => $d['qty'] };
            abort_if($new < 0, 422, 'Stock cannot go below zero');
            $diff = $new - $p->stock; $p->stock = $new;
            if ($d['type'] === 'in' && !empty($d['cost'])) $p->purchase_price = $d['cost'];
            $p->save();
            StockMovement::create(['product_id' => $p->id, 'user_id' => auth()->id(), 'type' => $d['type'], 'qty' => $diff, 'balance' => $new, 'note' => $d['note'] ?? null]);
        });
        return back()->with('ok', 'Stock updated');
    }
}

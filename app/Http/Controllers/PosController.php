<?php
namespace App\Http\Controllers;
use App\Models\{Product,Category,Customer,Sale,SaleItem,StockMovement,Setting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PosController extends Controller
{
    // public function index()
    // {
    //     return view('pos.index', [
    //         'products' => Product::with('category')->where('status', 'active')->orderBy('name')->get()
    //             ->map(fn($p) => ['id' => $p->id, 'code' => $p->code, 'name' => $p->name, 'price' => (float)$p->selling_price, 'stock' => $p->stock, 'cat' => $p->category_id, 'emoji' => $p->emoji ?: '🧵']),
    //         'categories' => Category::orderBy('name')->get(), 'customers' => Customer::where('status', 'active')->orderBy('name')->get(['id', 'name', 'phone']),
    //         'taxPct' => (float)Setting::get('tax_pct', 0),
    //     ]);
    // }




public function index()
{
    return view('pos.index', [
        'products' => Product::with('category')
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'code' => $p->code,
                'name' => $p->name,
                'price' => (float) $p->selling_price,
                'stock' => $p->stock,
                'cat' => $p->category_id,
                'image' => $p->image,
            ]),

        'categories' => Category::orderBy('name')->get(),

        'customers' => Customer::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'phone']),

        'taxPct' => (float) Setting::get('tax_pct', 0),
    ]);
}

    public function store(Request $r)
    {
        $d = $r->validate(['items' => 'required|array|min:1', 'items.*.id' => 'required|exists:products,id', 'items.*.qty' => 'required|integer|min:1',
            'customer_id' => 'nullable|exists:customers,id', 'discount' => 'nullable|numeric|min:0', 'discount_type' => 'nullable|in:amount,percent',
            'tax_pct' => 'nullable|numeric|min:0', 'payment_method' => 'required|in:cash,card,qr,bank']);
        $sale = DB::transaction(function () use ($d) {
            $sub = 0; $lines = [];
            foreach ($d['items'] as $it) {
                $p = Product::lockForUpdate()->findOrFail($it['id']);
                abort_if($p->stock < $it['qty'], 422, "Not enough stock for {$p->name} (only {$p->stock} left)");
                $t = $p->selling_price * $it['qty']; $sub += $t; $lines[] = [$p, $it['qty'], $t];
            }
            $disc = ($d['discount_type'] ?? 'amount') === 'percent' ? $sub * ($d['discount'] ?? 0) / 100 : ($d['discount'] ?? 0);
            $disc = min($disc, $sub); $tax = ($sub - $disc) * ($d['tax_pct'] ?? 0) / 100;
            $sale = Sale::create(['invoice_no' => 'TMP' . uniqid(), 'customer_id' => $d['customer_id'] ?? null, 'user_id' => auth()->id(),
                'subtotal' => $sub, 'discount' => $disc, 'tax' => $tax, 'total' => $sub - $disc + $tax, 'payment_method' => $d['payment_method']]);
            $sale->update(['invoice_no' => 'POS-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT)]);
            foreach ($lines as [$p, $q, $t]) {
                SaleItem::create(['sale_id' => $sale->id, 'product_id' => $p->id, 'name' => $p->name, 'qty' => $q, 'price' => $p->selling_price, 'total' => $t]);
                $p->decrement('stock', $q);
                StockMovement::create(['product_id' => $p->id, 'user_id' => auth()->id(), 'type' => 'sale', 'qty' => -$q, 'balance' => $p->stock - 0, 'note' => $sale->invoice_no]);
            }
            return $sale;
        });
        return response()->json(['id' => $sale->id, 'invoice' => $sale->invoice_no, 'total' => $sale->total, 'receipt' => route('receipt', $sale)]);
    }
    public function receipt(Sale $sale) { return view('pos.receipt', ['sale' => $sale->load(['items', 'customer', 'user'])]); }
}

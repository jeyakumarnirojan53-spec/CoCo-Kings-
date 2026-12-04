<?php
namespace App\Http\Controllers;
use App\Models\{Sale,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller
{
    public function index(Request $r)
    {
        $type = $r->get('type', 'summary');
        $from = $r->get('from', now()->startOfMonth()->toDateString()); $to = $r->get('to', now()->toDateString());
        $range = [$from . ' 00:00:00', $to . ' 23:59:59']; $f = fn($n) => number_format((float)$n, 2);
        $tot = Sale::whereBetween('created_at', $range)->selectRaw('COALESCE(SUM(total),0) t, COUNT(*) c')->first();
        $si = fn() => DB::table('sale_items')->join('sales', 'sales.id', '=', 'sale_items.sale_id')->whereBetween('sales.created_at', $range);

        switch ($type) {
            case 'item':
                $title = 'Item Wise Sales'; $cols = ['Item', 'Qty Sold', 'Revenue'];
                $rows = $si()->groupBy('sale_items.name')->selectRaw('sale_items.name n, SUM(sale_items.qty) q, SUM(sale_items.total) t')->orderByDesc('t')->get()->map(fn($x) => [$x->n, $x->q, $f($x->t)]); break;
            case 'category':
                $title = 'Category Wise Sales'; $cols = ['Category', 'Qty Sold', 'Revenue'];
                $rows = $si()->leftJoin('products', 'products.id', '=', 'sale_items.product_id')->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                    ->groupBy('categories.name')->selectRaw("COALESCE(categories.name,'Others') n, SUM(sale_items.qty) q, SUM(sale_items.total) t")->orderByDesc('t')->get()->map(fn($x) => [$x->n, $x->q, $f($x->t)]); break;
            case 'customer':
                $title = 'Customer Report'; $cols = ['Customer', 'Orders', 'Total Purchase'];
                $rows = DB::table('sales')->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')->whereBetween('sales.created_at', $range)
                    ->groupBy('customers.name')->selectRaw("COALESCE(customers.name,'Walk-in Customer') n, COUNT(*) c, SUM(sales.total) t")->orderByDesc('t')->get()->map(fn($x) => [$x->n, $x->c, $f($x->t)]); break;
            case 'stock':
                $title = 'Stock Report'; $cols = ['Code', 'Product', 'Stock', 'Cost Value', 'Retail Value'];
                $rows = Product::orderBy('name')->get()->map(fn($p) => [$p->code, $p->name, $p->stock, $f($p->stock * $p->purchase_price), $f($p->stock * $p->selling_price)]); break;
            case 'low':
                $title = 'Low Stock Report'; $cols = ['Code', 'Product', 'Stock', 'Reorder Level'];
                $rows = Product::whereColumn('stock', '<=', 'reorder_level')->orderBy('stock')->get()->map(fn($p) => [$p->code, $p->name, $p->stock, $p->reorder_level]); break;
            default:
                $type = 'summary'; $title = 'Sales Summary (Daily)'; $cols = ['Date', 'Orders', 'Sales', 'Discount'];
                $rows = Sale::whereBetween('created_at', $range)->groupBy(DB::raw('DATE(created_at)'))->orderBy(DB::raw('DATE(created_at)'))
                    ->selectRaw('DATE(created_at) d, COUNT(*) c, SUM(total) t, SUM(discount) x')->get()->map(fn($x) => [$x->d, $x->c, $f($x->t), $f($x->x)]);
        }
        if ($r->export) {
            return response()->streamDownload(function () use ($cols, $rows) {
                $o = fopen('php://output', 'w'); fputcsv($o, $cols); foreach ($rows as $row) fputcsv($o, $row); fclose($o);
            }, "report-$type-$from-to-$to.csv", ['Content-Type' => 'text/csv']);
        }
        return view('reports.index', compact('type', 'title', 'cols', 'rows', 'from', 'to', 'tot'));
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\{Sale,Customer,Product};
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function index()
    {
        $today = Sale::whereDate('created_at', today());
        $yesterday = Sale::whereDate('created_at', today()->subDay())->sum('total');
        $todaySales = (clone $today)->sum('total');
        $change = $yesterday > 0 ? round((($todaySales - $yesterday) / $yesterday) * 100) : null;

        $days = collect(range(6, 0))->map(fn($i) => today()->subDays($i));
        $byDay = Sale::where('created_at', '>=', today()->subDays(6))
            ->selectRaw('DATE(created_at) d, SUM(total) t')->groupBy('d')->pluck('t', 'd');
        $chart = ['labels' => $days->map(fn($d) => $d->format('D'))->all(),
                  'data' => $days->map(fn($d) => (float)($byDay[$d->toDateString()] ?? 0))->all()];

        $cats = DB::table('sale_items')->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('sales.created_at', '>=', today()->subDays(29))
            ->selectRaw("COALESCE(categories.name,'Others') n, SUM(sale_items.total) t")->groupBy('n')->get();

        return view('dashboard', [
            'todaySales' => $todaySales, 'change' => $change, 'orders' => $today->count(),
            'customers' => Customer::count(), 'products' => Product::count(),
            'lowCount' => Product::whereColumn('stock', '<=', 'reorder_level')->count(),
            'chart' => $chart, 'cats' => ['labels' => $cats->pluck('n'), 'data' => $cats->pluck('t')],
            'recent' => Sale::with('customer')->latest()->take(6)->get(),
        ]);
    }
}

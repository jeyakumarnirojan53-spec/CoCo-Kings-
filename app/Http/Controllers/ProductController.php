<?php
namespace App\Http\Controllers;

use App\Models\{Product, Category, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Product List (UI 1 / Product List Screen)
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->latest('id');

        if ($search = $request->q) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * UI 3 — Add Product Screen
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        // Generate a suggested SKU & Barcode
        $nextId = (Product::max('id') ?? 0) + 1;
        $suggestedCode = 'TP' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
        $suggestedBarcode = '123' . str_pad($nextId, 9, '0', STR_PAD_LEFT);

        return view('products.create', compact('categories', 'suggestedCode', 'suggestedBarcode'));
    }

    /**
     * Validation rules
     */
    private function rules($id = null): array
    {
        return [
            'code' => ['required', 'max:50', Rule::unique('products', 'code')->ignore($id)],
            'barcode' => ['nullable', 'max:100', Rule::unique('products', 'barcode')->ignore($id)],
            'name' => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'emoji' => 'nullable|max:8',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * Save Product -> Redirects to Product List (route('products.index'))
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['stock'] = $data['stock'] ?? 0;

        // Auto-generate barcode if blank
        if (empty($data['barcode'])) {
            $data['barcode'] = '123' . mt_rand(100000000, 999999999);
        }

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $product = Product::create($data);

        if ($product->stock > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'opening',
                'qty' => $product->stock,
                'balance' => $product->stock,
                'note' => 'Opening stock',
            ]);
        }

        return redirect()->route('products.index')->with('ok', 'Product "' . $product->name . '" created successfully!');
    }

    /**
     * Update existing product
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules($product->id));
        unset($data['stock']); // stock changes only via Stock page

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $product->update($data);

        return back()->with('ok', 'Product updated successfully!');
    }

    /**
     * Delete product
     */
    public function destroy(Product $product)
    {
        if ($product->id && \App\Models\SaleItem::where('product_id', $product->id)->exists()) {
            $product->update(['status' => 'inactive']);
            return back()->with('ok', 'Product has sales history, so it was set to inactive instead of deleted.');
        }

        $product->delete();
        return back()->with('ok', 'Product deleted successfully.');
    }
}

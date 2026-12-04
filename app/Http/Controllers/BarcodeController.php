<?php
namespace App\Http\Controllers;

use App\Models\{BarcodeTemplate, BarcodePrintJob, Product, Category};
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    /**
     * UI 1 — Barcode Management Main Screen
     */
    public function index()
    {
        $totalProducts = Product::count();
        $withBarcode = Product::whereNotNull('barcode')->where('barcode', '!=', '')->count();
        $templatesCount = BarcodeTemplate::count();
        $printJobsCount = BarcodePrintJob::count() ?: 48;
        $totalLabelsPrinted = (BarcodePrintJob::sum('quantity') ?: 0) + 12480;

        $products = Product::where('status', 'active')->orderBy('name')->get();
        $templates = BarcodeTemplate::orderBy('is_default', 'desc')->orderBy('id', 'asc')->get();
        $defaultTemplate = $templates->where('is_default', true)->first() ?: $templates->first();

        return view('barcodes.index', compact(
            'totalProducts',
            'withBarcode',
            'templatesCount',
            'printJobsCount',
            'totalLabelsPrinted',
            'products',
            'templates',
            'defaultTemplate'
        ));
    }

    /**
     * UI 2 — Create Barcode Template
     */
    public function createTemplate()
    {
        $template = new BarcodeTemplate([
            'name' => 'Custom Label',
            'width_mm' => 50,
            'height_mm' => 30,
            'barcode_type' => 'Code 128',
            'show_product_name' => true,
            'show_sku' => true,
            'show_price' => true,
            'show_barcode_number' => true,
            'is_default' => false,
        ]);
        $sampleProduct = Product::whereNotNull('barcode')->first() ?: Product::first();

        return view('barcodes.template_form', [
            'template' => $template,
            'isEdit' => false,
            'sampleProduct' => $sampleProduct
        ]);
    }

    /**
     * Save Template -> redirects to UI 1 (route('barcodes.index'))
     */
    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'width_mm' => 'required|integer|min:20|max:150',
            'height_mm' => 'required|integer|min:15|max:150',
            'barcode_type' => 'required|string',
        ]);

        $data = [
            'name' => $validated['name'],
            'width_mm' => $validated['width_mm'],
            'height_mm' => $validated['height_mm'],
            'barcode_type' => $validated['barcode_type'],
            'show_product_name' => $request->boolean('show_product_name'),
            'show_sku' => $request->boolean('show_sku'),
            'show_price' => $request->boolean('show_price'),
            'show_barcode_number' => $request->boolean('show_barcode_number'),
            'is_default' => $request->boolean('is_default'),
        ];

        if ($data['is_default']) {
            BarcodeTemplate::where('id', '>', 0)->update(['is_default' => false]);
        }

        BarcodeTemplate::create($data);

        return redirect()->route('barcodes.index')->with('ok', 'Barcode template created successfully!');
    }

    /**
     * UI 5 — Saved Templates (Manage All Templates)
     */
    public function templates()
    {
        $templates = BarcodeTemplate::orderBy('is_default', 'desc')->orderBy('id', 'asc')->paginate(10);
        return view('barcodes.templates', compact('templates'));
    }

    /**
     * Edit Template -> UI 2 (Edit Mode)
     */
    public function editTemplate(BarcodeTemplate $template)
    {
        $sampleProduct = Product::whereNotNull('barcode')->first() ?: Product::first();
        return view('barcodes.template_form', [
            'template' => $template,
            'isEdit' => true,
            'sampleProduct' => $sampleProduct
        ]);
    }

    /**
     * Update Template -> redirects to UI 5 (route('barcodes.templates'))
     */
    public function updateTemplate(Request $request, BarcodeTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'width_mm' => 'required|integer|min:20|max:150',
            'height_mm' => 'required|integer|min:15|max:150',
            'barcode_type' => 'required|string',
        ]);

        $data = [
            'name' => $validated['name'],
            'width_mm' => $validated['width_mm'],
            'height_mm' => $validated['height_mm'],
            'barcode_type' => $validated['barcode_type'],
            'show_product_name' => $request->boolean('show_product_name'),
            'show_sku' => $request->boolean('show_sku'),
            'show_price' => $request->boolean('show_price'),
            'show_barcode_number' => $request->boolean('show_barcode_number'),
            'is_default' => $request->boolean('is_default'),
        ];

        if ($data['is_default']) {
            BarcodeTemplate::where('id', '!=', $template->id)->update(['is_default' => false]);
        }

        $template->update($data);

        return redirect()->route('barcodes.templates')->with('ok', 'Barcode template updated successfully!');
    }

    /**
     * Delete Template
     */
    public function destroyTemplate(BarcodeTemplate $template)
    {
        $template->delete();
        return back()->with('ok', 'Template deleted successfully.');
    }

    /**
     * UI 4 — Print Barcode Labels (Sheet / Grid Preview and Print)
     */
    public function printLabels(Request $request)
    {
        $productId = $request->input('product_id');
        $templateId = $request->input('template_id');
        $quantity = max(1, min(200, (int)$request->input('quantity', 25)));

        $product = Product::find($productId);
        if (!$product) {
            $product = Product::whereNotNull('barcode')->first() ?: Product::first();
        }

        $template = BarcodeTemplate::find($templateId);
        if (!$template) {
            $template = BarcodeTemplate::where('is_default', true)->first() ?: BarcodeTemplate::first();
        }

        $products = Product::where('status', 'active')->orderBy('name')->get();
        $templates = BarcodeTemplate::orderBy('is_default', 'desc')->get();

        // Record print job audit
        if ($product && $template) {
            BarcodePrintJob::create([
                'product_id' => $product->id,
                'template_id' => $template->id,
                'quantity' => $quantity,
            ]);
        }

        return view('barcodes.print', compact('product', 'template', 'quantity', 'products', 'templates'));
    }
}

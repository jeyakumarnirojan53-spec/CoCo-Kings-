<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    ProductController,
    BarcodeController,
    CategoryController,
    CustomerController,
    StockController,
    PosController,
    ReportController,
    SettingController,
    UserController
};

Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // Barcode Management
    Route::get('/barcodes', [BarcodeController::class, 'index'])->name('barcodes.index');
    Route::get('/barcodes/templates', [BarcodeController::class, 'templates'])->name('barcodes.templates');
    Route::get('/barcodes/templates/create', [BarcodeController::class, 'createTemplate'])->name('barcodes.templates.create');
    Route::post('/barcodes/templates', [BarcodeController::class, 'storeTemplate'])->name('barcodes.templates.store');
    Route::get('/barcodes/templates/{template}/edit', [BarcodeController::class, 'editTemplate'])->name('barcodes.templates.edit');
    Route::put('/barcodes/templates/{template}', [BarcodeController::class, 'updateTemplate'])->name('barcodes.templates.update');
    Route::delete('/barcodes/templates/{template}', [BarcodeController::class, 'destroyTemplate'])->name('barcodes.templates.destroy');
    Route::get('/barcodes/print', [BarcodeController::class, 'printLabels'])->name('barcodes.print');

    // Categories
    Route::resource('categories', CategoryController::class)->only(['store', 'destroy']);

    // Customers
    Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);

    // Stock
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('/stock', [StockController::class, 'store'])->name('stock.store');

    // POS & Billing
    Route::get('/pos', [PosController::class, 'index'])->name('pos');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/receipt/{sale}', [PosController::class, 'receipt'])->name('receipt');

    // Reports & Analytics
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    // Settings & Staff
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

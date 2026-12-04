<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password');
            $t->enum('role', ['admin','cashier'])->default('cashier'); $t->rememberToken(); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->string('name');
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('purchase_price', 12, 2)->default(0); $t->decimal('selling_price', 12, 2)->default(0);
            $t->integer('stock')->default(0); $t->integer('reorder_level')->default(10);
            $t->string('emoji', 8)->nullable(); $t->enum('status', ['active','inactive'])->default('active'); $t->timestamps();
        });
        Schema::create('customers', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('phone')->nullable(); $t->string('nic')->nullable();
            $t->string('address')->nullable(); $t->enum('status', ['active','inactive'])->default('active'); $t->timestamps();
        });
        Schema::create('sales', function (Blueprint $t) {
            $t->id(); $t->string('invoice_no')->unique();
            $t->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('subtotal', 12, 2); $t->decimal('discount', 12, 2)->default(0);
            $t->decimal('tax', 12, 2)->default(0); $t->decimal('total', 12, 2);
            $t->string('payment_method')->default('cash'); $t->timestamps();
        });
        Schema::create('sale_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->integer('qty'); $t->decimal('price', 12, 2); $t->decimal('total', 12, 2); $t->timestamps();
        });
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type'); $t->integer('qty'); $t->integer('balance'); $t->string('note')->nullable(); $t->timestamps();
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary(); $t->text('value')->nullable();
        });
    }
    public function down(): void
    {
        foreach (['settings','stock_movements','sale_items','sales','customers','products','categories','users'] as $x) Schema::dropIfExists($x);
    }
};

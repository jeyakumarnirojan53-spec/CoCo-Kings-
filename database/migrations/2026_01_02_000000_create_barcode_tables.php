<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add barcode fields to products table if missing
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'barcode')) {
                $table->string('barcode', 100)->nullable()->after('code');
            }
            if (!Schema::hasColumn('products', 'brand')) {
                $table->string('brand', 100)->nullable()->after('category_id');
            }
            if (!Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 50)->default('Pcs')->after('brand');
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable()->after('emoji');
            }
        });

        // Create barcode_templates table
        if (!Schema::hasTable('barcode_templates')) {
            Schema::create('barcode_templates', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('width_mm')->default(50);
                $table->integer('height_mm')->default(30);
                $table->string('barcode_type')->default('Code 128');
                $table->boolean('show_product_name')->default(true);
                $table->boolean('show_sku')->default(true);
                $table->boolean('show_price')->default(true);
                $table->boolean('show_barcode_number')->default(true);
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        // Create barcode_print_jobs table
        if (!Schema::hasTable('barcode_print_jobs')) {
            Schema::create('barcode_print_jobs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->foreignId('template_id')->nullable()->constrained('barcode_templates')->nullOnDelete();
                $table->integer('quantity')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('barcode_print_jobs');
        Schema::dropIfExists('barcode_templates');
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['barcode', 'brand', 'unit', 'description', 'image']);
        });
    }
};

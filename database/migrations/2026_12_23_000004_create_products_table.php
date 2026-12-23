<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('products', function (Blueprint $table) {
        $table->id(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name', 180); $table->string('sku', 80)->nullable()->unique(); $table->string('barcode', 100)->nullable()->unique();
        $table->string('unit', 30)->default('����'); $table->decimal('cost_price', 12, 2)->default(0); $table->decimal('selling_price', 12, 2)->default(0);
        $table->unsignedInteger('quantity')->default(0); $table->unsignedInteger('min_stock')->default(5); $table->text('description')->nullable();
        $table->boolean('is_active')->default(true); $table->timestamps(); $table->index(['name', 'category_id']);
    }); }
    public function down(): void { Schema::dropIfExists('products'); }
};

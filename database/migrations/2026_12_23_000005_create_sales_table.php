<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('sales', function (Blueprint $table) {
        $table->id(); $table->string('invoice_number', 40)->unique(); $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        $table->decimal('subtotal', 12, 2); $table->decimal('discount', 12, 2)->default(0); $table->decimal('total', 12, 2);
        $table->decimal('paid_amount', 12, 2)->default(0); $table->decimal('change_amount', 12, 2)->default(0);
        $table->string('payment_method', 20)->default('cash'); $table->string('payment_status', 20)->default('unpaid');
        $table->text('notes')->nullable(); $table->timestamp('sold_at')->index(); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('sales'); }
};

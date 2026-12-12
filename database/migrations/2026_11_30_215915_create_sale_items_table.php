<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            // الفاتورة
            $table->foreignId('sale_id')
                ->constrained()
                ->cascadeOnDelete();

            // المنتج
            $table->foreignId('product_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // الاحتفاظ ببيانات المنتج وقت البيع
            $table->string('product_name');
            $table->string('barcode')->nullable();
            $table->string('unit')->default('piece');

            // الكميات والأسعار وقت البيع
            $table->decimal('quantity', 12, 3);
            $table->decimal('purchase_price', 12, 2)->default(0);
            $table->decimal('selling_price', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};

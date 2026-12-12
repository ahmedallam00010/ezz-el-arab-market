<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            // المنتج
            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            // المستخدم الذي سجل الحركة
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // نوع حركة المخزون
            $table->string('movement_type');

            // الكمية (دائماً موجبة)
            $table->decimal('quantity', 12, 3);

            // تكلفة الوحدة وقت الحركة
            $table->decimal('unit_cost', 12, 2)->default(0);

            // رصيد المخزون قبل وبعد الحركة
            $table->decimal('stock_before', 12, 3);
            $table->decimal('stock_after', 12, 3);

            // مرجع الحركة (فاتورة بيع أو شراء مثلاً)
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            // ملاحظات
            $table->text('notes')->nullable();

            // تاريخ الحركة
            $table->dateTime('movement_at');

            $table->timestamps();

            // فهارس للبحث
            $table->index(['product_id', 'movement_at']);
            $table->index(['movement_type', 'movement_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

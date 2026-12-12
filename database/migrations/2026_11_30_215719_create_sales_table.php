<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // رقم الفاتورة
            $table->string('invoice_number')->unique();

            // الموظف الذي نفذ عملية البيع
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // بيانات العميل (اختيارية)
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();

            // الحساب
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // الدفع
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('change_amount', 12, 2)->default(0);

            $table->string('payment_method')->default('cash');

            // حالة الفاتورة
            $table->string('status')->default('completed');

            // ملاحظات
            $table->text('notes')->nullable();

            // تاريخ البيع
            $table->dateTime('sold_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

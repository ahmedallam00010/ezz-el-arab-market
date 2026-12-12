<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();

            // رقم فاتورة الشراء
            $table->string('invoice_number')->unique();

            // المورد
            $table->string('supplier_name');
            $table->string('supplier_phone')->nullable();

            // المستخدم المسؤول
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // الحسابات
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // الدفع
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('remaining_amount', 12, 2)->default(0);

            // حالة الفاتورة
            $table->string('status')->default('received');

            // ملاحظات وتاريخ الشراء
            $table->text('notes')->nullable();
            $table->dateTime('purchased_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};

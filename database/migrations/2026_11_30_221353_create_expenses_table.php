<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            // بيانات المصروف
            $table->string('title');
            $table->string('category');
            $table->text('description')->nullable();

            // المبلغ
            $table->decimal('amount', 12, 2);

            // طريقة الدفع
            $table->string('payment_method')->default('cash');

            // الموظف المسؤول
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // تاريخ المصروف
            $table->dateTime('expense_date');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['category', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

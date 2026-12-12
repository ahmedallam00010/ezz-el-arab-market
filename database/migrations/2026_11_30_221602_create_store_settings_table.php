<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();

            // بيانات المحل
            $table->string('store_name')->default('سوبر ماركت أولاد عز العرب');
            $table->string('logo')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            // بيانات الفواتير
            $table->string('invoice_header')->nullable();
            $table->string('invoice_footer')->nullable();

            // إعدادات البيع
            $table->boolean('show_logo_on_invoice')->default(true);
            $table->boolean('allow_negative_stock')->default(false);
            $table->decimal('default_tax_rate', 5, 2)->default(0);

            // العملة
            $table->string('currency')->default('EGP');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sales_mode', 20)->default('piece')->after('description');
        });
        // الحفاظ على طريقة عرض المنتجات القديمة: المنتج ذو أكثر من وحدة يصبح اختيار أنواع/أشكال.
        DB::table('products')->whereIn('id', function ($q) {
            $q->select('product_id')->from('product_variants')->groupBy('product_id')->havingRaw('COUNT(*) > 1');
        })->update(['sales_mode' => 'shape']);
        // المنتج القديم ذو الوحدة الواحدة بالكيلو أو الجرام يصبح بيعًا بالوزن.
        DB::table('products')->whereIn('id', function ($q) {
            $q->select('product_id')->from('product_variants')->whereIn('unit', ['kg', 'gram'])
                ->groupBy('product_id')->havingRaw('COUNT(*) = 1');
        })->update(['sales_mode' => 'weight']);
    }
    public function down(): void { Schema::table('products', fn(Blueprint $table) => $table->dropColumn('sales_mode')); }
};

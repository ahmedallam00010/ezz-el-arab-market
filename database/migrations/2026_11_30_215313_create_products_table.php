
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // البيانات الأساسية للمنتج
            $table->string('name');
            $table->text('description')->nullable();

            // القسم
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            // صورة المنتج
            $table->string('image')->nullable();

            // حالة المنتج
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

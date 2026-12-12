<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->string('storefront_theme', 20)->default('green');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_manage_appearance')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('can_manage_appearance');
        });
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn('storefront_theme');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->string('storefront_hero_green')->nullable();
            $table->string('storefront_hero_red')->nullable();
            $table->string('storefront_hero_title')->nullable();
            $table->string('storefront_hero_subtitle')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn(['storefront_hero_green', 'storefront_hero_red', 'storefront_hero_title', 'storefront_hero_subtitle']);
        });
    }
};

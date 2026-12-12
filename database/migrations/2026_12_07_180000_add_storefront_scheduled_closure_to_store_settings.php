<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('store_settings')) {
            return;
        }

        $missing = [];
        foreach (['storefront_is_closed', 'storefront_reopens_at', 'storefront_closure_message'] as $column) {
            if (!Schema::hasColumn('store_settings', $column)) {
                $missing[] = $column;
            }
        }

        if ($missing) {
            Schema::table('store_settings', function (Blueprint $table) use ($missing) {
                if (in_array('storefront_is_closed', $missing, true)) {
                    $table->boolean('storefront_is_closed')->default(false);
                }
                if (in_array('storefront_reopens_at', $missing, true)) {
                    $table->dateTime('storefront_reopens_at')->nullable();
                }
                if (in_array('storefront_closure_message', $missing, true)) {
                    $table->string('storefront_closure_message', 1000)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn(['storefront_is_closed', 'storefront_reopens_at', 'storefront_closure_message']);
        });
    }
};

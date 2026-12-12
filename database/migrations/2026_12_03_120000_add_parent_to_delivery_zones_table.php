<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')
                ->constrained('delivery_zones')->nullOnDelete();
            $table->index(['parent_id', 'is_active']);
        });

        // Preserve existing delivery areas and keep them selectable at checkout.
        $legacyIds = DB::table('delivery_zones')->whereNull('parent_id')->pluck('id');
        if ($legacyIds->isNotEmpty()) {
            $groupId = DB::table('delivery_zones')->insertGetId([
                'name' => 'مناطق سابقة - صنّفها لاحقاً',
                'delivery_fee' => 0,
                'is_active' => true,
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('delivery_zones')->whereIn('id', $legacyIds)->update(['parent_id' => $groupId]);
        }
    }

    public function down(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};

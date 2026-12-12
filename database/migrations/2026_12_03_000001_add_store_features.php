<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('customers', function(Blueprint $t){$t->string('password')->nullable()->after('email');});
  Schema::table('categories', function(Blueprint $t){$t->decimal('discount_percentage',5,2)->default(0)->after('sort_order');});
  Schema::table('products', function(Blueprint $t){$t->decimal('discount_percentage',5,2)->default(0)->after('image');});
  Schema::create('delivery_zones', function(Blueprint $t){$t->id();$t->string('name')->unique();$t->decimal('delivery_fee',10,2)->default(0);$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::table('sales', function(Blueprint $t){$t->foreignId('delivery_zone_id')->nullable()->constrained('delivery_zones')->nullOnDelete();$t->decimal('delivery_fee',10,2)->default(0);});
 }
 public function down(): void {
  Schema::table('sales',function(Blueprint $t){$t->dropConstrainedForeignId('delivery_zone_id');$t->dropColumn('delivery_fee');});
  Schema::dropIfExists('delivery_zones');
  Schema::table('products',fn(Blueprint $t)=>$t->dropColumn('discount_percentage'));
  Schema::table('categories',fn(Blueprint $t)=>$t->dropColumn('discount_percentage'));
  Schema::table('customers',fn(Blueprint $t)=>$t->dropColumn('password'));
 }
};

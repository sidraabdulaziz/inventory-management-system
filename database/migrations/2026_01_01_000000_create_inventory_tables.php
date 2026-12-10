<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users', function(Blueprint $t){$t->id();$t->string('name');$t->string('email',190)->unique();$t->string('password');$t->enum('role',['owner','staff']);$t->rememberToken();$t->timestamps();});
  Schema::create('warehouses',function(Blueprint $t){$t->id();$t->string('name',100)->unique();$t->string('code',20)->unique();});
  Schema::create('suppliers',function(Blueprint $t){$t->id();$t->string('name',120);$t->string('email',190)->nullable();});
  Schema::create('products',function(Blueprint $t){$t->id();$t->string('sku',40)->unique();$t->string('name',120);$t->string('category',80);$t->unsignedInteger('reorder_level');$t->unsignedInteger('unit_cost_cents');});
  Schema::create('stocks',function(Blueprint $t){$t->foreignId('product_id')->constrained();$t->foreignId('warehouse_id')->constrained();$t->unsignedInteger('quantity')->default(0);$t->primary(['product_id','warehouse_id']);});
  Schema::create('purchase_orders',function(Blueprint $t){$t->id();$t->foreignId('supplier_id')->constrained();$t->foreignId('product_id')->constrained();$t->foreignId('warehouse_id')->constrained();$t->unsignedInteger('ordered');$t->unsignedInteger('received')->default(0);$t->foreignId('user_id')->constrained();$t->timestamps();});
  Schema::create('movements',function(Blueprint $t){$t->id();$t->uuid('reference')->index();$t->foreignId('product_id')->constrained();$t->foreignId('warehouse_id')->constrained();$t->foreignId('user_id')->constrained();$t->enum('kind',['receipt','issue','transfer_in','transfer_out','adjustment']);$t->integer('delta');$t->unsignedInteger('balance_after');$t->string('note',200);$t->timestamp('created_at');$t->index(['warehouse_id','created_at']);$t->index(['product_id','created_at']);});
 }
 public function down(): void {foreach(['movements','purchase_orders','stocks','products','suppliers','warehouses','users'] as $table) Schema::dropIfExists($table);}
};

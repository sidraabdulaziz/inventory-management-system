<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  if(DB::table('products')->exists() || DB::table('warehouses')->exists() || DB::table('suppliers')->exists()) throw new \RuntimeException('Seed only an empty inventory.');
  DB::transaction(function(){
   $data=require __DIR__.'/fixtures.php';
   foreach(['products','warehouses','suppliers'] as $table) DB::table($table)->insert($data[$table]);
  });
 }
}

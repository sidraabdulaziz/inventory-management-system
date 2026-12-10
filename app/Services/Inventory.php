<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DomainException;
final class Inventory {
 private function locks(int $product,array $warehouses): array {
  sort($warehouses,SORT_NUMERIC); $rows=[];
  foreach(array_unique($warehouses) as $warehouse){
   DB::table('stocks')->insertOrIgnore(['product_id'=>$product,'warehouse_id'=>$warehouse,'quantity'=>0]);
   $row=DB::table('stocks')->where('product_id',$product)->where('warehouse_id',$warehouse)->lockForUpdate()->first();
   if(!$row) throw new DomainException('Stock location unavailable.');
   $rows[$warehouse]=(int)$row->quantity;
  } return $rows;
 }
 private function write(int $product,int $warehouse,int $actor,int $delta,int $next,string $kind,string $note,string $ref): void {
  DB::table('stocks')->where('product_id',$product)->where('warehouse_id',$warehouse)->update(['quantity'=>$next]);
  DB::table('movements')->insert(['reference'=>$ref,'product_id'=>$product,'warehouse_id'=>$warehouse,'user_id'=>$actor,'kind'=>$kind,'delta'=>$delta,'balance_after'=>$next,'note'=>$note,'created_at'=>now()]);
 }
 public function move(int $product,int $warehouse,int $actor,int $delta,string $kind,string $note): void {
  if(!in_array($kind,['issue','adjustment'],true) || ($kind==='issue' && $delta>=0)) throw new DomainException('Invalid movement type.');
  DB::transaction(function() use($product,$warehouse,$actor,$delta,$kind,$note){$rows=$this->locks($product,[$warehouse]);$this->write($product,$warehouse,$actor,$delta,StockRules::balance($rows[$warehouse],$delta),$kind,$note,(string)Str::uuid());},3);
 }
 public function transfer(int $product,int $from,int $to,int $actor,int $quantity,string $note): void {
  if($from===$to) throw new DomainException('Choose different warehouses.');
  DB::transaction(function() use($product,$from,$to,$actor,$quantity,$note){$rows=$this->locks($product,[$from,$to]);[$a,$b]=StockRules::transfer($from,$to,$rows[$from],$rows[$to],$quantity);$ref=(string)Str::uuid();$this->write($product,$from,$actor,-$quantity,$a,'transfer_out',$note,$ref);$this->write($product,$to,$actor,$quantity,$b,'transfer_in',$note,$ref);},3);
 }
 public function receive(int $order,int $actor,int $quantity): void {
  DB::transaction(function() use($order,$actor,$quantity){$po=DB::table('purchase_orders')->where('id',$order)->lockForUpdate()->first();if(!$po) throw new DomainException('Purchase order not found.');$received=StockRules::receipt((int)$po->ordered,(int)$po->received,$quantity);$p=(int)$po->product_id;$w=(int)$po->warehouse_id;$rows=$this->locks($p,[$w]);$this->write($p,$w,$actor,$quantity,StockRules::balance($rows[$w],$quantity),'receipt','Purchase order #'.$order,(string)Str::uuid());DB::table('purchase_orders')->where('id',$order)->update(['received'=>$received,'updated_at'=>now()]);},3);
 }
}

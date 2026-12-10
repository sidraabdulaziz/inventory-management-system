<?php
namespace App\Http\Controllers;
use App\Services\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DomainException;
final class InventoryController {
 public function index(Request $r){
  $products=DB::table('products')->orderBy('name')->get()->map(fn($x)=>(array)$x)->all();
  $warehouses=DB::table('warehouses')->orderBy('name')->get()->map(fn($x)=>(array)$x)->all();
  $suppliers=DB::table('suppliers')->orderBy('name')->get()->map(fn($x)=>(array)$x)->all();
  $stocks=DB::table('stocks')->get()->map(fn($x)=>(array)$x)->all();
  $orders=DB::table('purchase_orders')->orderByRaw('CASE WHEN received < ordered THEN 0 ELSE 1 END')->orderByDesc('id')->limit(200)->get()->map(fn($x)=>(array)$x)->all();
  $openCount=DB::table('purchase_orders')->whereColumn('received','<','ordered')->count();
  $movements=DB::table('movements')->orderByDesc('id')->limit(200)->get()->map(fn($x)=>(array)$x)->all();
  $trend=DB::table('movements')->where('created_at','>=',now()->startOfDay()->subDays(6))->selectRaw("DATE(created_at) AS day, SUM(CASE WHEN kind = 'receipt' THEN delta ELSE 0 END) AS received, SUM(CASE WHEN kind = 'issue' THEN -delta ELSE 0 END) AS issued")->groupByRaw('DATE(created_at)')->get()->keyBy('day');
  $days=[];for($i=6;$i>=0;$i--){$day=now()->subDays($i);$v=$trend->get($day->format('Y-m-d'));$days[]=['label'=>$day->format('D'),'received'=>(int)($v->received??0),'issued'=>(int)($v->issued??0)];}
  return view('workspace',compact('products','warehouses','suppliers','stocks','orders','movements','days','openCount')+['preview'=>false,'owner'=>$r->user()->isOwner(),'actor'=>$r->user()->name,'csrf'=>csrf_token(),'message'=>session('message'),'errorsList'=>session('errors')?->all()??[],'base'=>url('/')]);
 }
 private function run(callable $work,string $section){try{$work();return redirect('/#'.$section)->with('message','Operation recorded.');}catch(DomainException $e){return redirect('/#'.$section)->withErrors(['operation'=>$e->getMessage()]);}}
 public function transfer(Request $r,Inventory $s){$d=$r->validate(['product'=>'required|integer|exists:products,id','from'=>'required|integer|exists:warehouses,id','to'=>'required|integer|exists:warehouses,id|different:from','quantity'=>'required|integer|min:1|max:1000000000','note'=>'required|string|max:200']);return $this->run(fn()=>$s->transfer($d['product'],$d['from'],$d['to'],$r->user()->id,$d['quantity'],$d['note']),'operations');}
 public function issue(Request $r,Inventory $s){$d=$r->validate(['product'=>'required|integer|exists:products,id','warehouse'=>'required|integer|exists:warehouses,id','quantity'=>'required|integer|min:1|max:1000000000','note'=>'required|string|max:200']);return $this->run(fn()=>$s->move($d['product'],$d['warehouse'],$r->user()->id,-$d['quantity'],'issue',$d['note']),'operations');}
 public function adjust(Request $r,Inventory $s){$d=$r->validate(['product'=>'required|integer|exists:products,id','warehouse'=>'required|integer|exists:warehouses,id','delta'=>'required|integer|between:-1000000000,1000000000|not_in:0','note'=>'required|string|max:200']);return $this->run(fn()=>$s->move($d['product'],$d['warehouse'],$r->user()->id,$d['delta'],'adjustment',$d['note']),'operations');}
 public function receive(Request $r,Inventory $s){$d=$r->validate(['order'=>'required|integer|exists:purchase_orders,id','quantity'=>'required|integer|min:1|max:1000000000']);return $this->run(fn()=>$s->receive($d['order'],$r->user()->id,$d['quantity']),'purchases');}
 public function purchase(Request $r){$d=$r->validate(['product_id'=>'required|integer|exists:products,id','warehouse_id'=>'required|integer|exists:warehouses,id','supplier_id'=>'required|integer|exists:suppliers,id','ordered'=>'required|integer|min:1|max:1000000000']);return $this->run(fn()=>DB::table('purchase_orders')->insert($d+['received'=>0,'user_id'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]),'purchases');}
 public function catalog(Request $r,string $type){$rules=match($type){'product'=>['sku'=>'required|string|max:40|unique:products,sku','name'=>'required|string|max:120','category'=>'required|string|max:80','reorder_level'=>'required|integer|min:0|max:1000000000','unit_cost_cents'=>'required|integer|min:0|max:1000000000'],'warehouse'=>['name'=>'required|string|max:100|unique:warehouses,name','code'=>'required|string|max:20|unique:warehouses,code'],'supplier'=>['name'=>'required|string|max:120','email'=>'nullable|email|max:190']};$d=$r->validate($rules);return $this->run(fn()=>DB::table($type.'s')->insert($d),'catalog');}
}

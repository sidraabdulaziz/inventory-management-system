<?php
require __DIR__.'/../app/Services/StockRules.php';
use App\Services\StockRules as R;
$n=0;function check($actual,$expected){global $n;if($actual!==$expected)throw new RuntimeException('Unexpected result');$n++;}function reject($f){global $n;try{$f();}catch(DomainException){$n++;return;}throw new RuntimeException('Expected domain exception');}
check(R::balance(8,-8),0);check(R::balance(0,8),8);check(R::balance(8,2),10);reject(fn()=>R::balance(8,-9));reject(fn()=>R::balance(0,0));reject(fn()=>R::balance(R::MAX,1));reject(fn()=>R::balance(-1,2));reject(fn()=>R::balance(1,-R::MAX-1));check(R::receipt(100,40,25),65);check(R::receipt(100,40,60),100);reject(fn()=>R::receipt(100,40,61));reject(fn()=>R::receipt(100,40,0));reject(fn()=>R::receipt(100,100,1));reject(fn()=>R::receipt(100,101,1));check(R::transfer(1,2,60,40,15),[45,55]);check(R::transfer(2,1,10,0,10),[0,10]);reject(fn()=>R::transfer(1,1,60,40,15));reject(fn()=>R::transfer(1,2,2,40,3));reject(fn()=>R::transfer(1,2,10,40,0));reject(fn()=>R::transfer(1,2,10,R::MAX,1));
for($a=1;$a<=100;$a++){[$x,$y]=R::transfer(1,2,$a,17,$a);check($x+$y,$a+17);}echo "$n domain checks passed\n";

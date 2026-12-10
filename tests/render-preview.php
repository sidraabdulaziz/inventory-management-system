<?php
extract(require __DIR__.'/../database/seeders/fixtures.php');
$stocks=[];$quantities=[[240,190,90],[125,70,32],[310,120,80],[96,66,43],[8,4,3],[140,85,65],[4,5,3],[52,18,20]];
foreach($quantities as $p=>$row)foreach($row as $w=>$q)$stocks[]=['product_id'=>$p+1,'warehouse_id'=>$w+1,'quantity'=>$q];
$orders=[];foreach([[1042,1,1,1,300,200],[1041,2,5,2,100,0],[1040,3,3,3,250,100],[1039,1,7,1,120,120]] as $r)$orders[]=array_combine(['id','supplier_id','product_id','warehouse_id','ordered','received'],$r);
$days=[];foreach([['Wed',160,98],['Thu',220,140],['Fri',185,156],['Sat',90,120],['Sun',110,75],['Mon',290,190],['Tue',240,175]] as $r)$days[]=array_combine(['label','received','issued'],$r);
$movements=[];foreach([[1,1,'receipt',120,240],[2,2,'issue',-15,70],[5,2,'transfer_in',4,4],[5,1,'transfer_out',-4,8],[7,3,'adjustment',-2,3]] as $i=>$r){$m=array_combine(['product_id','warehouse_id','kind','delta','balance_after'],$r);$movements[]=$m+['reference'=>'DEMO-'.($i===3?3:$i+1),'user_id'=>1,'note'=>'Sample movement','created_at'=>'2026-12-08 10:'.(50-$i*5).':00'];}
$openCount=3;$preview=true;$owner=true;$actor='Demo operator';$csrf='';$base='';$message=null;$errorsList=[];require __DIR__.'/../resources/views/workspace.php';

<?php
return [
 'products'=>array_map(fn($x)=>array_combine(['id','sku','name','category','reorder_level','unit_cost_cents'],$x),[[1,'ST-1042','Studio headphones','Electronics',35,7800],[2,'ST-1088','Aluminium desk stand','Accessories',20,3200],[3,'ST-1164','Everyday canvas bag','Lifestyle',30,2400],[4,'ST-1201','Wireless keyboard','Electronics',25,5600],[5,'ST-1320','Ceramic travel mug','Lifestyle',20,1800],[6,'ST-1398','USB-C hub','Accessories',30,4500],[7,'ST-1420','Monitor light bar','Electronics',15,4200],[8,'ST-1484','Desk organizer','Accessories',20,1600]]),
 'warehouses'=>[['id'=>1,'name'=>'East distribution','code'=>'EAST'],['id'=>2,'name'=>'West fulfilment','code'=>'WEST'],['id'=>3,'name'=>'Central depot','code'=>'CENT']],
 'suppliers'=>[['id'=>1,'name'=>'Atlas Supply Co.','email'=>'orders@example.test'],['id'=>2,'name'=>'Meridian Goods','email'=>'sales@example.test'],['id'=>3,'name'=>'Studio Wholesale','email'=>'stock@example.test']]
];

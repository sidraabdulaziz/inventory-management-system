<?php
namespace App\Services;
use DomainException;
final class StockRules {
 public const MAX = 1000000000;
 public static function balance(int $current,int $delta): int {
  if($current<0 || $current>self::MAX || $delta===0 || $delta < -self::MAX || $delta>self::MAX) throw new DomainException('Invalid stock movement.');
  $next=$current+$delta;
  if($next<0) throw new DomainException('Insufficient stock.');
  if($next>self::MAX) throw new DomainException('Stock limit exceeded.');
  return $next;
 }
 public static function receipt(int $ordered,int $received,int $quantity): int {
  if($ordered<1 || $received<0 || $received>$ordered || $quantity<1 || $quantity>$ordered-$received) throw new DomainException('Receipt exceeds outstanding purchase quantity.');
  return $received+$quantity;
 }
 public static function transfer(int $from,int $to,int $source,int $destination,int $quantity): array {
  if($from===$to || $quantity<=0) throw new DomainException('Select distinct warehouses and a positive quantity.');
  return [self::balance($source,-$quantity),self::balance($destination,$quantity)];
 }
}

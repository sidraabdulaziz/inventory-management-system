<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{SessionController,InventoryController};
Route::middleware('guest')->group(function(){Route::get('/login',[SessionController::class,'create'])->name('login');Route::post('/login',[SessionController::class,'store'])->middleware('throttle:5,1');});
Route::middleware('auth')->group(function(){
 Route::get('/',[InventoryController::class,'index']);Route::post('/logout',[SessionController::class,'destroy']);
 Route::post('/transfer',[InventoryController::class,'transfer']);Route::post('/issue',[InventoryController::class,'issue']);Route::post('/receive',[InventoryController::class,'receive']);
 Route::middleware('owner')->group(function(){Route::post('/adjust',[InventoryController::class,'adjust']);Route::post('/purchase',[InventoryController::class,'purchase']);Route::post('/catalog/{type}',[InventoryController::class,'catalog'])->whereIn('type',['product','warehouse','supplier']);});
});

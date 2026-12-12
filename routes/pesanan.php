<?php
// Modul Anggota 2: Keranjang & Pesanan
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{CartController,OrderController};

Route::get('/keranjang',[CartController::class,'index'])->name('cart');
Route::post('/keranjang/{product}',[CartController::class,'add'])->name('cart.add');
Route::patch('/keranjang/{product}',[CartController::class,'update'])->name('cart.update');
Route::delete('/keranjang/{product}',[CartController::class,'remove'])->name('cart.remove');
Route::middleware('auth')->group(function(){
    Route::get('/checkout',[OrderController::class,'checkout'])->name('checkout');
    Route::post('/checkout',[OrderController::class,'store'])->name('checkout.store');
    Route::get('/pesanan-saya',[OrderController::class,'mine'])->name('orders.mine');
});

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{StoreController,CartController,CheckoutController,OrderController};
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\{DashboardController,CategoryController,ProductController,StockController,PaymentMethodController,AdminOrderController,CustomerController,ReportController};
Route::get('/',[StoreController::class,'home'])->name('home');
Route::get('/products',[StoreController::class,'index'])->name('products.index');
Route::get('/products/{slug}',[StoreController::class,'show'])->name('products.show');
Route::get('/cart',[CartController::class,'index'])->name('cart.index');
Route::post('/cart/{product}',[CartController::class,'add'])->name('cart.add');
Route::patch('/cart/{product}',[CartController::class,'update'])->name('cart.update');
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'loginForm'])->name('login');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');Route::get('/register',[AuthController::class,'registerForm'])->name('register');Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');});
Route::middleware('auth')->group(function(){Route::post('/logout',[AuthController::class,'logout'])->name('logout');Route::get('/checkout',[CheckoutController::class,'index'])->name('checkout.index');Route::post('/checkout',[CheckoutController::class,'store'])->middleware('throttle:10,1')->name('checkout.store');Route::get('/orders',[OrderController::class,'index'])->name('orders.index');Route::get('/orders/{order}',[OrderController::class,'show'])->name('orders.show');Route::post('/orders/{order}/proof',[OrderController::class,'proof'])->middleware('throttle:5,1')->name('orders.proof');});
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function(){
 Route::get('/',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('categories',CategoryController::class)->except(['show','create','edit']);
 Route::resource('products',ProductController::class)->except(['show']);
 Route::get('/stock',[StockController::class,'index'])->name('stock.index');Route::post('/stock/{product}',[StockController::class,'update'])->name('stock.update');
 Route::resource('payment-methods',PaymentMethodController::class)->except(['show','create','edit']);
 Route::get('/orders',[AdminOrderController::class,'index'])->name('orders.index');Route::get('/orders/{order}',[AdminOrderController::class,'show'])->name('orders.show');Route::post('/orders/{order}/review',[AdminOrderController::class,'review'])->name('orders.review');Route::post('/orders/{order}/complete',[AdminOrderController::class,'complete'])->name('orders.complete');Route::post('/orders/{order}/cancel',[AdminOrderController::class,'cancel'])->name('orders.cancel');Route::get('/orders/{order}/proof',[AdminOrderController::class,'proof'])->name('orders.proof');
 Route::get('/customers',[CustomerController::class,'index'])->name('customers.index');Route::get('/customers/{user}',[CustomerController::class,'show'])->name('customers.show');
 Route::get('/reports',[ReportController::class,'index'])->name('reports.index');Route::get('/reports/excel',[ReportController::class,'excel'])->name('reports.excel');Route::get('/reports/pdf',[ReportController::class,'pdf'])->name('reports.pdf');
});

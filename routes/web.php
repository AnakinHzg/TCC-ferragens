<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Rotas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre', [HomeController::class, 'about'])->name('about');
Route::get('/contato', [HomeController::class, 'contact'])->name('contact');
Route::post('/contato', [HomeController::class, 'contactStore'])->name('contact.store');

// Rotas de produtos
Route::get('/produtos', [ProductController::class, 'index'])->name('products.index');
Route::get('/produtos/buscar', [ProductController::class, 'search'])->name('products.search');
Route::get('/produtos/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categoria/{slug}', [ProductController::class, 'byCategory'])->name('products.category');

// Rota pública do carrinho
Route::get('/carrinho/count', [CartController::class, 'count'])->name('cart.count');
Route::middleware(['auth'])->group(function () {
    // Carrinho
    Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrinho/adicionar', [CartController::class, 'add'])->name('cart.add');

    // Pedidos
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/pedidos', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pedido-confirmado', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::put('/carrinho/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrinho/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/carrinho', [CartController::class, 'clear'])->name('cart.clear');
    // Pedidos
    Route::get('/pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedidos/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pedido-sucesso/{orderNumber}', [OrderController::class, 'success'])->name('orders.success');
    Route::get('/pedido-confirmacao/{id}', [OrderController::class, 'deliveryConfirmation'])->name('orders.delivery-confirmation');
    // Avaliações
    Route::post('/avaliacoes', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/avaliacoes/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/avaliacoes/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/produtos/{id}/avaliacoes', [ReviewController::class, 'getProductReviews'])->name('reviews.product');
});
// Rotas do painel administrativo
Route::prefix("admin")->name("admin.")->middleware(["auth", "admin"])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Produtos
    Route::resource("products", AdminProductController::class);
    // Pedidos
    Route::get('/pedidos', [AdminController::class, 'orders'])->name('orders');
    Route::get('/pedidos/{id}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::put('/pedidos/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    // Avaliações (moderação)
    Route::get('/avaliacoes', [AdminController::class, 'reviews'])->name('reviews');
    Route::put('/avaliacoes/{id}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/avaliacoes/{id}', [AdminController::class, 'rejectReview'])->name('reviews.reject');
    // Usuários
    Route::resource("users", AdminUserController::class);
});



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

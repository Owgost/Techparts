<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


route::get('/', [ProductController::class, 'index'])->name('home');

route::get('/viewproduct', [ProductController::class, 'index'])->name('product.view');
route::get('/productview', [ProductController::class, 'manage_product'])->name('product.list');
route::get('/product/add', [ProductController::class, 'product_create'])->name('product.create');
route::post('/product/add', [ProductController::class, 'product_save'])->name('product.save');
route::get('/transaction', [ProductController::class, 'transaction'])->name('product.transaction');
route::get('/account', [ProductController::class, 'account'])->name('product.account');
Route::get('/product/{product_id}/edit', [ProductController::class, 'product_edit'])->name('product.edit');
route::put('/product/update/{product_id}', [ProductController::class, 'product_update'])->name('product.update');
route::delete('/product/{product_id}/delete', [ProductController::class, 'product_delete'])->name('product.delete');
route::post('/product/save', [ProductController::class, 'store'])->name('product.save');
Route::get('/products/pdf', [ProductController::class, 'downloadPDF'])->name('products.pdf');
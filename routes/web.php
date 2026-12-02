<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SapaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Ravelio G.S.',
        'kelas' => 'D4SM-48-04',
        'nim'   => '707082400056',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');
Route::get('/product/addProduct', [ProductController::class, 'addProduct'])
    ->name('product.create');
Route::post('/product', [ProductController::class, 'store'])
    ->name('product.store');
Route::get('/product/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')->name('product.show');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])
    ->whereNumber('id')->name('product.edit');
Route::put('/product/{id}', [ProductController::class, 'update'])
    ->whereNumber('id')->name('product.update');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])
    ->whereNumber('id')->name('product.destroy');
Route::resource('/category', CategoryController::class)->only(['index']);

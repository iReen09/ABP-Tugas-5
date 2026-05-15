<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\VariantController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/login', function () {
    if (Auth::check()) return redirect('/products');
    return view('login');
})->name('login');

Route::post('/login', [SiteController::class, 'auth']);

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/variants/create', [VariantController::class, 'create'])->name('variants.create');
    Route::post('/products/{product}/variants', [VariantController::class, 'store'])->name('variants.store');
});

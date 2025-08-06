<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\MediaController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\MenuController;
use App\Http\Controllers\Dashboard\SiteController;
use App\Http\Controllers\Dashboard\SliderController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/




Auth::routes();
Route::get('auth/facebook', [FacebookController::class, 'facebookRedirect'])->name('facebook');
Route::get('auth/facebook/callback', [FacebookController::class, 'loginWithFacebook']);
Route::prefix('/admin')->group(function () {
    Route::resource('/login', AdminAuthController::class);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::group(['middleware' => ['auth']], function () {
    Route::resource('/cart', CartController::class)->except('update');
    Route::put('/cart', [CartController::class, 'update'])->name('cart.update');
    Route::resource('/checkout', CheckoutController::class);
});

Route::group(['prefix' => '/dashboard', 'middleware' => ['auth:admin']], function () {
    Route::get('/', function () {
        return view('dashboard.index');
    });
    Route::GET('/menu/ajax', [MenuController::class, 'ajax']);
    Route::GET('/menu/{id}', [MenuController::class, 'index']);
    Route::post('/menu/order', [MenuController::class, 'order']);

    Route::resource('/menu', MenuController::class)->except('create', 'store');
    Route::get('/menu/create/{id}', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu/store/{id}', [MenuController::class, 'store'])->name('menu.store');
    Route::resource('/product', ProductController::class);
    Route::resource('/brand', BrandController::class);
    Route::post('/product/ajax', [ProductController::class, 'ajax'])->name('product.ajax');
    Route::resource('/category', CategoryController::class);
    Route::resource('/media', MediaController::class);
    Route::POST('/media/ajax', [MediaController::class, 'ajax']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);
    Route::GET('/site/edit', [SiteController::class, 'edit']);
    Route::PUT('/site/update', [SiteController::class, 'update'])->name('site.update');
    Route::resource('/site', SiteController::class)->only('create', 'store');
    Route::resource('/slider', SliderController::class);
});
Route::get('/', [FrontController::class, 'index']);
Route::get('/ajax', [FrontController::class, 'ajax']);
Route::get('{permalink}', [FrontController::class, 'product']);
Route::get('{permalink}/{brand}', [FrontController::class, 'categoryBrand']);

require __DIR__ . '/auth.php';


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
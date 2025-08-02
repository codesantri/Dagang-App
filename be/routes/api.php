<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Public\CartController;

use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Public\SliderController;
use App\Http\Controllers\Api\Public\ProductController;

use App\Http\Controllers\Api\Customer\RatingController;
use App\Http\Controllers\Api\Public\CallbackController;
use App\Http\Controllers\Api\Public\CategoryController;
use App\Http\Controllers\Api\Public\CheckoutController;
use App\Http\Controllers\Api\Customer\MyOrderController;
use App\Http\Controllers\Api\Public\RajaOngkirController;
use App\Http\Controllers\Api\Customer\MyProfileController;

//route group customer

Route::group(['prefix' => 'auth'], function () {
    /**
     * route "/register"
     * @method "POST"
     */
    Route::post('/register', RegisterController::class)->name('customer.register');
    /**
     * route "/login"
     * @method "POST"
     */
    Route::post('/login', LoginController::class)->name('customer.login');
    
    /**
     * route "/logout"
     * @method "POST"
     */
    Route::post('/logout', LogoutController::class)->name('customer.logout');
    /**
     * route "/my-orders/{snap_token}"
     * @method "GET"
     */
});

Route::group(['prefix' => 'customer'], function () {
    Route::get('/my-orders/{snap_token}', [MyOrderController::class, 'show'])->name('customer.my-orders.show');
    /**
     * route "/profile"
     * @method "GET"
     */
    Route::get('/profile', [MyProfileController::class, 'index'])->name('profile');

    /**
     * route "/profile"
     * @method "POST"
     */
    Route::post('/profile', [MyProfileController::class, 'update'])->name('profile.update');

    /**
     * route "/password"
     * @method "POST"
     */
    Route::post('/update-password', [MyProfileController::class, 'updatePassword'])->name('profile.password.update');

    /**
     * route "/ratings"
     * @method "POST"
     */
    Route::post('/ratings', RatingController::class)->name('ratings');
});

//route group public
Route::group(['prefix' => 'public'], function () {
    /**
     * route "/sliders"
     * @method "GET"
     */
    Route::get('/sliders', SliderController::class)->name('public.sliders');
    /**   try {
      await 
    } catch (error) {
      
    }
     * route "/categories"
     * @method "GET"
     */
    Route::get('/categories', [CategoryController::class, 'index'])->name('public.categories');
    /**
     * route "/categories/{slug}"
     * @method "GET"
     */
    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('public.categories.show');
    /**
     * route "/products"
     * @method "GET"
     */
    Route::get('/products', [ProductController::class, 'index'])->name('public.products');
    /**
     * route "/products-popular"
     * @method "GET"
     */
    Route::get('/products/populars', [ProductController::class, 'ProductPopular'])->name('public.products.popular');
    /**
     * route "/products/{slug}"
     * @method "GET"
     */
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('public.products.show');
    /**
     * route "/carts"
     * @method "GET"
     */
    Route::get('/carts', [CartController::class, 'index'])->name('public.carts');

    /**
     * route "/carts"
     * @method "POST"
     */
    Route::post('/carts', [CartController::class, 'store'])->name('public.carts.store');

    /**
     * route "/carts/increment"
     * @method "POST"
     */
    Route::post('/carts/increment', [CartController::class, 'IncrementCart'])->name('public.carts.increment');

    /**
     * route "/carts/decrement"
     * @method "POST"
     */
    Route::post('/carts/decrement', [CartController::class, 'DecrementCart'])->name('public.carts.decrement');

    /**
     * route "/carts/destroy"
     * @method "POST"
     */
    Route::delete('/carts/{id}', [CartController::class, 'destroy'])->name('public.carts.destroy');
    /**
     * route "/search-destination"
     * @method "GET"
     */
    /**
     * route "/provinces"
     * @method "GET"
     */
    Route::get('/provinces', [RajaOngkirController::class, 'getProvinces'])->name('public.provinces');

    /**
     * route "/cities"
     * @method "GET"
     */
    Route::get('/cities', [RajaOngkirController::class, 'getCities'])->name('public.cities');

    /**
     * route "/ongkir"
     * @method "POST"
     */
    Route::post('/check-ongkir', [RajaOngkirController::class, 'checkOngkir'])->name('public.ongkir');

    /**
     * route "checkout"
     * @method "POST"
     */
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('public.checkout');
});

//route callback midtrans
Route::post('/callback', CallbackController::class)->name('public.callback');



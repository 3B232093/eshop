<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\OrderController;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::resource('products', ProductController::class); /* ->only([
    'index', 'show', 'store', 'update','destroy', 
]);*/

/*
products.index   GET        /products                 顯示所有商品列表（前台：所有商品）
products.create  GET        /products/create          顯示新增商品表單
products.store   POST       /products                 儲存新增商品（送出新增表單）
products.show    GET        /products/{product}       顯示單一商品頁（前台：單一商品）
products.edit    GET        /products/{product}/edit  顯示編輯商品表單
products.update  PUT/PATCH  /products/{product}       儲存更新商品（送出編輯表單）
products.destroy DELETE     /products/{product}       刪除商品
（與 blog 專案的 admin/... 路由相比：差別主要是多了 admin 前綴，用在管理後台）
*/

Route::middleware('auth')->group(function () {
    Route::resource('cart_items', CartItemController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('orders', OrderController::class);
});
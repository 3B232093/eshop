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

Route::resource('products', ProductController::class)->only([
    'index', 'show', 'store', 'update','destroy',
]);

// （作業要你把每個路由的 URI / HTTP 動詞 / 對應方法寫成註解，寫在這行下面）
// GET      /products                 -> ProductController@index    (products.index)
// GET      /products/create          -> ProductController@create   (products.create)
// POST     /products                 -> ProductController@store    (products.store)
// GET      /products/{product}       -> ProductController@show     (products.show)
// GET      /products/{product}/edit  -> ProductController@edit     (products.edit)
// PUT/PATCH/products/{product}       -> ProductController@update   (products.update)
// DELETE   /products/{product}       -> ProductController@destroy  (products.destroy)

Route::middleware('auth')->group(function () {
    Route::resource('cart_items', CartItemController::class);
});

Route::middleware('auth')->group(function () {
    Route::resource('orders', OrderController::class);
});
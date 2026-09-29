<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeyPurchaseController;
use App\Http\Controllers\MbPaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/tai-khoan', [AuthController::class, 'account'])
        ->name('account');

    Route::post('/tai-khoan/doi-mat-khau', [AuthController::class, 'updatePassword'])
        ->name('account.password.update');

    Route::get('/key-da-mua', [KeyPurchaseController::class, 'myKeys']) ->name('purchase.my-keys');
    Route::get('/don-hang', [KeyPurchaseController::class, 'myOrders'])
        ->name('purchase.my-orders');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});



Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// key

Route::middleware('auth')->group(function () {
    Route::get('/mua-key', [KeyPurchaseController::class, 'index'])
        ->name('purchase');

    Route::post('/mua-key', [KeyPurchaseController::class, 'purchase'])
        ->name('purchase.store');

    Route::get('/mua-key/{order}', [KeyPurchaseController::class, 'show'])
        ->name('purchase.show');
});
    



Route::post('/api/mb/payment', [MbPaymentController::class, 'webhook'])
    ->name('mb.payment.webhook');


<?php

use Illuminate\Support\Facades\Route;
use UnimontesCead\SsoClient\Http\Controllers\SsoAuthController;

Route::middleware('web')
    ->prefix(config('sso.routes.prefix', 'auth/sso'))
    ->group(function () {
        Route::get('redirect', [SsoAuthController::class, 'redirect'])->name('sso.redirect');
        Route::get('callback', [SsoAuthController::class, 'callback'])->name('sso.callback');
        Route::post('logout', [SsoAuthController::class, 'logout'])->name('sso.logout');
    });

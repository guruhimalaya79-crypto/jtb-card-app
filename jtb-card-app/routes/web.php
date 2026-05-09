<?php

use App\Http\Controllers\PublicCardController;
use App\Http\Controllers\PublicEmployeeActionRedirectController;
use App\Http\Controllers\PublicEmployeeQrCodeDownloadController;
use App\Http\Controllers\PublicEmployeeVcardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/c/{publicSlug}/vcard', PublicEmployeeVcardController::class)
    ->name('public-card.vcard');

Route::get('/c/{publicSlug}/qr-code', PublicEmployeeQrCodeDownloadController::class)
    ->name('public-card.qr-code.download');

Route::get('/c/{publicSlug}/action/{action}', PublicEmployeeActionRedirectController::class)
    ->whereIn('action', ['whatsapp', 'email', 'call'])
    ->name('public-card.action.redirect');

Route::get('/c/{publicSlug}', [PublicCardController::class, 'show'])
    ->name('public-card.show');

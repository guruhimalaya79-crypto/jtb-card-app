<?php


use App\Http\Controllers\PublicCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/c/{publicSlug}', [PublicCardController::class, 'show'])
    ->name('public-card.show');

Route::get('/c/{publicSlug}/vcard', \App\Http\Controllers\PublicEmployeeVcardController::class)
    ->name('public-card.vcard');

<?php


use App\Http\Controllers\PublicCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/c/{publicSlug}', [PublicCardController::class, 'show'])
    ->where('publicSlug', '[A-Za-z0-9\-]+')
    ->name('public-cards.show');

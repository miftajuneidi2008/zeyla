<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/contact', [ContactController::class, 'store'])
    // ->middleware('throttle:5,10')
    ->name('contact.store');

require __DIR__.'/admin.php';

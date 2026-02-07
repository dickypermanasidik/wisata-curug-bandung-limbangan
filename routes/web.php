<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestimonialController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/testimonials', [TestimonialController::class, 'index']);
Route::post('/api/testimonials', [TestimonialController::class, 'store']);
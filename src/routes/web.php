<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/franchise-inquiry', [HomeController::class, 'submitFranchise'])->name('franchise.submit');
Route::get('/franchise-inquiries', [HomeController::class, 'inquiries'])->name('franchise.inquiries');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResumeController;

Route::get('/NikeshKumar', [ResumeController::class, 'index'])->name('NikeshKumar');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassProfileController;

Route::get('/', [ClassProfileController::class, 'index']);
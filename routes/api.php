<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\SparePartUsageController;

// untuk fetch data spare part
Route::get('/spare-parts', [SparePartController::class, 'index']);

// untuk record penggunaan spare part
Route::post('/spare-parts/usage/record', [SparePartUsageController::class, 'store']);

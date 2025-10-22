<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SparePartController;


Route::get('/', function () {
    return redirect('/spare-parts');
});

//Tampilan Utama dashboard
Route::get('/spare-parts', [SparePartController::class, 'viewDashboard'])->name('spareparts.dashboard');

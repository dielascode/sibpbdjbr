<?php

use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\LogisticController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.auth.login');
})->name('login');

Route::post('/loginproses', [AuthLoginController::class, 'login']);

Route::prefix('adminlogistik')->group(function(){
    Route::resource('logistik', LogisticController::class)->except(['show']);
});

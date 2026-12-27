<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::prefix('admin')->controller(\App\Http\Controllers\PanelController::class)->group(function () {
    Route::get('/', 'index');
    Route::post('ingresar', 'login')->middleware('throttle:5,1');
    Route::post('salir', 'logout');
    Route::post('proyectos/{id?}', 'save')->whereNumber('id');
});

<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ejemplo de componentes
Route::get('/ejemplo', function () {
    return view('ejemplo-componentes');
})->name('ejemplo');

// Rutas públicas del blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

// Rutas de páginas personalizadas (debe estar al final para no interferir con otras rutas)
Route::get('/{page}', [PageController::class, 'show'])->name('page.show');

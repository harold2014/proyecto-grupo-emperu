<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/catalogo', [SiteController::class, 'catalog'])->name('catalogo');
Route::get('/aplicaciones', [SiteController::class, 'applications'])->name('aplicaciones');
Route::get('/aplicacion/{slug}', [SiteController::class, 'application'])->name('aplicacion');
Route::get('/productos/{slug}', [SiteController::class, 'product'])->name('producto');
Route::get('/favoritos', [SiteController::class, 'favorites'])->name('favoritos');
Route::get('/nosotros', [SiteController::class, 'about'])->name('nosotros');
Route::get('/contacto', [SiteController::class, 'contact'])->name('contacto');

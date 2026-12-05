<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeerController; //siger hvilket namespace den skal bruge
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

Route::get('/',[BeerController::class, 'index'])->name('beer.index');

Route::get('/create',[BeerController::class, 'create'])->name('beer.create')->middleware('auth');

Route::get('/mybeers',[BeerController::class, 'mybeers'])->name('beer.mybeers')->middleware('auth');

Route::get('/beer/{beer}', [BeerController::class, 'show'])->name('beer.show');

Route::post('/beer', [BeerController::class, 'store'])->name('beer.store')->middleware('auth');

Route::delete('/beer/{beer}', [BeerController::class, 'destroy'])->name('beer.destroy')->middleware('auth');

Route::get('/beer/{beer}/image', [BeerController::class, 'image'])->name('beer.image');

//edit
//Route::get('beer/{beer}/edit', [BeerController::class, 'edit'])->name('beer.edit')->middleware('auth');

Route::put('beer/{beer}', [BeerController::class, 'update'])->name('beer.update')->middleware('auth');

//registration
Route::get('/register',[RegisterController::class, 'create'])->name('register.create')->middleware('guest');

Route::post('/register',[RegisterController::class, 'store'])->name('register.store')->middleware('guest');

//login
Route::get('/login',[LoginController::class, 'create'])->name('login')->middleware('guest');

Route::post('/login',[LoginController::class, 'store'])->name('login.store')->middleware('guest');

//logout
Route::post('/logout',[LoginController::class, 'destroy'])->name('logout')->middleware('auth');


//ajax
Route::get('/beers/list',[BeerController::class, 'list'])->name('beer.list');

Route::get('/beers',[BeerController::class, 'indexJson']);

Route::post('/beers',[BeerController::class, 'storeJson'])->name('beers.store')->middleware('auth');

Route::get('/beers/{beer}', [BeerController::class, 'showJson']);

Route::get('beer/{beer}/edit', [BeerController::class, 'edit'])->name('beer.edit');
//Route::get('/beers/{beer}/edit', [BeerController::class, 'editJson']);
Route::put('/beers/{beer}', [BeerController::class, 'updateJson'])->middleware('auth');

Route::delete('/beers/{beer}', [BeerController::class, 'deleteJson'])->middleware('auth');

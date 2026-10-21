<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeerController; //siger hvilket namespace den skal bruge

Route::get('/',[BeerController::class, 'index'])->name('beer.index');

Route::get('/create',[BeerController::class, 'create'])->name('beer.create');

Route::get('/mybeers',[BeerController::class, 'mybeers'])->name('beer.mybeers');

Route::get('/login',[BeerController::class, 'login'])->name('beer.login');


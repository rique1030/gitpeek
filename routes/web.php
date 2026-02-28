<?php

use App\Http\Controllers\GitController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('app'));
Route::get('/dates', fn () => view('app'))->name('dates');
Route::get('/popularity', fn () => view('app'));
Route::get('/activity', fn () => view('app'));
Route::get('/technical', fn () => view('app'));
Route::get('/quality-signal', fn () => view('app'));
Route::get('/links', fn () => view('app'));


Route::post('/fetch', [GitController::class, 'fetch'])->name('fetch');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\productcontroller;

Route::get('/product', [ProductController::class, 'index']);

Route::get('/product',[productcontroller::class, 'index']);

Route::get('/product/add',[productcontroller::class,'create']);

Route::post('/product/save',[productcontroller::class,'save']);

Route::get('/product/{id}/edit',[productcontroller::class,'edit']);

Route::put('/product/update/{id}',[productcontroller::class,'update']);

Route::delete('/product/{id}/delete',[productcontroller::class,'delete']);
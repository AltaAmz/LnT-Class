<?php

use App\Http\Controllers\ItemsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function(){
    return view('home');
});

Route::get('/collection', function(){
    return view('collection');
});

Route::get('/register', function(){
    return view('register');
});

Route::post('/submit', function(){
    return true;
});

Route::prefix('item')->group(function (){
    Route::get('/add', [ItemsController::class , 'addItemView'])->name('view.add.item');
    Route::get('/list', [ItemsController::class, 'getItems'])->name('list.item');
    Route::get('/{id}', [ItemsController::class, 'updateItemView'])->name('view.update.item');
    Route::put('/{id}', [ItemsController::class , 'updateItem'])->name('update.item');
    Route::delete('/{id}', [ItemsController::class, 'deleteItem'])->name('delete.item');
    Route::post('/add', [ItemsController::class, 'addItem'])->name('add.item');
});
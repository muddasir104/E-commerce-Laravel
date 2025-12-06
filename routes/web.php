<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('UI.index');
});

Route::get('/add-category', function () {
    return view('add_category');
});


Route::post('/add-category', [CategoryController::class, "addCategory"]);

Route::get('/get-categories', function () {
    return view('get_categories');
});
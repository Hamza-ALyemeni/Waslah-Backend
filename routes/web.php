<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/admin', function() {
    return view('admin.dashboard');
});

// Categories CRUD
Route::resource('/admin/categories', App\Http\Controllers\CategoryController::class);

// Questions CRUD
Route::resource('/admin/questions', App\Http\Controllers\QuestionController::class);

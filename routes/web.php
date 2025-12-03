<?php

use App\Http\Controllers\Api\QuestionApiController;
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

Route::get('questions', [QuestionApiController::class, 'all']);
Route::get('questions/level/{level}', [QuestionApiController::class, 'byLevel']);
Route::get('question/{id}', [QuestionApiController::class, 'show']);

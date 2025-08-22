<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::prefix('admin')->middleware(['auth','admin'])->name('admin.')->group(function() {


    Route::resource('categories', AdminCategoryController::class);

    Route::resource('tags', AdminTagController::class);
});

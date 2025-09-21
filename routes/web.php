<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("trashed",[ArticleController::class,"trushed"])->name("articles.trashed");
Route::get("trashed/{id}/restore",[ArticleController::class,"restore"])->name("articles.restore");
Route::delete("trashed/{id}/forceDelete",[ArticleController::class,"forceDelete"])->name("articles.forceDelete");
Route::resource("articles",ArticleController::class);
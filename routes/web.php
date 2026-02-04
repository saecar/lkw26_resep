<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'ShowLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'ShowRegisterForm'])->name('register');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::get('/recipe', [App\Http\Controllers\RecipesController::class, 'index'])->name('recipes.index');
Route::get('/categories', [App\Http\Controllers\RecipesController::class, 'index'])->name('categories.index');
Route::get('/Home', [App\Http\Controllers\RecipesController::class, 'index'])->name('welcome');

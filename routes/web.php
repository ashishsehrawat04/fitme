<?php
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('Admin.login');
});

// this is my sixth web.php

Route::get('/admin/home', function () {
    return view('Admin.layout');
})->name('home');


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
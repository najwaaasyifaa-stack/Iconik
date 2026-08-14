<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
    
Route::get('/', function () {
    return view('home');
});

Route::get('/employees', function () {
    return view('employees.index');
})->name('employees.index');

Route::get('/employees/create', function () {
    return view('employees.create');
})->name('employees.create');
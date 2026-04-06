<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CasioController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('home');
});

// casio - simple calculator
Route::get('/casio', [CasioController::class, 'index']);
Route::post('/casio', [CasioController::class, 'calculate']);


// employee - CRUD
Route::get('/employees', [EmployeeController::class, 'index'])->name('nv');
Route::get('/employees/create', [EmployeeController::class, 'create']);
Route::post('/employees/store', [EmployeeController::class, 'store']);

Route::get('/employees/destroy/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

Route::get('/employees/view/{id}', [EmployeeController::class, 'view'])->name('employees.view');
Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');

Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');




//test Model Module - CRUD
use App\Http\Controllers\ModuleController;

Route::get('/modules', [ModuleController::class, 'index'])->name('modules');
Route::get('/modules/create', [ModuleController::class, 'create']);
Route::post('/modules/store', [ModuleController::class, 'store']);
Route::get('/modules/destroy/{id}', [ModuleController::class, 'destroy'])->name('modules.destroy');

Route::get('/modules/view/{id}', [ModuleController::class, 'view'])->name('modules.view');
Route::get('/modules/edit/{id}', [ModuleController::class, 'edit'])->name('modules.edit');
Route::post('/modules/update/{id}', [ModuleController::class, 'update'])->name('modules.update');


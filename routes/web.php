<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

// students mangangement sysyetm
Route::get('/Students', [StudentController::class, 'index'])->name('students.index');
Route::get('/Students/create', [StudentController::class, 'create'])->name('students.create');
Route::post('/Students', [StudentController::class, 'store'])->name('students.store');
Route::get('/Students/{id}', [StudentController::class, 'show'])->name('students.show');
Route::get('/Students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/Students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/Students/{id}', [StudentController::class, 'destroy'])->name('students.delete');






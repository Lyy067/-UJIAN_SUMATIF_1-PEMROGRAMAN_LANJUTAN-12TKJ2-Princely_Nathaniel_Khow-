<?php

use App\Http\Controllers\StudentsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Studentsontroller;

Route::get('/', function () {
    return view('welcome');
});

route::name('students.')->prefix('students')->group(function () {
    route::get('/', [StudentsController::class, 'index'])->name('index');
    route::get('/{id}', [StudentsController::class, 'show'])->name('show');
});


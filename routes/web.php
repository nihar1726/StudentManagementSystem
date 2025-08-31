<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);

// Now, resource routes created by Route::resource include:
// GET /students -> index method
// GET /students/create -> create method
// POST /students -> store method
// GET /students/{student} -> show method
// GET /students/{student}/edit -> edit method
// PUT/PATCH /students/{student} -> update method
// DELETE /students/{student} -> destroy method 

// This setup provides a full CRUD interface for managing students.


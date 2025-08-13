<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseDetailsController;
use App\Http\Controllers\StudentResultsController;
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
    return view('welcome');
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/admin', [AdminController::class, 'index'])->name('admin')->middleware('admin');
Route::get('/trainer', [TrainerController::class, 'index'])->name('trainer')->middleware('trainer');
Route::get('/student', [StudentController::class, 'index'])->name('student')->middleware('student');

Route::resource('users', UserController::class);///super - admini
Route::resource('courses', CourseController::class);
Route::resource('coursesDetails', CourseDetailsController::class);


Route::get('/trainerCourses', [TrainerController::class, 'coursesOfTrainer'])->name('coursesOfTrainer');
Route::resource('studentResults', StudentResultsController::class);

Auth::routes();

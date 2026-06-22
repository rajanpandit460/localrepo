<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\View\View;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/student/create', function () {
    return view('admin.students.student-admission');
})->name('admin.student-admission');

Route::get('/student/search', function () {
    return view('admin.students.student-details');
})->name('admin.student-details');

Route::get('/student/view', function () {
    return view('admin.students.student-view-details');
})->name('admin.student-view-details');

Route::get('/student/all-students', function () {
    return view('admin.students.all-students');
})->name('admin.all-students');

Route::get('/attendance/students/search', function () {
    return view('admin.attendance.student-attendance');
})->name('admin.student-attendance');


// Route::get('/demo/{rajan}', [UserController::class, 'getUser']);

// Route::get('parameter/{id?}', function($id=null){
//     return 'asdf' .$id;
// })->whereIn('id',['helloworld', 'hellolaravel']);

Route::get('demo', function(){
    return view('admin.layouts.demo');
});


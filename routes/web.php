<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/doctors', function () {
    return view('admin.doctors');
})->name('admin.doctors');

Route::get('/admin/medicines', function () {
    return view('admin.medicines');
})->name('admin.medicines');

Route::get('/admin/clinic', function () {
    return view('admin.clinic');
})->name('admin.clinic');

Route::get('/admin/facilities', function () {
    return view('admin.facilities');
})->name('admin.facilities');

Route::get('/admin/certificates', function () {
    return view('admin.certificates');
})->name('admin.certificates');

Route::get('/admin/landing-page', function () {
    return view('admin.landing-page');
})->name('admin.landing-page');

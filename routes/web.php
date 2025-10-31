<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::get('/projects', function () {
    return view('projects.projects');
});
Route::get('/services', function () {
    return view('services.service');
});
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/home', [PageController::class, 'index'])->name('index');
// Route::get('/home', function () {
//     return view('index');
// });
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/solar', [PageController::class, 'solar'])->name('solar');
Route::get('/infrastructure', [PageController::class, 'infrastructure'])->name('infrastructure');
Route::get('/telecomfiber', [PageController::class, 'telecomfiber'])->name('telecomfiber');
Route::get('/telecominfra', [PageController::class, 'telecominfra'])->name('telecominfra');
// services routes
// 
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/infra', [PageController::class, 'infra'])->name('infra');
Route::get('/metering', [PageController::class, 'metering'])->name('metering');
Route::get('/solarenergy', [PageController::class, 'solarenergy'])->name('solarenergy');
Route::get('/ev', [PageController::class, 'ev'])->name('ev');
Route::get('/webcasting', [PageController::class, 'webcasting'])->name('webcasting');
Route::get('/gps', [PageController::class, 'gps'])->name('gps');
Route::get('/integrated', [PageController::class, 'integrated'])->name('integrated');

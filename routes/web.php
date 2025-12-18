<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard',[UserController::class,'index'])
->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('admin')->group(function () {
    Route::get('/studetails',[AdminController::class, 'studetails'])->name('studetails');
    Route::post('/postaddcourse',[AdminController::class, 'postaddcourse'])->name('postaddcourse');
    Route::get('/addcourse',[AdminController::class, 'addcourse'])->name('addcourse');
    Route::get('/viewcourse',[AdminController::class, 'viewcourse'])->name('viewcourse');

});

require __DIR__.'/auth.php';

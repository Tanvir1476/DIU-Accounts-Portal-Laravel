<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SemesterFeeController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');

    Route::get('/serial', function () {
        return view('student.serial');
    })->name('serial');

    Route::get('/token', function () {
        return view('student.token');
    })->name('token');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/serial', function () {
        return view('admin.serial');
    })->name('serial');

    Route::get('/token', function () {
        return view('admin.token');
    })->name('token');

    Route::get('/semester-fee/create', [SemesterFeeController::class, 'create'])
        ->name('semester-fee.create');

    Route::post('/semester-fee/store', [SemesterFeeController::class, 'store'])
        ->name('semester-fee.store');
    
    Route::get('/semester-fee/edit/{id}', [SemesterFeeController::class, 'edit'])
        ->name('semester-fee.edit');

    Route::put('/semester-fee/update/{id}', [SemesterFeeController::class, 'update'])
        ->name('semester-fee.update');

    Route::delete('/semester-fee/delete/{id}', [SemesterFeeController::class, 'destroy'])
        ->name('semester-fee.delete');
});




require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';

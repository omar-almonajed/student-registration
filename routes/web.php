<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StartLearningController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('courses.index');
});

Route::resource('courses', CourseController::class);

// start-learning route: protected so guests are redirected to login (intended),
// then this controller will forward authenticated users to courses.index
Route::get('/start-learning', [StartLearningController::class, 'handle'])->name('start-learning')->middleware('auth');

Route::prefix('enrollments')->name('enrollments.')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::post('/', [EnrollmentController::class, 'store'])->name('store');
    Route::delete('{enrollment}', [EnrollmentController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });

/*
|--------------------------------------------------------------------------
| Public Frontend Pages
|--------------------------------------------------------------------------
|
| Using simple Route::view for static pages. These use
| resources/views/frontend/*.blade.php
|
*/

Route::view('/', 'frontend.home');
Route::view('/services', 'frontend.services');
Route::view('/team', 'frontend.team');                 // existing team page

// New pages based on the project proposal
Route::view('/about', 'frontend.about');               // About Us page
Route::view('/training-services', 'frontend.training'); // Training Services page
Route::view('/student-panel', 'frontend.student-panel'); // HR Student Profile / Panel
Route::view('/resources', 'frontend.resources');       // Resources / Articles
Route::view('/testimonials', 'frontend.testimonials'); // Client Testimonials
Route::view('/events', 'frontend.events');             // Events
Route::view('/contact', 'frontend.contact');           // Contact Us page

/*
|--------------------------------------------------------------------------
| Dashboard & Profile (default Laravel auth)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // User management
        Route::resource('users', UserController::class);

        // Later we will add:
        // Route::resource('students', AdminStudentController::class);
        // Route::resource('trainings', TrainingController::class);
        // Route::resource('events', EventController::class);
        // etc.
    });

require __DIR__ . '/auth.php';

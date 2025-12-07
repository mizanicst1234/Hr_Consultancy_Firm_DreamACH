<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Frontend\StudentPanelController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Frontend\TrainingPageController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Frontend\EventPageController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Frontend\TestimonialPageController;
use App\Http\Controllers\Frontend\ServicePageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\StudentOwnController;


/*
|--------------------------------------------------------------------------
| Public Frontend Pages
|--------------------------------------------------------------------------
*/

// Route::view('/', 'frontend.home')->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServicePageController::class, 'index'])->name('services');
Route::view('/team', 'frontend.team');                 // existing team page

// New pages based on the project proposal
Route::view('/about', 'frontend.about');               // About Us page
Route::get('/training-services', [TrainingPageController::class, 'index'])
    ->name('training.services'); // Training Services page
Route::get('/training/{id}', [TrainingPageController::class, 'show'])
    ->name('training.details');
Route::get('/trainings', [TrainingPageController::class, 'index'])
    ->name('trainings.all');
Route::get('/student-panel', [StudentPanelController::class, 'index'])->name('student.panel'); // HR Student Profile / Panel
Route::view('/resources', 'frontend.resources');       // Resources / Articles
Route::get('/testimonials', [TestimonialPageController::class, 'index'])
    ->name('testimonials');
 // Client Testimonials
Route::get('/events', [EventPageController::class, 'index'])->name('events'); // Events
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
| Student Authentication Routes
|--------------------------------------------------------------------------
*/

// Guest routes for students
Route::middleware('guest:student')->group(function () {
    Route::get('student/login', [StudentOwnController::class, 'showLoginForm'])->name('frontend.student.login');
    Route::post('student/login', [StudentOwnController::class, 'login'])->name('frontend.student.login.submit');

    Route::get('student/profile/create', [StudentOwnController::class, 'create'])->name('frontend.student.profile.create');
    Route::post('student/profile/store', [StudentOwnController::class, 'store'])->name('frontend.student.profile.store');
});

// Authenticated student routes
Route::middleware('auth:student')->prefix('student/profile')->name('frontend.student.profile.')->group(function () {
    Route::get('/', [StudentOwnController::class, 'index'])->name('index');
    Route::get('/edit', [StudentOwnController::class, 'edit'])->name('edit');
    Route::put('/update', [StudentOwnController::class, 'update'])->name('update');
    Route::delete('/delete', [StudentOwnController::class, 'destroy'])->name('destroy');

    Route::post('/logout', [StudentOwnController::class, 'logout'])->name('logout');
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
        Route::resource('users', UserController::class);
        Route::resource('students', StudentController::class);
        Route::resource('trainings', TrainingController::class);
        Route::resource('events', EventController::class);
        Route::resource('testimonials', TestimonialController::class);
    });

require __DIR__ . '/auth.php';

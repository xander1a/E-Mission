<?php

use App\Http\Controllers\DestnationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\MissionConfirmationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');






Route::middleware(['auth'])->group(function () {
    Route::resource('missions', MissionController::class);

    Route::prefix('confirmations')->group(function () {
        Route::get('/supervisor/{mission}', [MissionConfirmationController::class, 'showSupervisorForm'])->name('confirmations.supervisor');
        Route::post('/supervisor/{mission}', [MissionConfirmationController::class, 'supervisorConfirm'])->name('confirmations.supervisor.submit');

        Route::get('/destination/{mission}', [MissionConfirmationController::class, 'showDestinationForm'])->name('confirmations.destination');
        Route::post('/destination/{mission}', [MissionConfirmationController::class, 'destinationConfirm'])->name('confirmations.destination.submit');
    });

    Route::get('/teacher', [App\Http\Controllers\TeacherController::class, 'index'])->name('teacher.index');

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/destination', [DestnationController::class, 'index'])->name('destination.index');


    // Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('user.register');
// Route::post('/register', [RegisterController::class, 'register']);

    Route::resource('/users', UserController::class);
    Route::get('/users/{user}/toggle-supervisor', [UserController::class, 'toggleSupervisor'])
        ->name('users.toggle-supervisor');




    Route::patch('/missions/{mission}/approve/{role}', [MissionConfirmationController::class, 'approve'])->name('missions.approve');

    Route::get('/missions/{mission}/report/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/missions/{mission}/report', [ReportController::class, 'store'])->name('reports.store');
 Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('user.register');
Route::post('/register', [RegisterController::class, 'register']);



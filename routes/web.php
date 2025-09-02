<?php

use App\Http\Controllers\EmailController;
use App\Http\Controllers\InvokeController;
use App\Http\Controllers\ResourseController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\TeachersController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\TeachersMiddlewhere;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

Route::prefix('details')->group( function() {
    Route::get('/students', function() {
        return ('This is for students');
    });
    Route::get('/teachers', function() {
        return "This is for teachers";
    });
});

Route::get('/about', function() {
    return view('home.about');
});

Route::get('/invoke', InvokeController::class);

Route::resource('/resource', ResourseController::class);

Route::fallback(function() {
    return "This page is not found , please try again";
});


Route::get('/add-data', [StudentsController::class, 'addData']);
Route::get('/get-data', [StudentsController::class, 'getData']);

Route::get('/delete-data', [StudentsController::class, 'deleteData']);

Route::prefix('student')->controller(StudentsController::class)->group(function() {
    Route::get('/','index');
    Route::view('add', 'home.addStudent')->middleware('auth');
    Route::post('create', 'create');
    Route::get('edit/{id}', 'edit');
    Route::post('update/{id}', 'update');
    Route::delete('delete/{id}', 'destroy');
});

Route::prefix('teacher')->controller(TeachersController::class)->middleware('teachers')->group(function() {
    Route::get('/', 'index');
});

Route::get('/send-email', [EmailController::class, 'WelcomeMail']);

Route::get('/users', [UserController::class, 'index']);



require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveyQuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('organizations')->name('organizations.')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('index');
        Route::get('/create', [OrganizationController::class, 'create'])->name('create');
        Route::post('/', [OrganizationController::class, 'store'])->name('store');
        Route::post('/{organization}/switch', [OrganizationController::class, 'switchTo'])->name('switch');
        Route::get('/{organization}', [OrganizationController::class, 'show'])->name('show');
        Route::get('/{organization}/edit', [OrganizationController::class, 'edit'])->name('edit');
        Route::put('/{organization}', [OrganizationController::class, 'update'])->name('update');
        Route::delete('/{organization}', [OrganizationController::class, 'destroy'])->name('destroy');
        Route::post('/{organization}/members', [OrganizationController::class, 'addMember'])->name('members.store');
        Route::delete('/{organization}/members/{user}', [OrganizationController::class, 'removeMember'])->name('members.destroy');
    });

    // Surveys
    Route::prefix('surveys')->name('surveys.')->group(function () {
        Route::get('/', [SurveyController::class, 'index'])->name('index');
        Route::get('/create', [SurveyController::class, 'create'])->name('create');
        Route::post('/', [SurveyController::class, 'store'])->name('store');
        Route::get('/{survey}', [SurveyController::class, 'show'])->name('show');
        Route::get('/{survey}/edit', [SurveyController::class, 'edit'])->name('edit');
        Route::put('/{survey}', [SurveyController::class, 'update'])->name('update');
        Route::delete('/{survey}', [SurveyController::class, 'destroy'])->name('destroy');

        // Questions
        Route::get('/{survey}/questions/create', [SurveyQuestionController::class, 'create'])->name('questions.create');
        Route::post('/{survey}/questions', [SurveyQuestionController::class, 'store'])->name('questions.store');
        Route::get('/{survey}/questions/{question}/edit', [SurveyQuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/{survey}/questions/{question}', [SurveyQuestionController::class, 'update'])->name('questions.update');
        Route::delete('/{survey}/questions/{question}', [SurveyQuestionController::class, 'destroy'])->name('questions.destroy');
    });
});

require __DIR__.'/auth.php';

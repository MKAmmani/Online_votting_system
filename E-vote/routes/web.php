<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VoteController;
use App\Http\controllers\VoterAuthController;
use App\Http\controllers\AdminController;
use App\Http\controllers\CandidateController;
use App\Http\controllers\ResultController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/dashboard', function () {
//  return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/results', [ResultController::class, 'index'])->name('results');

    /*Route::get('/candidates', [CandidateController::class, 'index'])->name('index.candidate');
    Route::get('/candidate/create', [CandidateController::class, 'create'])->name('create.candidate');
    Route::get('/candidate/edit', [CandidateController::class, 'edit'])->name('candidate.edit');

    Route::get('/department', [DepartmentController::class, 'index'])->name('index.department');
    Route::get('/department/create', [DepartmentController::class, 'index'])->name('create.department');
    Route::get('department/edit', [DepartmentController::class, 'edit'])->name('edit.department'); */

    // Candidate Routes
    Route::get('/candidates', [CandidateController::class, 'index'])->name('candidate.index');
    Route::get('/candidates/create', [CandidateController::class, 'create'])->name('candidate.create');
    Route::post('/candidates', [CandidateController::class, 'store'])->name('candidate.store');
    Route::get('/candidates/{id}/edit', [CandidateController::class, 'edit'])->name('candidate.edit');
    Route::put('/candidates/{id}', [CandidateController::class, 'update'])->name('candidate.update');
    Route::delete('/candidates/{id}', [CandidateController::class, 'destroy'])->name('candidate.destroy');

    // Department Routes
    Route::get('/departments', [DepartmentController::class, 'index'])->name('department.index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('department.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('department.store');
    Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
    Route::put('/departments/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');

    Route::get('/voter/statistics', [VoterController::class, 'index'])->name('index.voter');
    Route::get('/voter/upload', [VoterController::class, 'upload'])->name('upload.voter');
    Route::post('/voter/upload', [VoterController::class, 'store'])->name('voter.store');
});

Route::get('/voter/login', [VoterAuthController::class, 'index'])->name('voter.login');
Route::post('/voter/login', [VoterAuthController::class, 'login']);
//Route::post('/voter/logout', [VoterAuthController::class, 'logout'])->name('voter.logout');


Route::post('/vote', [VoteController::class, 'submit'])->name('vote.submit');

Route::middleware('auth:voter')->group(function () {
    Route::get('/voter/dashboard', [DashboardController::class, 'index'])->name('election.dashboard');
    Route::post('/voter/logout', [VoterAuthController::class, 'logout'])->name('voter.logout'); // Changed path
    Route::post('/vote', [VoteController::class, 'submit'])->name('vote.submit');

    Route::get('/election/results', [VoteController::class, 'index'])->name('election.results');

});
//Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Protect voter routes with the new guard
//Route::middleware('auth:voter')->group(function () {
//  Route::get('/voter/dashboard', [DashboardController::class, 'index'])->name('voter.dashboard');
// Add voting routes here
//});
require __DIR__ . '/auth.php';

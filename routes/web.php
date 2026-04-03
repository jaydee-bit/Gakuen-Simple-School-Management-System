<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\UserSubjectController;

// Redirect root to home
Route::get('/', fn() => redirect('/home'));

// Breeze auth routes (login, register, logout, etc.)
require __DIR__.'/auth.php';

// All routes below require the user to be logged in
Route::middleware('auth')->group(function () {

    // ── Home / Users List ─────────────────────────────────────────
    Route::get('/home', [HomeController::class, 'index']);

    // ── User Management (Admin only) ──────────────────────────────
    Route::get('/add',               [UserController::class, 'create']);
    Route::post('/add',              [UserController::class, 'store']);
    Route::get('/edit_user/{id}',    [UserController::class, 'edit']);
    Route::post('/edit_user/{id}',   [UserController::class, 'update']);
    Route::get('/delete_user/{id}',  [UserController::class, 'confirmDelete']);
    Route::post('/delete_user/{id}', [UserController::class, 'destroy']);

    // ── Subject Management (Admin only) ───────────────────────────
    Route::get('/subjects',              [SubjectController::class, 'index']);
    Route::get('/add_subject',           [SubjectController::class, 'create']);
    Route::post('/add_subject',          [SubjectController::class, 'store']);
    Route::get('/edit_subject/{id}',     [SubjectController::class, 'edit']);
    Route::post('/edit_subject/{id}',    [SubjectController::class, 'update']);
    Route::get('/delete_subject/{id}',   [SubjectController::class, 'confirmDelete']);
    Route::post('/delete_subject/{id}',  [SubjectController::class, 'destroy']);

    // ── Subject Assignment (Admin & Faculty) ──────────────────────
    Route::get('/user_subjects/{id}',                        [UserSubjectController::class, 'show']);
    Route::get('/add_user_subject/{id}',                     [UserSubjectController::class, 'create']);
    Route::post('/add_user_subject/{id}',                    [UserSubjectController::class, 'store']);
    Route::post('/remove_user_subject/{userId}/{subjectId}', [UserSubjectController::class, 'destroy']);

    // ── My Subjects (all roles) ───────────────────────────────────
    Route::get('/my_subjects', [UserSubjectController::class, 'mySubjects']);

    // ── Breeze default dashboard → redirect to home ───────────────
    Route::get('/dashboard', fn() => redirect('/home'));

});

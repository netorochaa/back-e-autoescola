<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\InstructorController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/instructor/register', [InstructorController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

use App\Http\Controllers\TestController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::get('/tests/categories', [TestController::class, 'categories']);
    Route::get('/tests/categories/{category}/questions', [TestController::class, 'questions']);
    Route::post('/tests/submit', [TestController::class, 'submit']);
    Route::get('/tests/history', [TestController::class, 'history']);

    Route::get('/instructors', [InstructorController::class, 'index']);
    Route::get('/instructors/{id}', [InstructorController::class, 'show']);
    Route::get('/instructor/me', [InstructorController::class, 'me']);
    Route::post('/instructor/me', [InstructorController::class, 'update']);
    Route::post('/instructors/{id}/request', [RequestController::class, 'store']);
    Route::get('/requests', [RequestController::class, 'index']);
    Route::patch('/requests/{id}', [RequestController::class, 'update']);

    Route::get('/videos/categories', [VideoController::class, 'categories']);
    Route::get('/videos/categories/{category}/videos', [VideoController::class, 'index']);
    Route::post('/videos/{video}/watch', [VideoController::class, 'markWatched']);

    Route::get('/user/profile', [UserController::class, 'getProfile']);
    Route::put('/user/profile', [UserController::class, 'updateProfile']);
    Route::put('/user/password', [UserController::class, 'updatePassword']);

    Route::post('/reviews', [ReviewController::class, 'store']);
});

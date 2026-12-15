<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\ScheduleController;
use App\Http\Controllers\Api\V1\ChatbotController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\StudentController;

use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\EnsureIsFaculty;

/*
|--------------------------------------------------------------------------
| CampusConnect API Routes
|--------------------------------------------------------------------------
| API Version: v1
| Authentication: Laravel Sanctum
|--------------------------------------------------------------------------
*/

// ==========================================================
// PUBLIC ROUTES
// ==========================================================

// Health Check
Route::get('/v1/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'CampusConnect API is running.',
        'version' => '1.0.0',
        'timestamp' => now()->toDateTimeString(),
    ], 200);
});

// Public Authentication
Route::prefix('v1/auth')->group(function () {

    Route::post('/register', [
        AuthController::class, 'register'
    ]);

    Route::post('/login', [
        AuthController::class, 'login'
    ]);

});

// ==========================================================
// PROTECTED ROUTES - SANCTUM AUTHENTICATION
// ==========================================================

Route::prefix('v1')
    ->middleware('auth:sanctum')
    ->group(function () {

    // ------------------------------------------------------
    // AUTHENTICATION AND PROFILE
    // ------------------------------------------------------

    Route::post('/auth/logout', [
        AuthController::class, 'logout'
    ]);

    Route::post('/auth/logout-all', [
        AuthController::class, 'logoutAll'
    ]);

    Route::get('/auth/me', [
        AuthController::class, 'me'
    ]);

    Route::put('/auth/profile', [
        AuthController::class, 'updateProfile'
    ]);

    // ------------------------------------------------------
    // ANNOUNCEMENTS - READ
    // ------------------------------------------------------

    Route::get('/announcements', [
        AnnouncementController::class, 'index'
    ]);

    Route::get('/announcements/{id}', [
        AnnouncementController::class, 'show'
    ]);

    // ------------------------------------------------------
    // EVENTS - READ AND RSVP
    // ------------------------------------------------------

    Route::get('/events', [
        EventController::class, 'index'
    ]);

    Route::get('/events/{id}', [
        EventController::class, 'show'
    ]);

    Route::post('/events/{id}/rsvp', [
        EventController::class, 'rsvp'
    ]);

    // ------------------------------------------------------
    // SCHEDULES
    // ------------------------------------------------------

    Route::get('/schedules', [
        ScheduleController::class, 'index'
    ]);

    // ------------------------------------------------------
    // NOTIFICATIONS
    // ------------------------------------------------------

    Route::get('/notifications', [
        NotificationController::class, 'index'
    ]);

    Route::get('/notifications/{id}', [
        NotificationController::class, 'show'
    ]);

    Route::patch('/notifications/{id}/read', [
        NotificationController::class, 'markAsRead'
    ]);

    Route::delete('/notifications/{id}', [
        NotificationController::class, 'destroy'
    ]);

    // ------------------------------------------------------
    // CHATBOT
    // ------------------------------------------------------

    Route::post('/chatbot', [
        ChatbotController::class, 'chat'
    ]);

    Route::get('/chatbot/history', [
        ChatbotController::class, 'history'
    ]);

    // ======================================================
    // MODULE 15 - STUDENT CRUD MANAGEMENT
    // ======================================================

    /*
     * GET        /api/v1/students
     * POST       /api/v1/students
     * GET        /api/v1/students/{student}
     * PUT/PATCH  /api/v1/students/{student}
     * DELETE     /api/v1/students/{student}
     *
     * All endpoints require Sanctum authentication.
     */

    Route::apiResource(
        'students',
        StudentController::class
    );

    // ======================================================
    // ADMIN ONLY - ANNOUNCEMENTS MANAGEMENT
    // ======================================================

    Route::middleware(EnsureIsAdmin::class)
        ->group(function () {

        Route::post('/announcements', [
            AnnouncementController::class, 'store'
        ]);

        Route::put('/announcements/{id}', [
            AnnouncementController::class, 'update'
        ]);

        Route::delete('/announcements/{id}', [
            AnnouncementController::class, 'destroy'
        ]);

    });

    // ======================================================
    // FACULTY OR ADMIN - EVENTS MANAGEMENT
    // ======================================================

    Route::middleware(EnsureIsFaculty::class)
        ->group(function () {

        Route::post('/events', [
            EventController::class, 'store'
        ]);

        Route::put('/events/{id}', [
            EventController::class, 'update'
        ]);

        Route::delete('/events/{id}', [
            EventController::class, 'destroy'
        ]);

    });

});

// Module 15 direct resource route (/api/students)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('students', StudentController::class)->names('legacy.students');
});

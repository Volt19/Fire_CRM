<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Api;

//?? ==================== API ROUTES ☺ ====================//
Route::prefix('v1')->name('api.v1.')->group(function () {
    // ============================================
    // PUBLIC ROUTES (No Authentication Required)
    // ============================================
    
    // Auth routes
    Route::post('/auth/register', [Api\AuthController::class, 'register']);
    Route::post('/auth/login', [Api\AuthController::class, 'login']);
    
    // ============================================
    // PROTECTED ROUTES (Authentication Required)
    // ============================================
    
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', [Api\AuthController::class, 'logout']);
        Route::get('/auth/user', [Api\AuthController::class, 'user']);
        
        // Main resources
        
        Route::apiResource('companies', Api\CompanyController::class);
        Route::apiResource('contacts', Api\ContactController::class);
        Route::apiResource('deals', Api\DealController::class);
        Route::apiResource('meetings', Api\MeetingController::class);
        Route::apiResource('notes', Api\NoteController::class);
        // Special endpoints
        Route::post('/deals/{deal}/close', [Api\DealController::class, 'close']);
        Route::post('/meetings/{meeting}/status', [Api\MeetingController::class, 'updateStatus']);
        Route::get('/meetings/calendar', [Api\MeetingController::class, 'calendar']);
        Route::get('/notes/templates/{template}', [Api\NoteController::class, 'byTemplate']);
        Route::get('/companies/{company}/relationships', [Api\CompanyController::class, 'relationships']);
        
        // Dashboard
        Route::get('/dashboard', [Api\DashboardController::class, 'index']);
        Route::get('/dashboard/stats', [Api\DashboardController::class, 'stats']);
        
        // Profile
        Route::get('/profile', [Api\ProfileController::class, 'index']);
        Route::put('/profile', [Api\ProfileController::class, 'update']);
        Route::put('/profile/password', [Api\ProfileController::class, 'updatePassword']);
        
        // Search
        Route::get('/search', [Api\SearchController::class, 'index']);
        
        // ============================================
        // ADMIN-ONLY ROUTES
        // ============================================
        Route::middleware('api.role:admin')->group(function () {
            // Users Management
            Route::apiResource('users', Api\UserController::class);
            Route::post('/users/bulk-actions', [Api\UserController::class, 'bulkActions']);
            
            // Trash Management
            Route::prefix('trash')->group(function () {
                Route::get('/', [Api\TrashController::class, 'index']);
                Route::post('/{model}/{id}/restore', [Api\TrashController::class, 'restore']);
                Route::delete('/{model}/{id}', [Api\TrashController::class, 'destroy']);
                Route::delete('/', [Api\TrashController::class, 'empty']);
            });
            
           
        });
    });
});
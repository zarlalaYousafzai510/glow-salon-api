
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Booking;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\StaffController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public services and staff
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/staff', [StaffController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Bookings: customers see their own; admins see all
    Route::get('/my-bookings', function () {

        $user = auth()->user();

        if ($user->role === 'admin') {
            return app(BookingController::class)->index();
        }

        if ($user->role === 'customer') {
            return Booking::with(['service', 'staff'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'message' => 'You are not authorized to access this resource.'
        ], 403);
    });

    // Customer routes
    Route::middleware('role:customer')->group(function () {

        Route::post('/bookings', [BookingController::class, 'store']);

    });

    // Admin routes
    Route::middleware('role:admin')->group(function () {

        // Manage all bookings
        Route::apiResource('bookings', BookingController::class)
            ->except(['store']);

        // Manage staff availability
        Route::get('/staff/{id}/availability', [
            StaffController::class,
            'getAvailability'
        ]);

        Route::patch('/staff/{id}/availability', [
            StaffController::class,
            'updateAvailability'
        ]);

    });

});

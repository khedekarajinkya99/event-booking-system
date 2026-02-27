<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Authentication)
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Sanctum)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    /*
    |--------------------------------------------------------------------------
    | USER APIs
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    /*
    |--------------------------------------------------------------------------
    | EVENT APIs
    |--------------------------------------------------------------------------
    */

    // GET /api/events
    Route::get('/events', [EventController::class, 'index']);

    // GET /api/events/{id}
    Route::get('/events/{id}', [EventController::class, 'show']);

    // POST /api/events (Organizer Only)
    Route::post(
        '/events',
        [EventController::class, 'store']
    )->middleware('role:organizer');

    // PUT /api/events/{id}
    Route::put(
        '/events/{id}',
        [EventController::class, 'update']
    )->middleware('role:organizer');

    // DELETE /api/events/{id}
    Route::delete(
        '/events/{id}',
        [EventController::class, 'destroy']
    )->middleware('role:organizer');

    /*
    |--------------------------------------------------------------------------
    | TICKET APIs
    |--------------------------------------------------------------------------
    */

    // POST /api/events/{event_id}/tickets
    Route::post(
        '/events/{event_id}/tickets',
        [TicketController::class, 'store']
    )->middleware('role:organizer');

    // PUT /api/tickets/{id}
    Route::put(
        '/tickets/{id}',
        [TicketController::class, 'update']
    )->middleware('role:organizer');

    // DELETE /api/tickets/{id}
    Route::delete(
        '/tickets/{id}',
        [TicketController::class, 'destroy']
    )->middleware('role:organizer');

    /*
    |--------------------------------------------------------------------------
    | BOOKING APIs (Customer)
    |--------------------------------------------------------------------------
    */

    // POST /api/tickets/{id}/bookings
    Route::post(
        '/tickets/{id}/bookings',
        [BookingController::class, 'store']
    )->middleware([
        'role:customer',
        'prevent.double.booking'
    ]);

    // GET /api/bookings
    Route::get(
        '/bookings',
        [BookingController::class, 'index']
    )->middleware('role:customer');

    // PUT /api/bookings/{id}/cancel
    Route::put(
        '/bookings/{id}/cancel',
        [BookingController::class, 'cancel']
    )->middleware('role:customer');

    /*
    |--------------------------------------------------------------------------
    | PAYMENT APIs
    |--------------------------------------------------------------------------
    */

    // POST /api/bookings/{id}/payment
    Route::post(
        '/bookings/{id}/payment',
        [PaymentController::class, 'pay']
    )->middleware('role:customer');

    // GET /api/payments/{id}
    Route::get(
        '/payments/{id}',
        [PaymentController::class, 'show']
    );
});

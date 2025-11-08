<?php

use App\Http\Controllers\Api\{AuthController,EventController,BookingController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('register', [AuthController::class,'register']);
Route::post('login', [AuthController::class,'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout' , [AuthController::class,'logout']);

    Route::post('add-event', [EventController::class,'add_event']);
    Route::post('events', [EventController::class,'events']);
    Route::post('edit-event', [EventController::class,'edit_event']);
    Route::post('event-detail', [EventController::class,'event_detail']);
    Route::post('delete-event', [EventController::class,'delete_event']);

    Route::post('bookings', [BookingController::class,'bookings']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


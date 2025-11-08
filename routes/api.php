<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Models\Ticket;
use App\Http\Controllers\Api\TicketController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
return response()->json([
'message' => 'Bienvenue sur l\'API TicketsPlease',
'version' => '1.0.0'
], 200);
});

Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', [AuthController::class, 'login']);

Route::post('/register', [AuthController::class, 'register']);

Route::get('/register', [AuthController::class, 'register']);

Route::get('/tickets', function () {
    return Ticket::paginate(15); // Pagination
});

Route::apiResource('tickets', TicketController::class);

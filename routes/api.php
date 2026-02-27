<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    // Complaints
    Route::post('/complaints', [ComplaintController::class, 'store']);
    Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus']);
    
    // Additional protected routes would go here (departments, SLAs, users management)
});

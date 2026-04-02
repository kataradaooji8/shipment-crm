<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShipmentController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh-token', [AuthController::class, 'refresh']);

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    return Password::sendResetLink($request->only('email'));
});

Route::post('/reset-password', function (Request $request) {
    return Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user) use ($request) {
            $user->password = bcrypt($request->password);
            $user->save();
        }
    );
});

/*Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware(['verified','role:admin'])->group(function () {
        Route::patch('/shipments/{id}/status', [ShipmentController::class, 'updateStatus']);
    });
});*/

Route::middleware('auth:sanctum')->patch('/shipments/{id}/status', [ShipmentController::class, 'updateStatus']);

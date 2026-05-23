<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;

Route::get("/register",[AuthController::class, "showRegister"])->name("register");
Route::post("/register",[AuthController::class, "register"]);

Route::get("/login",[AuthController::class, "showLogin"])->name("login");
Route::post("/login",[AuthController::class, "login"]);

Route::post("/logout", [AuthController::class, "logout"])->name("logout");

Route::get('/dashboard', function() {
    return view('dashboard');
})->middleware('auth');


Route::middleware('auth')->group(function () {

    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/create', [PlanController::class, 'create']);
    Route::post('/plans', [PlanController::class, 'store']);

});
Route::middleware('auth')->group(function () {
    Route::get('/subscribe/{planId}', [SubscriptionController::class, 'checkout']);
    Route::post('/subscribe/{planId}', [SubscriptionController::class, 'process']);
});
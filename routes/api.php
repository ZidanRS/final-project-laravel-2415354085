<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\CustomerController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Welcome to ERP API!'
    ]);
});
Route::apiResource("services", ServiceController::class);
Route::patch("services/{service}/activate", [
    ServiceController::class,
    "activate",
]);
Route::patch("services/{service}/deactivate", [
    ServiceController::class,
    "deactivate",
]);
Route::apiResource("customers", CustomerController::class);
Route::apiResource("subscriptions", SubscriptionController::class);
Route::patch("subscriptions/{subscription}/activate", [
    SubscriptionController::class,
    "activate",
]);
Route::patch("subscriptions/{subscription}/deactivate", [
    SubscriptionController::class,
    "deactivate",
]);
<?php

use App\Http\Controllers\Api\AllianceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MarketController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SectorController;
use App\Http\Controllers\Api\ShipController;
use App\Http\Controllers\Api\TradeRouteController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('map/sectors', [SectorController::class, 'index']);
    Route::get('map/sectors/{sector}', [SectorController::class, 'show']);

    Route::get('ships', [ShipController::class, 'index']);
    Route::post('ships/{ship}/travel', [ShipController::class, 'travel']);
    Route::post('ships/{ship}/attack', [ShipController::class, 'attack']);

    Route::get('markets/orders', [MarketController::class, 'index']);
    Route::post('markets/orders', [MarketController::class, 'store']);
    Route::get('markets/commodities/{commodity}/book', [MarketController::class, 'book']);

    Route::get('trade-routes', [TradeRouteController::class, 'index']);
    Route::post('trade-routes', [TradeRouteController::class, 'store']);
    Route::delete('trade-routes/{tradeRoute}', [TradeRouteController::class, 'destroy']);

    Route::get('alliances', [AllianceController::class, 'index']);
    Route::post('alliances', [AllianceController::class, 'store']);
    Route::post('alliances/{alliance}/join', [AllianceController::class, 'join']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead']);
});

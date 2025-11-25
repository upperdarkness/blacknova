<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TradeRouteRequest;
use App\Http\Resources\TradeRouteResource;
use App\Models\TradeRoute;
use Illuminate\Http\Request;

class TradeRouteController extends Controller
{
    public function index(Request $request)
    {
        $routes = $request->user()
            ->tradeRoutes()
            ->with(['ship', 'origin', 'destination', 'commodity'])
            ->get();

        return TradeRouteResource::collection($routes);
    }

    public function store(TradeRouteRequest $request)
    {
        $route = $request->user()->tradeRoutes()->create($request->validated());

        return TradeRouteResource::make($route->load(['ship', 'origin', 'destination', 'commodity']))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Request $request, TradeRoute $tradeRoute)
    {
        if ($tradeRoute->player_id !== $request->user()->id) {
            abort(403);
        }

        $tradeRoute->delete();

        return response()->noContent();
    }
}


<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MarketOrderRequest;
use App\Http\Resources\MarketOrderResource;
use App\Models\Commodity;
use App\Models\MarketOrder;
use App\Services\EconomyService;
use Illuminate\Http\Request;

class MarketController extends Controller
{
    public function index(Request $request)
    {
        $orders = MarketOrder::with(['commodity', 'sector'])
            ->when($request->commodity_id, fn ($q, $commodityId) => $q->where('commodity_id', $commodityId))
            ->open()
            ->orderBy('price', 'desc')
            ->paginate(25);

        return MarketOrderResource::collection($orders);
    }

    public function store(MarketOrderRequest $request, EconomyService $economy)
    {
        $order = new MarketOrder($request->validated());
        $order->player_id = $request->user()->id;

        $economy->placeOrder($order);

        return MarketOrderResource::make($order->load(['commodity', 'sector']))
            ->response()
            ->setStatusCode(201);
    }

    public function book(Commodity $commodity)
    {
        $buys = MarketOrder::where('commodity_id', $commodity->id)
            ->where('type', 'buy')
            ->open()
            ->orderByDesc('price')
            ->limit(10)
            ->get();

        $sells = MarketOrder::where('commodity_id', $commodity->id)
            ->where('type', 'sell')
            ->open()
            ->orderBy('price')
            ->limit(10)
            ->get();

        return response()->json([
            'commodity' => $commodity->only(['id', 'name', 'symbol']),
            'buys' => MarketOrderResource::collection($buys),
            'sells' => MarketOrderResource::collection($sells),
        ]);
    }
}


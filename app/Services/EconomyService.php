<?php

namespace App\Services;

use App\Models\Commodity;
use App\Models\MarketOrder;
use App\Models\TradeRoute;
use Illuminate\Support\Facades\DB;

class EconomyService
{
    public function placeOrder(MarketOrder $order): MarketOrder
    {
        return DB::transaction(function () use ($order) {
            $order->save();
            $this->matchOrders($order->commodity, $order->sector_id);

            return $order->refresh();
        });
    }

    public function matchOrders(Commodity $commodity, int $sectorId): void
    {
        $buys = MarketOrder::where([
            'commodity_id' => $commodity->id,
            'sector_id' => $sectorId,
            'type' => 'buy',
            'is_active' => true,
        ])->orderByDesc('price')->get();

        $sells = MarketOrder::where([
            'commodity_id' => $commodity->id,
            'sector_id' => $sectorId,
            'type' => 'sell',
            'is_active' => true,
        ])->orderBy('price')->get();

        foreach ($buys as $buy) {
            foreach ($sells as $sell) {
                if (!$buy->is_active || !$sell->is_active) {
                    continue;
                }

                if ($buy->price < $sell->price) {
                    continue;
                }

                $quantity = min(
                    $buy->quantity - $buy->filled_quantity,
                    $sell->quantity - $sell->filled_quantity
                );

                if ($quantity <= 0) {
                    continue;
                }

                $this->fillOrders($buy, $sell, $quantity, $sell->price);
            }
        }
    }

    public function settleTradeRoute(TradeRoute $route): void
    {
        $route->update(['last_executed_at' => now()]);
    }

    protected function fillOrders(MarketOrder $buy, MarketOrder $sell, int $quantity, int $price): void
    {
        DB::transaction(function () use ($buy, $sell, $quantity, $price) {
            $buy->increment('filled_quantity', $quantity);
            $sell->increment('filled_quantity', $quantity);

            if ($buy->filled_quantity >= $buy->quantity) {
                $buy->update(['is_active' => false]);
            }

            if ($sell->filled_quantity >= $sell->quantity) {
                $sell->update(['is_active' => false]);
            }
        });
    }
}


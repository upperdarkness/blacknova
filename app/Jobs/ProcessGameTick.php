<?php

namespace App\Jobs;

use App\Jobs\ResolveCombat;
use App\Jobs\RebalanceMarkets;
use App\Models\Sector;
use App\Models\TradeRoute;
use App\Services\EconomyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessGameTick implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(EconomyService $economy): void
    {
        Sector::query()->chunk(50, function ($sectors) {
            foreach ($sectors as $sector) {
                ResolveCombat::dispatch($sector);
                RebalanceMarkets::dispatch($sector);
            }
        });

        TradeRoute::with(['commodity', 'origin', 'destination'])
            ->where(function ($query) {
                $query->whereNull('last_executed_at')
                    ->orWhere('last_executed_at', '<', now()->subSeconds(config('game.tick_length')));
            })
            ->chunk(50, function ($routes) use ($economy) {
                $routes->each(function (TradeRoute $route) use ($economy) {
                    $economy->settleTradeRoute($route);
                });
            });
    }
}


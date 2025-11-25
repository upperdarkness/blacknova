<?php

namespace App\Jobs;

use App\Models\MarketOrder;
use App\Models\Sector;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class RebalanceMarkets implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public Sector $sector)
    {
    }

    public function handle(): void
    {
        MarketOrder::where('sector_id', $this->sector->id)
            ->where('is_active', true)
            ->update(['price' => DB::raw('price * 0.995')]);
    }
}


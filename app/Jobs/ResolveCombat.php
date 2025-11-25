<?php

namespace App\Jobs;

use App\Models\Sector;
use App\Services\CombatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ResolveCombat implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public Sector $sector)
    {
    }

    public function handle(CombatService $combat): void
    {
        $attackers = $this->sector->ships()->where('status', 'in_combat')->get();
        $defenders = $this->sector->ships()->where('status', 'idle')->get();

        if ($attackers->isEmpty() || $defenders->isEmpty()) {
            return;
        }

        $combat->engage($this->sector, $attackers, $defenders);
    }
}


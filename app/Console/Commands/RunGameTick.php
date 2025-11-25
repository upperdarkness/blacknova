<?php

namespace App\Console\Commands;

use App\Jobs\ProcessGameTick;
use Illuminate\Console\Command;

class RunGameTick extends Command
{
    protected $signature = 'game:tick';

    protected $description = 'Dispatch the asynchronous game tick processor';

    public function handle(): int
    {
        ProcessGameTick::dispatch();
        $this->info('Game tick dispatched.');

        return static::SUCCESS;
    }
}


<?php

namespace App\Services;

use App\Enums\EventType;
use App\Enums\ShipStatus;
use App\Models\CombatReport;
use App\Models\EventLog;
use App\Models\Sector;
use App\Models\Ship;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CombatService
{
    public function engage(Sector $sector, Collection $attackers, Collection $defenders): CombatReport
    {
        return DB::transaction(function () use ($sector, $attackers, $defenders) {
            $rounds = [];
            $spoils = [
                'credits' => 0,
                'salvage' => [],
            ];

            $attackScore = $attackers->sum(fn (Ship $ship) => $ship->blueprint->attack);
            $defenseScore = $defenders->sum(fn (Ship $ship) => $ship->blueprint->defense + $ship->current_shields);

            $winner = $attackScore >= $defenseScore ? 'attackers' : 'defenders';

            $rounds[] = [
                'attack_score' => $attackScore,
                'defense_score' => $defenseScore,
                'winner' => $winner,
            ];

            $this->applyCasualties($winner === 'attackers' ? $defenders : $attackers);

            $report = CombatReport::create([
                'sector_id' => $sector->id,
                'occurred_at' => now(),
                'attacker_snapshot' => $attackers->map($this->snapshot()),
                'defender_snapshot' => $defenders->map($this->snapshot()),
                'rounds' => $rounds,
                'spoils' => $spoils,
            ]);

            EventLog::create([
                'sector_id' => $sector->id,
                'type' => EventType::Combat->value,
                'payload' => [
                    'report_id' => $report->id,
                    'winner' => $winner,
                ],
            ]);

            return $report;
        });
    }

    protected function applyCasualties(Collection $ships): void
    {
        $ships->each(function (Ship $ship) {
            $ship->update([
                'status' => ShipStatus::Destroyed,
                'current_hull' => 0,
                'current_shields' => 0,
            ]);
        });
    }

    protected function snapshot(): \Closure
    {
        return fn (Ship $ship) => [
            'ship_id' => $ship->id,
            'owner_id' => $ship->owner_id,
            'blueprint' => $ship->blueprint->only(['name', 'class', 'attack', 'defense', 'hull', 'shields']),
            'status' => $ship->status instanceof ShipStatus ? $ship->status->value : $ship->status,
            'hull' => $ship->current_hull,
            'shields' => $ship->current_shields,
        ];
    }
}


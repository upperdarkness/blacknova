<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShipAttackRequest;
use App\Http\Requests\ShipTravelRequest;
use App\Http\Resources\ShipResource;
use App\Models\Sector;
use App\Models\Ship;
use App\Services\CombatService;
use App\Services\TravelService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ShipController extends Controller
{
    public function index(Request $request)
    {
        $ships = $request->user()
            ->ships()
            ->with(['sector', 'blueprint'])
            ->paginate(10);

        return ShipResource::collection($ships);
    }

    public function travel(ShipTravelRequest $request, Ship $ship, TravelService $travel)
    {
        $this->authorizeShip($ship, $request->user());

        $destination = Sector::findOrFail($request->sector_id);

        $ship = $travel->moveShip($ship, $destination);

        return ShipResource::make($ship->load(['sector', 'blueprint']));
    }

    public function attack(ShipAttackRequest $request, Ship $ship, CombatService $combat)
    {
        $this->authorizeShip($ship, $request->user());

        $target = Ship::findOrFail($request->target_ship_id);

        if (!$target->sector || $target->sector_id !== $ship->sector_id) {
            throw ValidationException::withMessages([
                'target_ship_id' => 'Target ship must be in the same sector.',
            ]);
        }

        $combat->engage($ship->sector, collect([$ship]), collect([$target]));

        return response()->json([
            'message' => 'Combat resolved. Check notifications for details.',
        ]);
    }

    protected function authorizeShip(Ship $ship, $user): void
    {
        if ($ship->owner_id !== $user->id) {
            abort(403, 'You do not own this ship.');
        }
    }
}


<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectorResource;
use App\Models\Sector;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index(Request $request)
    {
        $query = Sector::query()
            ->with(['planets.owner'])
            ->when($request->security, fn ($q, $level) => $q->where('security_level', $level))
            ->orderBy('id');

        return SectorResource::collection(
            $query->paginate(25)
        );
    }

    public function show(Sector $sector)
    {
        $sector->load(['planets.owner', 'ships.owner']);

        return SectorResource::make($sector);
    }
}


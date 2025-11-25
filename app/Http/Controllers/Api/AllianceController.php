<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AllianceRequest;
use App\Http\Resources\AllianceResource;
use App\Models\Alliance;
use Illuminate\Http\Request;

class AllianceController extends Controller
{
    public function index()
    {
        return AllianceResource::collection(
            Alliance::withCount('members')->paginate(15)
        );
    }

    public function store(AllianceRequest $request)
    {
        $alliance = Alliance::create([
            'name' => $request->name,
            'motto' => $request->motto,
            'doctrine' => $request->input('doctrine', []),
            'founder_id' => $request->user()->id,
        ]);

        $alliance->members()->attach($request->user()->id, ['role' => 'founder']);

        return AllianceResource::make($alliance->load('members'))
            ->response()
            ->setStatusCode(201);
    }

    public function join(Request $request, Alliance $alliance)
    {
        $alliance->members()->syncWithoutDetaching([$request->user()->id => ['role' => 'pilot']]);

        return AllianceResource::make($alliance->load('members'));
    }
}


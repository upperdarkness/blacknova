<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $homeSector = Sector::inRandomOrder()->first();

        $user = User::create([
            'name' => $request->handle,
            'handle' => $request->handle,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'timezone' => $request->get('timezone', 'UTC'),
            'preferred_language' => $request->get('preferred_language', 'en'),
            'home_sector_id' => $homeSector?->id,
            'credits' => config('game.starting_credits'),
        ]);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('handle', $request->handle)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'handle' => 'The provided credentials are incorrect.',
            ]);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function me(Request $request)
    {
        return $request->user()->load('alliances');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}


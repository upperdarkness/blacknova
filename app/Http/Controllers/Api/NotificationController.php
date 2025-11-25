<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlayerNotificationResource;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(20);

        return PlayerNotificationResource::collection($notifications);
    }

    public function markRead(Request $request, int $notification)
    {
        $record = $request->user()->notifications()->findOrFail($notification);
        $record->update(['read_at' => now()]);

        return PlayerNotificationResource::make($record);
    }
}


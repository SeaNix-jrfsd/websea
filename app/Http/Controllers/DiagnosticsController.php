<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Services\PushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiagnosticsController extends Controller
{
    /** Is this browser's subscription stored on the server? */
    public function status(Request $request): JsonResponse
    {
        $data = $request->validate(['endpoint' => 'required|string|max:500']);

        $sub = PushSubscription::where('endpoint', $data['endpoint'])->first();

        return response()->json([
            'stored' => (bool) $sub,
            'subscription_id' => $sub?->id,
            'total_subscriptions' => PushSubscription::count(),
        ]);
    }

    /** Send a test push to this browser's own subscription only. */
    public function test(Request $request, PushService $push): JsonResponse
    {
        $data = $request->validate(['endpoint' => 'required|string|max:500']);

        $sub = PushSubscription::where('endpoint', $data['endpoint'])->first();

        if (! $sub) {
            return response()->json(['sent' => false, 'reason' => 'This device is not stored on the server.'], 404);
        }

        $ok = $push->sendToSubscription($sub, [
            'title' => 'WEBSEA 🌊',
            'body' => 'Test notification. If you can read this, delivery works.',
            'url' => '/diagnostics',
            'tag' => 'websea-test',
        ]);

        return response()->json(['sent' => $ok]);
    }
}

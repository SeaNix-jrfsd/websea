<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EarlyAccessController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email:rfc|max:255',
        ]);

        $email = strtolower(trim($data['email']));

        // Same response whether new or repeat, so emails can't be probed.
        DB::table('early_access_signups')->updateOrInsert(
            ['email' => $email],
            ['updated_at' => now(), 'created_at' => now()]
        );

        return response()->json(['success' => true]);
    }
}

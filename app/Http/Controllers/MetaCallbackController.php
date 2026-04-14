<?php

namespace App\Http\Controllers;

use App\Models\OnboardingStep;
use App\Services\MetaService;
use Illuminate\Http\Request;

class MetaCallbackController extends Controller
{
    public function handle(Request $request, MetaService $meta)
    {
        $request->validate(['code' => 'required|string']);

        $user = $request->user();
        $result = $meta->exchangeToken($request->code);

        if (isset($result['error'])) {
            return response()->json(['message' => $result['error']], 422);
        }

        // Persist WABA info on onboarding step 2
        OnboardingStep::updateOrCreate(
            ['user_id' => $user->id, 'step' => 2],
            [
                'status'       => 'complete',
                'metadata'     => [
                    'waba_id'         => $result['waba_id'],
                    'phone_number_id' => $result['phone_number_id'],
                    'access_token'    => encrypt($result['access_token']),
                ],
                'completed_at' => now(),
            ]
        );

        return response()->json(['waba_id' => $result['waba_id']]);
    }
}

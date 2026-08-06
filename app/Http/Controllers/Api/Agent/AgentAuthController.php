<?php

namespace App\Http\Controllers\Api\Agent;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use App\Models\Agent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentAuthController extends Controller
{
    /**
     * Mobile login: mobile number + password → Sanctum token.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'mobile'   => 'required|string',
            'password' => 'required|string',
        ]);

        $agent = Agent::where('mobile', $request->mobile)->first();

        if (! $agent || ! Hash::check($request->password, $agent->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid mobile number or password.',
            ], 401);
        }

        if (! $agent->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is deactivated. Please contact the admin.',
            ], 403);
        }

        // Revoke previous tokens (single-session per agent)
        $agent->tokens()->delete();

        $token = $agent->createToken('agent-mobile')->plainTextToken;
        ActionLog::logAgentLogin($agent);

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'token'   => $token,
            'agent'   => [
                'id'     => $agent->id,
                'name'   => $agent->name,
                'mobile' => $agent->mobile,
                'email'  => $agent->email,
            ],
        ]);
    }

    /**
     * Revoke the current agent's token (logout).
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var Agent $agent */
        $agent = $request->user();
        ActionLog::logAgentLogout($agent);
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Logged out successfully.']);
    }
}

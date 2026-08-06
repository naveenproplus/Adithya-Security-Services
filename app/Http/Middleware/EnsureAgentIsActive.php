<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgentIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $agent = $request->user();

        if (! $agent || ! ($agent instanceof \App\Models\Agent) || ! $agent->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is inactive. Please contact the admin.',
            ], 403);
        }

        return $next($request);
    }
}

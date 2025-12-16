<?php

namespace App\Http\Middleware;

use App\Models\UserSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateModuleSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$modules): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        // Get session token from header or session
        $sessionToken = $request->header('X-Session-Token') ?? session('session_token');

        if (!$sessionToken) {
            return response()->json([
                'success' => false,
                'message' => 'No active module session. Please select a module first.',
            ], 403);
        }

        // Validate session
        $session = UserSession::where('session_token', $sessionToken)
            ->where('user_id', $user->id)
            ->with('module')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired session',
            ], 403);
        }

        // Check if session is still active (within 8 hours)
        if ($session->last_activity < now()->subHours(8)) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please select a module again.',
            ], 403);
        }

        // If specific modules are required, check access
        if (!empty($modules) && !in_array($session->module->code, $modules)) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. You do not have permission to access this module.',
            ], 403);
        }

        // Update last activity
        $session->update(['last_activity' => now()]);

        // Add session info to request
        $request->merge([
            'current_module' => $session->module->code,
            'current_role' => $session->role->name ?? null,
            'current_unit_kerja_id' => $session->unit_kerja_id,
        ]);

        return $next($request);
    }
}

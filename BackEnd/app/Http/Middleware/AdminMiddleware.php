<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $userRole = strtolower(trim((string) $user->role));

        $allowedRoles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        if (!in_array($userRole, $allowedRoles, true)) {
            return response()->json([
                'status' => false,
                'message' => 'Forbidden',
                'user_role' => $userRole,
                'allowed_roles' => $allowedRoles,
            ], 403);
        }

        return $next($request);
    }
}
<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken() ?: $request->header('X-API-Token');

        if (! $token) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        $user = User::with('roles.permissions')->where('api_token', hash('sha256', $token))->first();

        if (! $user) {
            return response()->json(['message' => 'Token inválido'], 401);
        }

        auth()->setUser($user);
        $request->attributes->set('tenant_id', (int) $user->tenant_id);
        $request->attributes->set('organization_id', $user->organization_id ? (int) $user->organization_id : null);

        return $next($request);
    }
}

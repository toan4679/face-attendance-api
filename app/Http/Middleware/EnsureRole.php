<?php

namespace App\Http\Middleware;

use Closure;

class EnsureRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        $user = $request->user();
        if (!$user || !in_array($user->role->role_name, $roles)) {
            return response()->json(['message' => 'Không có quyền truy cập'], 403);
        }
        return $next($request);
    }
}

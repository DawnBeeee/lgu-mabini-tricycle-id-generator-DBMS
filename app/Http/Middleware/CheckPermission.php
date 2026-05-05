<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): mixed
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($permission === 'super_admin' && !$user->isSuperAdmin()) {
            abort(403, 'Super admin access required.');
        }

        if ($permission !== 'super_admin' && !$user->hasPermission($permission)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }
            return redirect()->back()->with('permission_error', "You don't have permission to do that.");
        }

        return $next($request);
    }
}
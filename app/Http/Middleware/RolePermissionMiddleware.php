<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; //
use App\Models\Permission;
class RolePermissionMiddleware
{
   public function handle($request, Closure $next)
    {
        // Use the correct guard
        $user = Auth::guard('employee')->user();
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $currentUrl = '/' . $request->path();

        // Super Admin bypass
        if ($user->role->name === 'Super Admin') {
            return $next($request);
        }

        $permission = Permission::where('url', $currentUrl)->first();

        if (!$permission) {
            abort(403, 'Access Denied');
        }

        // Decode JSON to array
        $allowedRoles = is_array($permission->role_ids)  ? $permission->role_ids: json_decode($permission->role_ids, true) ?? [];

        if (!in_array($user->role_id, $allowedRoles)) {
            abort(403, 'Unauthorized Access');
        }

        return $next($request);
    }
}

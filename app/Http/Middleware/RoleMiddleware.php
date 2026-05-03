<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Gunakan guard 'admin' untuk cek auth
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
        
        $user = Auth::guard('admin')->user();
        
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized access. You need role: ' . implode(', ', $roles));
        }
        
        return $next($request);
    }
}
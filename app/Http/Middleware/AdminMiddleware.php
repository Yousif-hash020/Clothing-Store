<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role = null): Response
    {
        // Check if admin is authenticated
        if (!Auth::guard('admin')->check()) {
            // Store the intended URL for redirection after login
            session()->put('url.intended', url()->current());
            return redirect()->route('admin.login')->with('error', 'Please login to access admin panel');
        }

        $admin = Auth::guard('admin')->user();

        // Check if admin is active
        if (!$admin->isActive()) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login')->with('error', 'Your admin account has been deactivated');
        }

        // Check role if specified
        if ($role && !$admin->hasRole($role)) {
            abort(403, 'Insufficient permissions');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('superAdmin')->check() || Auth::guard('admin')->check()) {
            return $next($request);
        }
        if (! Auth::guard('user')->check()) {
            return $next($request);
        }

        $user = Auth::guard('user')->user();
        if ($request->routeIs('account.pending', 'logout')) {
            return $next($request);
        }
        if ($user->status === 'rejected') {
            Auth::guard('user')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'تم رفض طلب تسجيل حسابك في المنصة. يرجى التواصل مع الإدارة.',
            ]);
        }
        if ($user->status !== 'accept') {
            return redirect()->route('account.pending');
        }
        return $next($request);
    }
}

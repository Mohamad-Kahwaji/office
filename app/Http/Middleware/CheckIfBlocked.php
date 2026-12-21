<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIfBlocked
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        foreach (['superAdmin', 'admin', 'user'] as $guard) {
            if (config("auth.guards.$guard") && Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();
                if ($user->is_blocked) {
                    Auth::guard($guard)->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->withErrors(['email' => 'تم حظر حسابك من الدخول إلى المنصة.']);
                }
            }
        }
        return $next($request);
    }
}

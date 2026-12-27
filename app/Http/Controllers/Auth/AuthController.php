<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('Auth.Login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');
        $guards   = ['superAdmin', 'admin', 'user'];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->attempt($credentials, $remember)) {
                $account = Auth::guard($guard)->user();

                // فحص الحظر للمشرف والمستخدم قبل إكمال الدخول
                if ($guard !== 'superAdmin' && ($account->is_blocked ?? false)) {
                    Auth::guard($guard)->logout();

                    return back()
                        ->withErrors([
                            'email' => 'تم حظر حسابك من الدخول إلى المنصة، يرجى التواصل مع الإدارة.',
                        ])
                        ->onlyInput('email');
                }

                // إنهاء أي جلسة غارد أخرى لمنع تداخل الحسابات
                foreach ($guards as $otherGuard) {
                    if ($otherGuard !== $guard && Auth::guard($otherGuard)->check()) {
                        Auth::guard($otherGuard)->logout();
                    }
                }

                $request->session()->regenerate();

                return redirect()->route('index');
            }
        }

        return back()
            ->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'])
            ->onlyInput('email');
    }



    /////for users
    public function showRegister(): View
    {
        return view('Auth.Register_user');
    }
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);


        $user = User::create($validated);

        Auth::guard('user')->login($user);
        $request->session()->regenerate();

        return redirect()->route('index');
    }

    public function logout(Request $request): RedirectResponse
    {
        foreach (['superAdmin', 'admin', 'user'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

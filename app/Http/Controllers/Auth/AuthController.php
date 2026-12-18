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
        $login = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $remember = $request->boolean('remember');
        $guards = [
            'superadmin' => 'resources\views\ExecutiveDashboard.blade.php',
            'admin' => 'resources\views\ExecutiveDashboard.blade.php',
            'user' => 'resources\views\ExecutiveDashboard.blade.php',
        ];
        foreach ($guards as $guard => $route) {
            if (Auth::guard($guard)->attempt($login, $remember)) {
                $request->session()->regenerate();
                return redirect()->intended(route($route));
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

        return redirect()->route('');
    }

    public function logout(Request $request): RedirectResponse
    {
        foreach (['super_admin', 'admin', 'user'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('');
    }
}

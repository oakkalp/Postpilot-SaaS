<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function redirectTo()
    {
        $role = auth()->user()->role ?? 'user';
        if ($role === 'admin')       return '/admin/dashboard';
        if ($role === 'super_admin') return '/super-admin/dashboard';
        return '/home';
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * 2FA kontrolü — kullanıcı giriş yaptıktan sonra 2FA etkinse challenge'a yönlendir.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->two_factor_enabled) {
            auth()->logout();
            $request->session()->put('2fa_user_id', $user->id);
            return redirect()->route('two-factor.challenge');
        }
        return null;
    }
}

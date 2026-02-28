<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    protected TwoFactorService $totp;

    public function __construct(TwoFactorService $totp)
    {
        $this->middleware('auth');
        $this->totp = $totp;
    }

    /**
     * 2FA kurulum sayfası.
     */
    public function setup()
    {
        $user   = Auth::user();
        $secret = $user->two_factor_secret;
        $qrUrl  = null;

        if (!$secret) {
            $secret = $this->totp->generateSecret();
            $user->update(['two_factor_secret' => $secret]);
        }

        if (!$user->two_factor_enabled) {
            $qrUrl = $this->totp->getQrCodeUrl($secret, $user->email, config('app.name'));
        }

        $recoveryCodes = $user->two_factor_recovery_codes ?? [];

        return view('auth.two-factor.setup', compact('secret', 'qrUrl', 'recoveryCodes', 'user'));
    }

    /**
     * 2FA'yı aktifleştir (kodu doğrula).
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user   = Auth::user();
        $secret = $user->two_factor_secret;

        if (!$secret || !$this->totp->verifyCode($secret, $request->code)) {
            return back()->withErrors(['code' => 'Kod geçersiz. Lütfen tekrar deneyin.']);
        }

        $recoveryCodes = $this->totp->generateRecoveryCodes();

        $user->update([
            'two_factor_enabled'       => true,
            'two_factor_recovery_codes' => $recoveryCodes,
            'two_factor_confirmed_at'  => now(),
        ]);

        return redirect()->route('two-factor.setup')
            ->with('success', '🔐 İki faktörlü doğrulama aktifleştirildi!')
            ->with('show_recovery', true);
    }

    /**
     * 2FA'yı deaktifleştir.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        Auth::user()->update([
            'two_factor_enabled'       => false,
            'two_factor_secret'        => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'  => null,
        ]);

        return back()->with('success', '2FA deaktifleştirildi.');
    }

    /**
     * Yeni kurtarma kodları üret.
     */
    public function regenerateCodes(Request $request)
    {
        $request->validate(['password' => 'required|current_password']);

        $codes = $this->totp->generateRecoveryCodes();
        Auth::user()->update(['two_factor_recovery_codes' => $codes]);

        return back()->with('success', 'Kurtarma kodları yenilendi.')->with('show_recovery', true);
    }

    // ─── Login flow ─────────────────────────────────────────

    /**
     * 2FA doğrulama ekranı (login sonrası).
     */
    public function challenge()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.two-factor.challenge');
    }

    /**
     * 2FA kodunu kontrol et ve kullanıcıyı giriş yaptır.
     */
    public function verify(Request $request)
    {
        $userId = session('2fa_user_id');
        if (!$userId) return redirect()->route('login');

        $request->validate(['code' => 'required|string']);

        $user   = \App\Models\User::find($userId);
        $code   = str_replace(' ', '', $request->code);
        $secret = $user->two_factor_secret;

        // TOTP kodu mu yoksa kurtarma kodu mu?
        $valid = false;
        if (strlen($code) === 6 && ctype_digit($code)) {
            $valid = $this->totp->verifyCode($secret, $code);
        } else {
            // Kurtarma kodu
            $codes = $user->two_factor_recovery_codes ?? [];
            if ($this->totp->verifyRecoveryCode($codes, $code)) {
                $user->update(['two_factor_recovery_codes' => $codes]);
                $valid = true;
            }
        }

        if (!$valid) {
            return back()->withErrors(['code' => 'Geçersiz kod. Lütfen tekrar deneyin.']);
        }

        // Giriş yaptır
        Auth::loginUsingId($userId);
        session()->forget('2fa_user_id');
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}

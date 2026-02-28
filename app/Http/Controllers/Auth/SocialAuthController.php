<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    // ===== GOOGLE =====

    public function redirectGoogle()
    {
        if (empty(config('services.google.client_id'))) {
            return redirect()->route('login')->with('error', 'Google giriş henüz yapılandırılmamış. Admin panelinden ayarlayın.');
        }
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try {
            $socialUser = Socialite::driver('google')->user();
            $user = $this->findOrCreateUser($socialUser, 'google_id', $socialUser->getId());
            Auth::login($user, true);
            return redirect()->route('home');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google ile giriş başarısız: ' . $e->getMessage());
        }
    }

    // ===== APPLE =====

    public function redirectApple()
    {
        if (empty(config('services.apple.client_id'))) {
            return redirect()->route('login')->with('error', 'Apple giriş henüz yapılandırılmamış. Admin panelinden ayarlayın.');
        }
        return Socialite::driver('apple')->redirect();
    }

    public function callbackApple()
    {
        try {
            $socialUser = Socialite::driver('apple')->user();
            $user = $this->findOrCreateUser($socialUser, 'apple_id', $socialUser->getId());
            Auth::login($user, true);
            return redirect()->route('home');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Apple ile giriş başarısız: ' . $e->getMessage());
        }
    }

    // ===== ORTAK YARDIMCI =====

    private function findOrCreateUser($socialUser, string $providerField, string $providerId): User
    {
        // Mevcut kullanıcıyı e-posta ile bul
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Provider ID yoksa güncelle
            if (!$user->{$providerField}) {
                $user->update([$providerField => $providerId]);
            }
            return $user;
        }

        // Yeni kullanıcı oluştur
        $freeSubscription = Subscription::where('price', 0)->first();

        return User::create([
            'name'            => $socialUser->getName() ?? $socialUser->getEmail(),
            'email'           => $socialUser->getEmail(),
            $providerField    => $providerId,
            'password'        => Hash::make(Str::random(24)),
            'role'            => 'user',
            'status'          => true,
            'subscription_id' => $freeSubscription?->id,
        ]);
    }

    // Eski metot adları için alias (geriye dönük uyumluluk)
    public function redirect()   { return $this->redirectGoogle(); }
    public function callback()   { return $this->callbackGoogle(); }
}

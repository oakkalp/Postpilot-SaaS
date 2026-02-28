<?php

namespace App\Http\Controllers;

use App\Services\Instagram\InstagramService;
use App\Services\Instagram\InstagramPrivateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class InstagramController extends Controller
{
    protected $instagramService;
    protected $privateService;

    public function __construct(InstagramService $instagramService, InstagramPrivateService $privateService)
    {
        $this->middleware('auth');
        $this->instagramService = $instagramService;
        $this->privateService   = $privateService;
    }

    /**
     * Redirect to Instagram OAuth Login (Meta Graph API).
     */
    public function connect()
    {
        return redirect()->away($this->instagramService->getLoginUrl());
    }

    /**
     * Handle OAuth callback from Instagram.
     */
    public function callback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('user.settings')->with('error', 'Instagram bağlantısı iptal edildi: ' . $request->error_description);
        }

        try {
            $code        = $request->input('code');
            $tokenData   = $this->instagramService->getAccessToken($code);
            $accessToken = $tokenData['access_token'];

            $pages = $this->instagramService->getUserPages($accessToken);

            $instagramAccountId = null;
            foreach ($pages as $page) {
                if ($pageId = $this->instagramService->getInstagramAccountId($page['id'], $accessToken)) {
                    $instagramAccountId = $pageId;
                    break;
                }
            }

            if (!$instagramAccountId) {
                return redirect()->route('user.settings')
                    ->with('error', 'Facebook sayfanıza bağlı bir Instagram Business hesabı bulunamadı.');
            }

            $user = Auth::user();
            $user->instagram_access_token = $accessToken;
            $user->instagram_account_id   = $instagramAccountId;
            $user->instagram_login_method = 'api';
            $user->save();

            return redirect()->route('user.settings')->with('success', 'Instagram hesabı başarıyla bağlandı! (Meta API)');

        } catch (\Exception $e) {
            return redirect()->route('user.settings')->with('error', 'Bağlantı hatası: ' . $e->getMessage());
        }
    }

    /**
     * Instagram bağlantısı — cookie yöntemi (session ID + account ID girişi).
     * Kullanıcı adı/şifre ile doğrudan login yerine,
     * tarayıcıdan alınan sessionid cookie'sini sisteme kaydeder.
     */
    public function privateLogin(Request $request)
    {
        $method = $request->input('login_method', 'cookie');

        if ($method === 'cookie') {
            $request->validate([
                'ig_username'   => 'required|string|max:100',
                'ig_account_id' => 'required|string|max:50',
                'ig_sessionid'  => 'required|string|min:5|max:1000',
            ], [
                'ig_username.required'   => 'Kullanıcı adı gerekli.',
                'ig_account_id.required' => 'Hesap ID (ds_user_id) gerekli.',
                'ig_sessionid.required'  => 'Session ID gerekli.',
            ]);

            $username   = ltrim($request->ig_username, '@');
            $accountId  = $request->ig_account_id;
            $sessionId  = $request->ig_sessionid;

            // Yeni service metoduyla tutarlı session oluştur
            $session = $this->privateService->buildCookieSession($username, $accountId, $sessionId);

            $user = Auth::user();
            $user->instagram_account_id      = $accountId;
            $user->instagram_username        = $username;
            $user->instagram_login_method    = 'private';
            $user->instagram_access_token    = null;
            $user->instagram_private_session = Crypt::encryptString(json_encode($session));
            $user->save();

            return redirect()->route('user.settings')
                ->with('success', "Instagram hesabı @{$username} başarıyla bağlandı! (Session Cookie yöntemi)");
        }

        // Eski username/password yöntemi (fallback, genellikle bloklanır)
        $request->validate([
            'ig_username' => 'required|string|max:100',
            'ig_password' => 'required|string|min:4|max:200',
        ]);

        try {
            $result = $this->privateService->login(
                $request->ig_username,
                $request->ig_password
            );

            $user = Auth::user();
            $user->instagram_account_id      = $result['account_id'];
            $user->instagram_username        = $result['username'];
            $user->instagram_login_method    = 'private';
            $user->instagram_access_token    = null;
            $user->instagram_private_session = Crypt::encryptString(json_encode($result['session']));
            $user->save();

            return redirect()->route('user.settings')
                ->with('success', "Instagram hesabı @{$result['username']} başarıyla bağlandı!");

        } catch (\Exception $e) {
            $msg = $e->getMessage();

            if (str_starts_with($msg, '2FA_REQUIRED:')) {
                return redirect()->route('user.settings')
                    ->with('error', 'Instagram 2FA doğrulaması gerekiyor. Lütfen tarayıcıdan giriş yapıp session cookie yöntemini kullanın.');
            }
            if (str_starts_with($msg, 'CHALLENGE_REQUIRED:')) {
                return redirect()->route('user.settings')
                    ->with('error', 'Instagram güvenlik doğrulaması istedi. Lütfen Instagram uygulamasından giriş yapıp hesabı onaylayın, sonra session cookie yöntemini deneyin.');
            }

            return redirect()->route('user.settings')
                ->with('error', $msg);
        }
    }

    /**
     * Instagram hesabını sistem üzerinden ayır.
     */
    public function disconnect()
    {
        $user = Auth::user();
        $user->instagram_access_token    = null;
        $user->instagram_account_id      = null;
        $user->instagram_login_method    = null;
        $user->instagram_private_session = null;
        $user->save();

        return redirect()->route('user.settings')->with('success', 'Instagram hesabı bağlantısı kaldırıldı.');
    }

    /**
     * Private session geçerliliğini AJAX ile kontrol et.
     */
    public function checkSession()
    {
        $user = Auth::user();

        if ($user->instagram_login_method !== 'private' || !$user->instagram_private_session) {
            return response()->json(['valid' => false, 'method' => $user->instagram_login_method]);
        }

        try {
            $session = json_decode(Crypt::decryptString($user->instagram_private_session), true);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            $user->instagram_private_session = null;
            $user->instagram_login_method    = null;
            $user->instagram_account_id      = null;
            $user->save();
            return response()->json(['valid' => false, 'error' => 'Oturum anahtarı değişti, lütfen tekrar bağlanın.']);
        } catch (\Throwable $e) {
            return response()->json(['valid' => false, 'error' => $e->getMessage()]);
        }

        try {
            $valid = $this->privateService->validateSession($session);
            return response()->json([
                'valid'    => $valid,
                'method'   => 'private',
                'username' => $session['username'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // Instagram'a ulaşılamadı — session geçersiz değil, sadece doğrulanamadı
            return response()->json([
                'valid'       => null,  // null = bilinmiyor (false değil)
                'method'      => 'private',
                'unreachable' => true,
                'error'       => 'Instagram API\'ye ulaşılamadı: ' . $e->getMessage(),
            ]);
        }
    }
}

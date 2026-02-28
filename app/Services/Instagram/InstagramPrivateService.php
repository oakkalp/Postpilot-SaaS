<?php

namespace App\Services\Instagram;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Instagram Private API Service
 *
 * Aiograpi / instagrapi yaklaşımı:
 *  - RSA + AES-GCM şifreli parola (#PWD_INSTAGRAM:4:...)
 *  - signed_body=SIGNATURE.{json} POST formatı
 *  - Authorization: Bearer IGT:2:... header desteği
 *  - rupload_igphoto endpoint ile binary upload
 */
class InstagramPrivateService
{
    protected string $apiUrl      = 'https://i.instagram.com/api/v1';
    protected string $appId       = '567067343352427';       // Instagram Android
    protected string $webAppId    = '936619743392459';       // Instagram Web (tarayıcı session için)

    protected array $device = [
        'app_version'     => '269.0.0.18.75',
        'android_version' => 26,
        'android_release' => '8.0.0',
        'dpi'             => '480dpi',
        'resolution'      => '1080x1920',
        'manufacturer'    => 'OnePlus',
        'device'          => 'devitron',
        'model'           => '6T Dev',
        'cpu'             => 'qcom',
        'version_code'    => '314665256',
        'locale'          => 'en_US',
    ];

    // ─── UUID / Device ────────────────────────────────────────────────────────

    public function generateUuid(): string
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function generateDeviceId(string $seed = ''): string
    {
        return 'android-' . substr(hash('sha256', $seed ?: (string) microtime(true)), 0, 16);
    }

    protected function userAgent(): string
    {
        $d = $this->device;
        return "Instagram {$d['app_version']} Android ({$d['android_version']}/{$d['android_release']}; {$d['dpi']}; {$d['resolution']}; {$d['manufacturer']}; {$d['device']}; {$d['model']}; {$d['cpu']}; {$d['locale']}; {$d['version_code']})";
    }

    /** jazoest = sum of phone_id char codes + 2 */
    protected function generateJazoest(string $phoneId): string
    {
        $sum = 0;
        foreach (str_split($phoneId) as $c) {
            $sum += ord($c);
        }
        return '2' . $sum;
    }

    // ─── CSRF Token + Şifreleme Anahtarı ─────────────────────────────────────

    /**
     * si/fetch_headers endpoint'inden hem CSRF token hem de şifreleme anahtarı al.
     * Bu endpoint erişilebilir, qe/sync bloklu olabilir.
     * Dönen array: ['csrf' => '...', 'key_id' => 0, 'pub_key' => '...']
     */
    protected function fetchInitData(array $headers): array
    {
        $guid = $this->generateUuid();
        $url  = "{$this->apiUrl}/si/fetch_headers/?challenge_type=signup&guid={$guid}";

        $result = ['csrf' => '', 'key_id' => 0, 'pub_key' => ''];

        // Önce si/fetch_headers dene (hem CSRF hem de key verebilir)
        try {
            $resp = Http::withHeaders(array_merge($headers, [
                'Content-Type' => 'application/json',
            ]))->withOptions(['verify' => false])->timeout(12)->get($url);

            $cookies = $this->extractCookies($resp);
            if (!empty($cookies['csrftoken'])) {
                $result['csrf'] = $cookies['csrftoken'];
            }
            $keyId  = (int)   $resp->header('ig-set-password-encryption-key-id', 0);
            $pubKey = (string) $resp->header('ig-set-password-encryption-pub-key', '');
            if ($keyId && $pubKey) {
                $result['key_id']  = $keyId;
                $result['pub_key'] = $pubKey;
            }
        } catch (\Throwable $e) {
            Log::debug('fetch_headers başarısız: ' . $e->getMessage());
        }

        // CSRF hâlâ yoksa web sayfasından al
        if (empty($result['csrf'])) {
            try {
                $resp = Http::withHeaders(['User-Agent' => $this->userAgent()])
                    ->withOptions(['verify' => false])->timeout(10)
                    ->get('https://www.instagram.com/');
                $cookies = $this->extractCookies($resp);
                if (!empty($cookies['csrftoken'])) {
                    $result['csrf'] = $cookies['csrftoken'];
                }
                // Web'deki encryption key (bazen HTML içinde veya header'da gelir)
                if (!$result['key_id']) {
                    $keyId  = (int)   $resp->header('ig-set-password-encryption-key-id', 0);
                    $pubKey = (string) $resp->header('ig-set-password-encryption-pub-key', '');
                    if ($keyId && $pubKey) {
                        $result['key_id']  = $keyId;
                        $result['pub_key'] = $pubKey;
                    }
                }
            } catch (\Throwable $e) {
                Log::debug('instagram.com fetch başarısız: ' . $e->getMessage());
            }
        }

        // Şifreleme anahtarı hâlâ yoksa qe/sync dene (genellikle bloklu)
        if (!$result['key_id']) {
            try {
                $resp = Http::withHeaders(['User-Agent' => $this->userAgent()])
                    ->withOptions(['verify' => false])->timeout(10)
                    ->get("{$this->apiUrl}/qe/sync/");
                $keyId  = (int)   $resp->header('ig-set-password-encryption-key-id', 0);
                $pubKey = (string) $resp->header('ig-set-password-encryption-pub-key', '');
                if ($keyId && $pubKey) {
                    $result['key_id']  = $keyId;
                    $result['pub_key'] = $pubKey;
                }
                if (empty($result['csrf'])) {
                    $cookies = $this->extractCookies($resp);
                    if (!empty($cookies['csrftoken'])) {
                        $result['csrf'] = $cookies['csrftoken'];
                    }
                }
            } catch (\Throwable $e) {
                Log::debug('qe/sync başarısız: ' . $e->getMessage());
            }
        }

        // CSRF fallback
        if (empty($result['csrf'])) {
            $result['csrf'] = bin2hex(random_bytes(16));
        }

        Log::info('Instagram initData', [
            'has_csrf'    => !empty($result['csrf']),
            'has_enc_key' => (bool) $result['key_id'],
            'key_id'      => $result['key_id'],
        ]);

        return $result;
    }

    /**
     * CSRF token döndür (initData'dan).
     */
    protected function fetchCsrfToken(array $headers): string
    {
        return $this->fetchInitData($headers)['csrf'];
    }

    // ─── Parola Şifreleme (RSA + AES-GCM) ────────────────────────────────────

    /**
     * Instagram'ın sunucusundan şifreleme public key'ini al.
     * Önce si/fetch_headers, sonra qe/sync dener.
     */
    protected function fetchPasswordPublicKey(): array
    {
        // si/fetch_headers endpoint'i (erişilebilir)
        $url = "{$this->apiUrl}/si/fetch_headers/?challenge_type=signup&guid=" . $this->generateUuid();
        try {
            $resp   = Http::withHeaders(['User-Agent' => $this->userAgent()])
                ->withOptions(['verify' => false])->timeout(12)->get($url);
            $keyId  = (int)   $resp->header('ig-set-password-encryption-key-id', 0);
            $pubKey = (string) $resp->header('ig-set-password-encryption-pub-key', '');
            if ($keyId && $pubKey) {
                return [$keyId, $pubKey];
            }
        } catch (\Throwable $e) {
            Log::debug('fetchPasswordPublicKey si/fetch_headers başarısız: ' . $e->getMessage());
        }

        // qe/sync (bloklu olabilir)
        try {
            $resp   = Http::withHeaders(['User-Agent' => $this->userAgent()])
                ->withOptions(['verify' => false])->timeout(10)->get("{$this->apiUrl}/qe/sync/");
            $keyId  = (int)   $resp->header('ig-set-password-encryption-key-id', 0);
            $pubKey = (string) $resp->header('ig-set-password-encryption-pub-key', '');
            if ($keyId && $pubKey) {
                return [$keyId, $pubKey];
            }
        } catch (\Throwable $e) {
            Log::debug('fetchPasswordPublicKey qe/sync başarısız: ' . $e->getMessage());
        }

        throw new Exception('Instagram şifreleme anahtarı hiçbir endpoint\'ten alınamadı.');
    }

    /**
     * Zaten elimizdeki key ile şifrele (fetchPasswordPublicKey çağrısı olmadan).
     */
    public function encryptWithKey(string $password, int $keyId, string $pubKeyB64): string
    {
        return $this->doEncrypt($password, $keyId, $pubKeyB64);
    }

    /**
     * Parolayı #PWD_INSTAGRAM:4:timestamp:payload formatında şifrele.
     * aiograpi/instagrapi ile aynı algoritma: RSA-PKCS1 + AES-256-GCM
     */
    public function encryptPassword(string $password): string
    {
        [$keyId, $pubKeyB64] = $this->fetchPasswordPublicKey();
        return $this->doEncrypt($password, $keyId, $pubKeyB64);
    }

    protected function doEncrypt(string $password, int $keyId, string $pubKeyB64): string
    {
        $sessionKey = random_bytes(32);
        $iv         = random_bytes(12);
        $timestamp  = (string) time();

        $pubKeyPem = "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split($pubKeyB64, 64, "\n")
            . "-----END PUBLIC KEY-----";

        if (!openssl_public_encrypt($sessionKey, $rsaEncrypted, $pubKeyPem, OPENSSL_PKCS1_PADDING)) {
            throw new Exception('RSA şifreleme başarısız: ' . openssl_error_string());
        }

        // AES-256-GCM ile parolayı şifrele (AAD = timestamp)
        $aesEncrypted = openssl_encrypt(
            $password, 'aes-256-gcm', $sessionKey,
            OPENSSL_RAW_DATA, $iv, $tag, $timestamp
        );

        if ($aesEncrypted === false) {
            throw new Exception('AES şifreleme başarısız: ' . openssl_error_string());
        }

        // Payload: \x01 + keyId(1B) + iv(12B) + size_buffer(2B LE) + rsaEncrypted + tag(16B) + aesEncrypted
        $sizeBuffer = pack('v', strlen($rsaEncrypted)); // little-endian uint16
        $payload    = base64_encode(
            "\x01" . chr($keyId) . $iv . $sizeBuffer . $rsaEncrypted . $tag . $aesEncrypted
        );

        return "#PWD_INSTAGRAM:4:{$timestamp}:{$payload}";
    }

    // ─── HTTP Yardımcıları ────────────────────────────────────────────────────

    protected function baseHeaders(string $uuid, string $deviceId): array
    {
        return [
            'User-Agent'              => $this->userAgent(),
            'Accept'                  => '*/*',
            'Accept-Language'         => 'en-US,en;q=0.9',
            'Accept-Encoding'         => 'gzip, deflate',
            'X-IG-App-ID'             => $this->appId,
            'X-IG-Device-ID'          => $uuid,
            'X-IG-Android-ID'         => $deviceId,
            'X-IG-Connection-Type'    => 'WIFI',
            'X-IG-Capabilities'       => '3brTvwE=',
            'X-IG-Connection-Speed'   => mt_rand(1000, 3700) . 'kbps',
            'X-FB-HTTP-Engine'        => 'Liger',
            'Content-Type'            => 'application/x-www-form-urlencoded; charset=UTF-8',
            'Connection'              => 'close',
        ];
    }

    /**
     * Session bilgilerinden Authorization header'ı oluştur.
     * Cookie session'larda Authorization header GÖNDERILMEZ — sadece Cookie header kullanılır.
     * Password login'den gelen gerçek token varsa Bearer IGT:2 formatı kullanılır.
     */
    protected function authorizationHeader(array $session): string
    {
        $authData = $session['authorization_data'] ?? [];
        if (empty($authData)) {
            return '';
        }

        // Cookie yöntemi: should_use_header_over_cookies = false → sadece Cookie header yeterli
        if (isset($authData['should_use_header_over_cookies']) && !$authData['should_use_header_over_cookies']) {
            return '';
        }

        // Sadece sessionid/ds_user_id varsa ve gerçek token yoksa header gönderme
        $hasRealToken = !empty($authData['token'])
            || !empty($authData['access_token'])
            || (!isset($authData['should_use_header_over_cookies'])
                && !isset($authData['sessionid'])
                && !empty($authData));

        if (!$hasRealToken) {
            return '';
        }

        $b64 = base64_encode(json_encode($authData));
        return "Bearer IGT:2:{$b64}";
    }

    protected function sessionHeaders(array $session): array
    {
        $uuid     = $session['uuids']['uuid']             ?? $this->generateUuid();
        $deviceId = $session['uuids']['android_device_id'] ?? $this->generateDeviceId();
        $method   = $session['method'] ?? 'cookie';

        // Cookie (tarayıcı) sessionları için web app ID ve web user-agent kullan
        if ($method === 'cookie') {
            $headers = [
                'User-Agent'           => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
                'Accept'               => '*/*',
                'Accept-Language'      => 'tr-TR,tr;q=0.9,en-US;q=0.8,en;q=0.7',
                'Accept-Encoding'      => 'gzip, deflate, br',
                'X-IG-App-ID'          => $this->webAppId,
                'X-IG-WWW-Claim'       => '0',
                'X-Requested-With'     => 'XMLHttpRequest',
                'Origin'               => 'https://www.instagram.com',
                'Referer'              => 'https://www.instagram.com/',
                'Sec-Fetch-Site'       => 'same-site',
                'Sec-Fetch-Mode'       => 'cors',
                'Sec-Fetch-Dest'       => 'empty',
            ];
        } else {
            $headers = $this->baseHeaders($uuid, $deviceId);
        }

        // Cookie header
        $cookies = $session['cookies'] ?? [];
        if (!empty($cookies)) {
            $cookieStr = implode('; ', array_map(
                fn($k, $v) => "{$k}={$v}",
                array_keys($cookies),
                array_values($cookies)
            ));
            $headers['Cookie'] = $cookieStr;

            // CSRF token: 'missing' ise refreshle
            $csrf = $cookies['csrftoken'] ?? '';
            if ($csrf && $csrf !== 'missing') {
                $headers['X-CSRFToken'] = $csrf;
            } else {
                // Instagram web'den taze CSRF token al
                $freshCsrf = $this->fetchWebCsrfToken();
                if ($freshCsrf) {
                    $headers['X-CSRFToken'] = $freshCsrf;
                    $headers['Cookie'] .= "; csrftoken={$freshCsrf}";
                }
            }
        }

        // Authorization header (sadece password yöntemi için)
        $auth = $this->authorizationHeader($session);
        if ($auth) {
            $headers['Authorization'] = $auth;
        }

        return $headers;
    }

    /**
     * Instagram web'den taze CSRF token al.
     */
    protected function fetchWebCsrfToken(): string
    {
        try {
            $resp = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            ])->withOptions(['verify' => false])->timeout(10)->get('https://www.instagram.com/');

            $cookies = $this->extractCookies($resp);
            return $cookies['csrftoken'] ?? '';
        } catch (\Throwable $e) {
            Log::debug('fetchWebCsrfToken başarısız: ' . $e->getMessage());
            return '';
        }
    }

    /** POST body formatı: signed_body=SIGNATURE.{urlencode(json)} */
    protected function signedBody(array $data): string
    {
        return 'signed_body=SIGNATURE.' . urlencode(json_encode($data));
    }

    // ─── Login ───────────────────────────────────────────────────────────────

    /**
     * Kullanıcı adı + şifre ile giriş yap (aiograpi mantığı)
     *
     * @return array ['session' => [...], 'username' => ..., 'account_id' => ...]
     * @throws Exception
     */
    public function login(string $username, string $password): array
    {
        $phoneId         = $this->generateUuid();
        $uuid            = $this->generateUuid();
        $androidDeviceId = $this->generateDeviceId($username . 'ppdevice');

        $headers = $this->baseHeaders($uuid, $androidDeviceId);

        // 1. Pre-login: CSRF token + şifreleme anahtarını tek çağrıyla al
        $initData  = $this->fetchInitData($headers);
        $csrfToken = $initData['csrf'];

        Log::info('Instagram init data', [
            'has_csrf'    => !empty($csrfToken),
            'has_enc_key' => (bool) $initData['key_id'],
        ]);

        // CSRF token'ı header'a ekle
        $headers['X-CSRFToken'] = $csrfToken;
        $headers['Cookie']      = "csrftoken={$csrfToken}; ig_did={$uuid}";

        // 2. Pre-login: sync launcher (isteğe bağlı, başarısız olsa da devam et)
        try {
            $syncResp = Http::withHeaders($headers)
                ->withOptions(['verify' => false])
                ->timeout(15)
                ->withBody($this->signedBody([
                    'id'                      => $uuid,
                    'server_config_retrieval' => '1',
                ]), 'application/x-www-form-urlencoded; charset=UTF-8')
                ->post("{$this->apiUrl}/launcher/sync/");

            $launcherCookies = $this->extractCookies($syncResp);
            if (!empty($launcherCookies['csrftoken'])) {
                $csrfToken = $launcherCookies['csrftoken'];
                $headers['X-CSRFToken'] = $csrfToken;
                $headers['Cookie'] = "csrftoken={$csrfToken}; ig_did={$uuid}";
            }
        } catch (\Throwable $e) {
            Log::debug('Instagram launcher/sync başarısız (devam): ' . $e->getMessage());
        }

        // 3. Parolayı RSA+AES ile şifrele
        //    initData'da key varsa kullan, yoksa tekrar dene
        try {
            if ($initData['key_id'] && $initData['pub_key']) {
                $encPassword = $this->encryptWithKey(
                    $password,
                    $initData['key_id'],
                    $initData['pub_key']
                );
            } else {
                $encPassword = $this->encryptPassword($password);
            }
            Log::info('Instagram password encrypted (format 4)');
        } catch (\Throwable $e) {
            Log::warning('Instagram key encrypt başarısız: ' . $e->getMessage());
            throw new Exception('Instagram şifreleme başarısız: ' . $e->getMessage() . '. Alternatif olarak Session Cookie yöntemini deneyin.');
        }

        // 4. Login isteği
        $loginPayload = [
            'jazoest'             => $this->generateJazoest($phoneId),
            'country_codes'       => '[{"country_code":"90","source":["default"]}]',
            'phone_id'            => $phoneId,
            '_csrftoken'          => $csrfToken,
            'enc_password'        => $encPassword,
            'username'            => $username,
            'adid'                => $this->generateUuid(),
            'guid'                => $uuid,
            'device_id'           => $androidDeviceId,
            'google_tokens'       => '[]',
            'login_attempt_count' => '0',
        ];

        $response = Http::withHeaders($headers)
            ->withOptions(['verify' => false])
            ->timeout(30)
            ->withBody($this->signedBody($loginPayload), 'application/x-www-form-urlencoded; charset=UTF-8')
            ->post("{$this->apiUrl}/accounts/login/");

        $body = $response->json() ?? [];

        Log::info('Instagram private login response', [
            'http_status' => $response->status(),
            'ig_status'   => $body['status'] ?? 'n/a',
            'has_user'    => !empty($body['logged_in_user']),
            'message'     => $body['message'] ?? '',
            'error_type'  => $body['error_type'] ?? '',
        ]);

        // Hata kontrolü
        if (!empty($body['two_factor_required'])) {
            $tfId = $body['two_factor_info']['two_factor_identifier'] ?? '';
            throw new Exception('2FA_REQUIRED:' . $tfId);
        }
        if (!empty($body['challenge'])) {
            $path = $body['challenge']['api_path'] ?? '';
            throw new Exception('CHALLENGE_REQUIRED:' . $path);
        }
        if (!empty($body['user']) && $body['user'] === false) {
            throw new Exception('Kullanıcı adı veya şifre hatalı.');
        }
        if ($response->status() === 400) {
            $msg = $body['message'] ?? $body['error_type'] ?? 'Geçersiz istek';
            throw new Exception("Instagram isteği reddetti (400): {$msg}. Lütfen Session Cookie yöntemini deneyin.");
        }
        if ($response->failed() || ($body['status'] ?? '') !== 'ok') {
            $msg = $body['message'] ?? $body['error_title'] ?? $response->body();
            throw new Exception('Instagram giriş hatası: ' . substr($msg, 0, 200) . ' (HTTP ' . $response->status() . ')');
        }

        $igUser = $body['logged_in_user'] ?? [];

        // Authorization header'ı parse et
        $authHeader = $response->header('ig-set-authorization', '');
        $authData   = $this->parseAuthorization($authHeader);

        // Cookie'leri birleştir
        $loginCookies = $this->extractCookies($response);
        $allCookies   = array_merge(['csrftoken' => $csrfToken], $loginCookies);

        $session = [
            'authorization_data' => $authData,
            'cookies'            => $allCookies,
            'uuids'              => [
                'phone_id'          => $phoneId,
                'uuid'              => $uuid,
                'android_device_id' => $androidDeviceId,
            ],
            'user_agent'         => $this->userAgent(),
            'username'           => $igUser['username'] ?? $username,
            'user_id'            => (string) ($igUser['pk'] ?? ''),
            'created_at'         => now()->toIso8601String(),
            'method'             => 'password',
        ];

        return [
            'session'    => $session,
            'username'   => $igUser['username'] ?? $username,
            'account_id' => (string) ($igUser['pk'] ?? ''),
            'full_name'  => $igUser['full_name'] ?? '',
        ];
    }

    // ─── Session Geçerlilik Kontrolü ─────────────────────────────────────────

    public function validateSession(array $session): bool
    {
        try {
            $resp = Http::withHeaders($this->sessionHeaders($session))
                ->withOptions(['verify' => false])
                ->timeout(15)
                ->get("{$this->apiUrl}/accounts/current_user/", ['edit' => 'false']);

            return $resp->ok() && isset($resp->json()['user']);
        } catch (\Throwable $e) {
            return false;
        }
    }

    // ─── Fotoğraf Yükleme (rupload + configure) ───────────────────────────────

    /**
     * URL'den fotoğraf indir ve yayınla.
     */
    public function uploadPhotoFromUrl(array $session, string $imageUrl, string $caption): array
    {
        $imageContent = Http::timeout(30)->get($imageUrl)->body();
        if (empty($imageContent)) {
            throw new Exception('Görsel indirilemedi: ' . $imageUrl);
        }
        return $this->uploadPhoto($session, $imageContent, $caption);
    }

    /**
     * Ham görsel verisi ile fotoğraf post yayınla.
     * aiograpi photo_rupload + photo_configure akışı.
     */
    public function uploadPhoto(array $session, string $imageData, string $caption): array
    {
        $uploadId    = (string) round(microtime(true) * 1000);
        $uploadName  = "{$uploadId}_0_" . mt_rand(1000000000, 9999999999);
        $isCookie    = ($session['method'] ?? 'cookie') === 'cookie';
        $uploadHost  = $isCookie ? 'https://www.instagram.com' : 'https://i.instagram.com';

        // Görsel boyutlarını al (GD varsa)
        $width = 1080; $height = 1080;
        if (extension_loaded('gd')) {
            $img = @imagecreatefromstring($imageData);
            if ($img) {
                $width  = imagesx($img);
                $height = imagesy($img);
                imagedestroy($img);
            }
        }

        $ruploadParams = json_encode([
            'retry_context'   => '{"num_step_auto_retry":0,"num_reupload":0,"num_step_manual_retry":0}',
            'media_type'      => '1',
            'xsharing_user_ids' => '[]',
            'upload_id'       => $uploadId,
            'image_compression' => json_encode(['lib_name' => 'moz', 'lib_version' => '3.1.m', 'quality' => '80']),
        ]);

        $uploadHeaders = array_merge($this->sessionHeaders($session), [
            'X-Instagram-Rupload-Params' => $ruploadParams,
            'X_FB_PHOTO_WATERFALL_ID'    => $this->generateUuid(),
            'X-Entity-Type'              => 'image/jpeg',
            'Offset'                     => '0',
            'X-Entity-Name'              => $uploadName,
            'X-Entity-Length'            => (string) strlen($imageData),
            'Content-Type'               => 'application/octet-stream',
            'Content-Length'             => (string) strlen($imageData),
        ]);

        $uploadResp = Http::withHeaders($uploadHeaders)
            ->withOptions(['verify' => false])
            ->timeout(60)
            ->withBody($imageData, 'application/octet-stream')
            ->post("{$uploadHost}/rupload_igphoto/{$uploadName}");

        Log::info('Instagram rupload response', [
            'host'   => $uploadHost,
            'status' => $uploadResp->status(),
            'body'   => substr($uploadResp->body(), 0, 500),
        ]);

        if ($uploadResp->failed()) {
            $body = $uploadResp->json() ?? [];
            throw new Exception('Görsel yüklenemedi: ' . json_encode($body));
        }

        $uuid         = $session['uuids']['uuid']             ?? $this->generateUuid();
        $androidId    = $session['uuids']['android_device_id'] ?? $this->generateDeviceId();
        $userId       = $session['user_id'] ?? ($session['cookies']['ds_user_id'] ?? '');

        // Configure endpoint — cookie session için web API, password için mobile API
        $configUrl  = $isCookie
            ? 'https://www.instagram.com/api/v1/media/configure/'
            : "{$this->apiUrl}/media/configure/";

        $sessionHdrs = $this->sessionHeaders($session);

        // Configure (yayınla)
        $configData = [
            'timezone_offset'      => '-10800',
            'source_type'          => '4',
            'caption'              => $caption,
            'upload_id'            => $uploadId,
            '_uuid'                => $uuid,
            '_uid'                 => $userId,
            '_csrftoken'           => $sessionHdrs['X-CSRFToken'] ?? ($session['cookies']['csrftoken'] ?? ''),
            'device_id'            => $androidId,
            'edits'                => [
                'crop_original_size' => [(float) $width, (float) $height],
                'crop_center'        => [0.0, 0.0],
                'crop_zoom'          => 1.0,
            ],
            'extra' => ['source_width' => $width, 'source_height' => $height],
        ];

        $configResp = Http::withHeaders($sessionHdrs)
            ->withOptions(['verify' => false])
            ->timeout(30)
            ->withBody($this->signedBody($configData), 'application/x-www-form-urlencoded; charset=UTF-8')
            ->post($configUrl);

        $body = $configResp->body();
        $this->throwIfInstagramCheckpoint($body, 'Post');
        if ($configResp->failed()) {
            throw new Exception('Post yayınlanamadı: ' . $this->formatInstagramError($body));
        }

        $media = $configResp->json()['media'] ?? [];
        return [
            'success'  => true,
            'media_id' => $media['pk'] ?? null,
            'code'     => $media['code'] ?? null,
        ];
    }

    /**
     * Story fotoğrafı yayınla.
     */
    public function uploadStoryPhoto(array $session, string $imageData): array
    {
        $uploadId    = (string) round(microtime(true) * 1000);
        $uploadName  = "{$uploadId}_0_" . mt_rand(1000000000, 9999999999);
        $isCookie    = ($session['method'] ?? 'cookie') === 'cookie';
        $uploadHost  = $isCookie ? 'https://www.instagram.com' : 'https://i.instagram.com';

        $width = 1080; $height = 1920;
        if (extension_loaded('gd')) {
            $img = @imagecreatefromstring($imageData);
            if ($img) {
                $width  = imagesx($img);
                $height = imagesy($img);
                imagedestroy($img);
            }
        }

        $ruploadParams = json_encode([
            'retry_context'     => '{"num_step_auto_retry":0,"num_reupload":0,"num_step_manual_retry":0}',
            'media_type'        => '1',
            'xsharing_user_ids' => '[]',
            'upload_id'         => $uploadId,
            'image_compression' => json_encode(['lib_name' => 'moz', 'lib_version' => '3.1.m', 'quality' => '80']),
        ]);

        $uploadHeaders = array_merge($this->sessionHeaders($session), [
            'X-Instagram-Rupload-Params' => $ruploadParams,
            'X_FB_PHOTO_WATERFALL_ID'    => $this->generateUuid(),
            'X-Entity-Type'              => 'image/jpeg',
            'Offset'                     => '0',
            'X-Entity-Name'              => $uploadName,
            'X-Entity-Length'            => (string) strlen($imageData),
            'Content-Type'               => 'application/octet-stream',
            'Content-Length'             => (string) strlen($imageData),
        ]);

        $uploadResp = Http::withHeaders($uploadHeaders)
            ->withOptions(['verify' => false])
            ->timeout(60)
            ->withBody($imageData, 'application/octet-stream')
            ->post("{$uploadHost}/rupload_igphoto/{$uploadName}");

        Log::info('Instagram story rupload response', [
            'host'   => $uploadHost,
            'status' => $uploadResp->status(),
            'body'   => substr($uploadResp->body(), 0, 500),
        ]);

        if ($uploadResp->failed()) {
            $body = $uploadResp->json() ?? [];
            throw new Exception('Story görseli yüklenemedi: ' . json_encode($body));
        }

        $uuid      = $session['uuids']['uuid']             ?? $this->generateUuid();
        $androidId = $session['uuids']['android_device_id'] ?? $this->generateDeviceId();
        $userId    = $session['user_id'] ?? ($session['cookies']['ds_user_id'] ?? '');
        $timestamp = time();

        $sessionHdrs  = $this->sessionHeaders($session);
        $configUrl    = $isCookie
            ? 'https://www.instagram.com/api/v1/media/configure_to_story/'
            : "{$this->apiUrl}/media/configure_to_story/";

        $configData = [
            'timezone_offset'           => '-10800',
            'configure_mode'            => '1',
            'source_type'               => '4',
            'client_shared_at'          => (string) ($timestamp - 5),
            'upload_id'                 => $uploadId,
            'client_timestamp'          => (string) $timestamp,
            '_uuid'                     => $uuid,
            '_uid'                      => $userId,
            '_csrftoken'                => $sessionHdrs['X-CSRFToken'] ?? ($session['cookies']['csrftoken'] ?? ''),
            'device_id'                 => $androidId,
            'edits'                     => [
                'crop_original_size' => [(float) $width, (float) $height],
                'filter_type'        => 0,
                'filter_strength'    => 1.0,
            ],
            'extra' => ['source_width' => $width, 'source_height' => $height],
        ];

        $configResp = Http::withHeaders($sessionHdrs)
            ->withOptions(['verify' => false])
            ->timeout(30)
            ->withBody($this->signedBody($configData), 'application/x-www-form-urlencoded; charset=UTF-8')
            ->post($configUrl);

        $body = $configResp->body();
        $this->throwIfInstagramCheckpoint($body, 'Story');
        if ($configResp->failed()) {
            throw new Exception('Story yayınlanamadı: ' . $this->formatInstagramError($body));
        }

        $media = $configResp->json()['media'] ?? [];
        return ['success' => true, 'media_id' => $media['pk'] ?? null];
    }

    // ─── Yardımcı Metodlar ────────────────────────────────────────────────────

    /**
     * Instagram "checkpoint_required" yanıtında kullanıcıya net mesaj ve link ver.
     */
    protected function throwIfInstagramCheckpoint(string $body, string $context = 'Gönderi'): void
    {
        $data = json_decode($body, true);
        if (!is_array($data)) {
            return;
        }
        $msg = $data['message'] ?? $data['error_type'] ?? null;
        if ($msg !== 'checkpoint_required') {
            return;
        }
        $url = $data['checkpoint_url'] ?? 'https://www.instagram.com/challenge/?next=/api/v1/media/configure/';
        $message = "Instagram hesabınız doğrulama (checkpoint) istiyor. "
            . "Lütfen tarayıcıda şu bağlantıyı açıp giriş yapın ve doğrulamayı tamamlayın. Ardından tekrar deneyin: {$url}";
        throw new Exception($message);
    }

    /**
     * Instagram API hata gövdesini kullanıcıya anlamlı metne çevir.
     */
    protected function formatInstagramError(string $body): string
    {
        $data = json_decode($body, true);
        if (!is_array($data)) {
            return $body;
        }
        $msg = $data['message'] ?? null;
        if ($msg === 'checkpoint_required') {
            $url = $data['checkpoint_url'] ?? 'https://www.instagram.com/challenge/';
            return "Instagram hesap doğrulama istiyor. Tarayıcıda doğrulamayı tamamlayın: " . $url;
        }
        if (!empty($msg)) {
            return $msg;
        }
        return strlen($body) > 200 ? substr($body, 0, 200) . '…' : $body;
    }

    /**
     * ig-set-authorization header'ını parse ederek authorization_data al.
     * Format: Bearer IGT:2:<base64(json)>
     */
    protected function parseAuthorization(string $header): array
    {
        if (empty($header)) return [];
        try {
            // Header: "Bearer IGT:2:eyJ..."
            if (preg_match('/Bearer IGT:2:(.+)/', $header, $m)) {
                $decoded = base64_decode($m[1], true);
                return json_decode($decoded, true) ?: [];
            }
            // Bazı yanıtlarda sadece base64 kısmı
            $parts = explode(':', $header);
            $b64   = end($parts);
            if ($b64) {
                $decoded = base64_decode($b64, true);
                return json_decode($decoded, true) ?: [];
            }
        } catch (\Throwable $e) {
            Log::debug('parseAuthorization failed: ' . $e->getMessage());
        }
        return [];
    }

    /**
     * HTTP yanıtından cookie'leri çıkar.
     */
    protected function extractCookies($response): array
    {
        $cookies = [];
        try {
            $jar = $response->cookies();
            if ($jar && method_exists($jar, 'toArray')) {
                foreach ($jar->toArray() as $cookie) {
                    $name  = $cookie['Name']  ?? $cookie['name']  ?? null;
                    $value = $cookie['Value'] ?? $cookie['value'] ?? null;
                    if ($name) $cookies[$name] = $value;
                }
            }
        } catch (\Throwable $e) {
            // Set-Cookie header'ını manuel parse et
            $setCookies = $response->header('Set-Cookie');
            if ($setCookies) {
                foreach (explode("\n", $setCookies) as $line) {
                    if (preg_match('/^([^=]+)=([^;]+)/', trim($line), $m)) {
                        $cookies[trim($m[1])] = trim($m[2]);
                    }
                }
            }
        }
        return $cookies;
    }

    /**
     * Cookie yöntemi için session oluştur (tarayıcıdan alınan cookie bilgileriyle).
     */
    public function buildCookieSession(string $username, string $accountId, string $sessionId, string $csrfToken = ''): array
    {
        return [
            'authorization_data' => [
                'ds_user_id'                   => $accountId,
                'sessionid'                    => $sessionId,
                'should_use_header_over_cookies' => false,
            ],
            'cookies' => [
                'sessionid'  => $sessionId,
                'csrftoken'  => $csrfToken ?: 'missing',
                'ds_user_id' => $accountId,
            ],
            'uuids' => [
                'phone_id'          => $this->generateUuid(),
                'uuid'              => $this->generateUuid(),
                'android_device_id' => $this->generateDeviceId($username),
            ],
            'user_agent' => $this->userAgent(),
            'username'   => $username,
            'user_id'    => $accountId,
            'created_at' => now()->toIso8601String(),
            'method'     => 'cookie',
        ];
    }
}

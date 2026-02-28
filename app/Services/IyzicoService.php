<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * İyzico Ödeme Entegrasyonu
 *
 * Dokümantasyon: https://dev.iyzipay.com/
 * API v2 (HMAC SHA256 imzalı istekler)
 *
 * Kurulum için .env'e ekleyin:
 *   IYZICO_API_KEY=sandbox-xxx
 *   IYZICO_SECRET_KEY=sandbox-xxx
 *   IYZICO_BASE_URL=https://sandbox-api.iyzipay.com   (sandbox)
 *                   https://api.iyzipay.com             (production)
 */
class IyzicoService
{
    protected string $apiKey;
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey    = config('services.iyzico.api_key', '');
        $this->secretKey = config('services.iyzico.secret_key', '');
        $this->baseUrl   = config('services.iyzico.base_url', 'https://sandbox-api.iyzipay.com');
    }

    // ──────────────────────────────────────────────
    // Checkout Form (Ödeme Formu Oluştur)
    // ──────────────────────────────────────────────

    /**
     * İyzico Checkout Form başlatır.
     * Kullanıcı iframe veya redirect ile ödeme sayfasına yönlendirilir.
     *
     * @return array ['token' => '...', 'checkoutFormContent' => '<script...>', 'paymentPageUrl' => '...']
     */
    public function createCheckoutForm(
        User         $user,
        Subscription $plan,
        string       $billingCycle = 'monthly',
        string       $conversationId = null
    ): array {
        $amount    = $this->getPlanAmount($plan, $billingCycle);
        $convId    = $conversationId ?? 'order_' . $user->id . '_' . time();
        $callbackUrl = route('billing.iyzico.callback');

        $body = [
            'locale'            => 'tr',
            'conversationId'    => $convId,
            'price'             => number_format($amount, 2, '.', ''),
            'paidPrice'         => number_format($amount, 2, '.', ''),
            'currency'          => 'TRY',
            'basketId'          => 'plan_' . $plan->id,
            'paymentGroup'      => 'SUBSCRIPTION',
            'callbackUrl'       => $callbackUrl,
            'enabledInstallments' => [1, 2, 3, 6, 9, 12],

            'buyer' => [
                'id'                  => (string)$user->id,
                'name'                => $this->firstName($user->name),
                'surname'             => $this->lastName($user->name),
                'gsmNumber'           => $user->phone ?? '+905000000000',
                'email'               => $user->email,
                'identityNumber'      => '11111111110', // TC kimlik (test/gerçek)
                'registrationAddress' => $user->city ?? 'Istanbul',
                'ip'                  => request()->ip() ?? '85.34.78.112',
                'city'                => $user->city ?? 'Istanbul',
                'country'             => 'Turkey',
            ],

            'shippingAddress' => [
                'contactName' => $user->name,
                'city'        => $user->city ?? 'Istanbul',
                'country'     => 'Turkey',
                'address'     => $user->city ?? 'Istanbul',
            ],

            'billingAddress' => [
                'contactName' => $user->name,
                'city'        => $user->city ?? 'Istanbul',
                'country'     => 'Turkey',
                'address'     => $user->city ?? 'Istanbul',
            ],

            'basketItems' => [
                [
                    'id'        => 'plan_' . $plan->id,
                    'name'      => $plan->name . ' (' . ucfirst($billingCycle) . ')',
                    'category1' => 'Yazılım',
                    'category2' => 'SaaS',
                    'itemType'  => 'VIRTUAL',
                    'price'     => number_format($amount, 2, '.', ''),
                ],
            ],
        ];

        $response = $this->request('POST', '/payment/iyzipos/checkoutform/initialize/auth/ecom', $body);

        if (($response['status'] ?? '') !== 'success') {
            throw new Exception('İyzico ödeme formu oluşturulamadı: ' . ($response['errorMessage'] ?? json_encode($response)));
        }

        return $response;
    }

    // ──────────────────────────────────────────────
    // Callback — Ödeme Sonucu
    // ──────────────────────────────────────────────

    /**
     * Callback isteğinde token ile ödeme sonucunu sorgular.
     */
    public function retrieveCheckoutForm(string $token): array
    {
        $body = [
            'locale'         => 'tr',
            'conversationId' => 'callback_' . time(),
            'token'          => $token,
        ];

        $response = $this->request('POST', '/payment/iyzipos/checkoutform/auth/ecom/detail', $body);

        if (($response['status'] ?? '') !== 'success') {
            throw new Exception('İyzico sonuç sorgulanamadı: ' . ($response['errorMessage'] ?? json_encode($response)));
        }

        return $response;
    }

    // ──────────────────────────────────────────────
    // Abonelik Aktifleştirme
    // ──────────────────────────────────────────────

    /**
     * Başarılı ödeme sonrası kullanıcının aboneliğini aktifleştirir.
     */
    public function activateSubscription(User $user, array $paymentResult, string $billingCycle): void
    {
        $planId       = $this->extractPlanIdFromBasket($paymentResult);
        $subscription = Subscription::find($planId);

        if (!$subscription) {
            Log::error('İyzico: Plan bulunamadı', ['basket' => $paymentResult['basketId'] ?? null]);
            return;
        }

        $amount = (float)($paymentResult['paidPrice'] ?? 0);

        // Ödeme kaydı
        Payment::create([
            'user_id'           => $user->id,
            'subscription_id'   => $subscription->id,
            'provider'          => 'iyzico',
            'provider_payment_id' => $paymentResult['paymentId'] ?? null,
            'amount'            => $amount,
            'currency'          => 'TRY',
            'billing_cycle'     => $billingCycle,
            'status'            => 'paid',
            'paid_at'           => now(),
            'meta'              => json_encode($paymentResult),
        ]);

        // Kullanıcı aboneliğini güncelle
        $expiresAt = match($billingCycle) {
            'yearly'   => now()->addYear(),
            'lifetime' => now()->addYears(100),
            default    => now()->addMonth(),
        };

        $user->update([
            'subscription_id'      => $subscription->id,
            'subscription_expires_at' => $expiresAt,
        ]);

        Log::info("İyzico: Abonelik aktifleştirildi — kullanıcı #{$user->id}, plan: {$subscription->name}");
    }

    // ──────────────────────────────────────────────
    // İade (Refund)
    // ──────────────────────────────────────────────

    public function refund(string $paymentTransactionId, float $amount, string $reason = 'customer_request'): array
    {
        $body = [
            'locale'                 => 'tr',
            'conversationId'         => 'refund_' . time(),
            'paymentTransactionId'   => $paymentTransactionId,
            'price'                  => number_format($amount, 2, '.', ''),
            'currency'               => 'TRY',
            'ip'                     => request()->ip() ?? '127.0.0.1',
        ];

        $response = $this->request('POST', '/payment/refund', $body);

        if (($response['status'] ?? '') !== 'success') {
            throw new Exception('İade başarısız: ' . ($response['errorMessage'] ?? json_encode($response)));
        }

        return $response;
    }

    // ──────────────────────────────────────────────
    // YARDIMCI METODLAR
    // ──────────────────────────────────────────────

    public function getPlanAmount(Subscription $plan, string $cycle): float
    {
        return match($cycle) {
            'yearly'   => (float)($plan->price_yearly ?? round($plan->price * 10, 2)),
            'lifetime' => (float)($plan->price_lifetime ?? round($plan->price * 24, 2)),
            default    => (float)($plan->price ?? 0),
        };
    }

    /**
     * HMAC SHA256 imzalı HTTP isteği gönder.
     */
    protected function request(string $method, string $path, array $body = []): array
    {
        $randomKey   = $this->generateRandomString(8);
        $bodyStr     = json_encode($body);
        $signature   = $this->generateSignature($randomKey, $bodyStr);

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'x-iyzi-rnd: ' . $randomKey,
            'x-iyzi-client-version: iyzipay-php-2.0.x',
            'Authorization: IYZWSv2 ' . base64_encode('apiKey:' . $this->apiKey . '&randomKey:' . $randomKey . '&signature:' . $signature),
        ];

        $ch = curl_init($this->baseUrl . $path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $bodyStr);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception('İyzico curl hatası: ' . $error);
        }

        $decoded = json_decode($response, true);

        if (!is_array($decoded)) {
            throw new Exception("İyzico geçersiz yanıt (HTTP {$httpCode}): " . substr($response, 0, 500));
        }

        return $decoded;
    }

    protected function generateSignature(string $randomKey, string $body): string
    {
        $hashStr  = $this->apiKey . $randomKey . $this->secretKey . $body;
        return base64_encode(hash_hmac('sha256', $hashStr, $this->secretKey, true));
    }

    protected function generateRandomString(int $length = 8): string
    {
        return substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);
    }

    protected function extractPlanIdFromBasket(array $result): ?int
    {
        $basketId = $result['basketId'] ?? '';
        if (str_starts_with($basketId, 'plan_')) {
            return (int)substr($basketId, 5);
        }
        return null;
    }

    protected function firstName(string $fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return $parts[0] ?? 'İsim';
    }

    protected function lastName(string $fullName): string
    {
        $parts = explode(' ', trim($fullName));
        return count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : 'Soyisim';
    }
}

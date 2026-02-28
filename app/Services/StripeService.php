<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Stripe API entegrasyonu (v1 — Checkout Sessions)
 * Docs: https://stripe.com/docs/api
 */
class StripeService
{
    protected string $secretKey;
    protected string $publishableKey;
    protected string $webhookSecret;
    protected string $baseUrl = 'https://api.stripe.com/v1';

    public function __construct()
    {
        $this->secretKey      = config('services.stripe.secret', '');
        $this->publishableKey = config('services.stripe.key', '');
        $this->webhookSecret  = config('services.stripe.webhook_secret', '');
    }

    private function request(string $method, string $endpoint, array $params = []): array
    {
        $response = Http::withBasicAuth($this->secretKey, '')
            ->timeout(30)
            ->asForm()
            ->$method("{$this->baseUrl}{$endpoint}", $params);

        if ($response->failed()) {
            $error = $response->json()['error']['message'] ?? $response->body();
            throw new Exception("Stripe hatası: {$error}");
        }

        return $response->json();
    }

    /**
     * Stripe Customer oluştur veya var olanı döndür.
     */
    public function getOrCreateCustomer(User $user): string
    {
        if ($user->stripe_customer_id) {
            return $user->stripe_customer_id;
        }

        $customer = $this->request('post', '/customers', [
            'email' => $user->email,
            'name'  => $user->name,
            'metadata' => ['user_id' => $user->id],
        ]);

        $customerId = $customer['id'];
        $user->update(['stripe_customer_id' => $customerId]);

        return $customerId;
    }

    /**
     * Checkout Session oluştur (abonelik ödemesi için yönlendirme URL'i).
     */
    public function createCheckoutSession(
        User         $user,
        Subscription $plan,
        string       $billingCycle = 'monthly'
    ): array {
        $customerId = $this->getOrCreateCustomer($user);

        // Plan fiyatını belirle
        $amount = $this->getPlanAmount($plan, $billingCycle);
        $priceId = $this->getOrCreatePrice($plan, $billingCycle, $amount);

        $mode = $billingCycle === 'lifetime' ? 'payment' : 'subscription';

        $params = [
            'customer'             => $customerId,
            'mode'                 => $mode,
            'success_url'          => route('billing.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => route('billing.cancel'),
            'metadata[user_id]'    => $user->id,
            'metadata[plan_id]'    => $plan->id,
            'metadata[billing_cycle]' => $billingCycle,
        ];

        if ($mode === 'subscription') {
            $params['line_items[0][price]']    = $priceId;
            $params['line_items[0][quantity]'] = 1;
        } else {
            // One-time payment
            $params['line_items[0][price]']    = $priceId;
            $params['line_items[0][quantity]'] = 1;
        }

        // Türkiye için TL kura göre hesapla
        $session = $this->request('post', '/checkout/sessions', $params);

        return [
            'session_id'  => $session['id'],
            'checkout_url' => $session['url'],
        ];
    }

    /**
     * Checkout Session bilgilerini al.
     */
    public function getSession(string $sessionId): array
    {
        return $this->request('get', "/checkout/sessions/{$sessionId}");
    }

    /**
     * Ödeme başarılı olduktan sonra aboneliği aktifleştir.
     */
    public function activateSubscription(User $user, array $sessionData): Payment
    {
        $metadata     = $sessionData['metadata'] ?? [];
        $planId       = $metadata['plan_id'] ?? null;
        $billingCycle = $metadata['billing_cycle'] ?? 'monthly';
        $plan         = Subscription::find($planId);

        $expiresAt = match($billingCycle) {
            'yearly'   => now()->addYear(),
            'lifetime' => now()->addYears(100),
            default    => now()->addMonth(),
        };

        // Ödeme kaydı oluştur
        $payment = Payment::create([
            'user_id'                  => $user->id,
            'subscription_id'          => $planId,
            'provider'                 => 'stripe',
            'provider_payment_id'      => $sessionData['payment_intent'] ?? $sessionData['id'],
            'provider_subscription_id' => $sessionData['subscription'] ?? null,
            'provider_customer_id'     => $sessionData['customer'],
            'amount'                   => $sessionData['amount_total'] ?? 0,
            'currency'                 => $sessionData['currency'] ?? 'usd',
            'billing_cycle'            => $billingCycle,
            'status'                   => 'paid',
            'paid_at'                  => now(),
            'expires_at'               => $expiresAt,
        ]);

        // Kullanıcı aboneliğini güncelle
        $user->update([
            'subscription_id'        => $planId,
            'subscription_expires_at' => $expiresAt,
        ]);

        Log::info("Stripe abonelik aktifleştirildi: user#{$user->id}, plan#{$planId}");

        return $payment;
    }

    /**
     * Webhook event doğrula ve işle.
     */
    public function handleWebhook(string $payload, string $signature): array
    {
        if (!$this->webhookSecret) {
            return json_decode($payload, true);
        }

        // Stripe signature doğrulama (kütüphane olmadan)
        $parts     = explode(',', $signature);
        $timestamp = null;
        $signatures = [];

        foreach ($parts as $part) {
            [$k, $v] = explode('=', $part, 2);
            if ($k === 't') $timestamp = $v;
            if ($k === 'v1') $signatures[] = $v;
        }

        $signedPayload = "{$timestamp}.{$payload}";
        $expected      = hash_hmac('sha256', $signedPayload, $this->webhookSecret);

        if (!in_array($expected, $signatures)) {
            throw new Exception('Stripe webhook signature geçersiz.');
        }

        return json_decode($payload, true);
    }

    /**
     * Aboneliği iptal et.
     */
    public function cancelSubscription(string $stripeSubscriptionId): array
    {
        return $this->request('delete', "/subscriptions/{$stripeSubscriptionId}");
    }

    /**
     * Plan için Stripe Price ID oluştur veya al.
     */
    private function getOrCreatePrice(Subscription $plan, string $cycle, int $amountCents): string
    {
        $cacheKey = "stripe_price_{$plan->id}_{$cycle}";
        if ($cached = cache($cacheKey)) return $cached;

        $params = [
            'currency'    => 'usd',
            'unit_amount' => $amountCents,
            'metadata[plan_id]'    => $plan->id,
            'metadata[billing_cycle]' => $cycle,
            'product_data[name]'   => $plan->name . ' (' . ucfirst($cycle) . ')',
        ];

        if ($cycle !== 'lifetime') {
            $params['recurring[interval]'] = $cycle === 'yearly' ? 'year' : 'month';
        }

        $price   = $this->request('post', '/prices', $params);
        $priceId = $price['id'];

        cache([$cacheKey => $priceId], now()->addHours(24));

        return $priceId;
    }

    /**
     * Plan fiyatını kuruş cinsinden hesapla.
     */
    private function getPlanAmount(Subscription $plan, string $cycle): int
    {
        $price = match($cycle) {
            'yearly'   => ($plan->price_yearly ?? $plan->price * 10) * 100,
            'lifetime' => ($plan->price_lifetime ?? $plan->price * 24) * 100,
            default    => $plan->price * 100,
        };

        return (int) $price;
    }
}

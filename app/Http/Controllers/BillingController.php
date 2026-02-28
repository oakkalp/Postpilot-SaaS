<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Subscription;
use App\Services\StripeService;
use App\Services\IyzicoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BillingController extends Controller
{
    protected StripeService $stripe;
    protected IyzicoService $iyzico;

    public function __construct(StripeService $stripe, IyzicoService $iyzico)
    {
        $this->middleware('auth')->except(['webhook', 'iyzicoCallback']);
        $this->stripe = $stripe;
        $this->iyzico = $iyzico;
    }

    /**
     * Fiyatlandırma sayfası.
     */
    public function plans()
    {
        $plans = Subscription::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        $currentPlan = Auth::user()->subscription;
        $payments    = Auth::user()->payments()->latest()->take(10)->get();

        return view('billing.plans', compact('plans', 'currentPlan', 'payments'));
    }

    /**
     * Ödeme başlat → Stripe Checkout'a yönlendir.
     */
    public function checkout(Request $request, Subscription $plan)
    {
        $request->validate([
            'billing_cycle' => 'required|in:monthly,yearly,lifetime',
        ]);

        try {
            if (!config('services.stripe.secret')) {
                return back()->with('error', 'Stripe henüz yapılandırılmadı. Admin ile iletişime geçin.');
            }

            $session = $this->stripe->createCheckoutSession(
                Auth::user(),
                $plan,
                $request->billing_cycle
            );

            return redirect($session['checkout_url']);

        } catch (\Exception $e) {
            Log::error('Stripe checkout hatası: ' . $e->getMessage());
            return back()->with('error', 'Ödeme başlatılamadı: ' . $e->getMessage());
        }
    }

    /**
     * Ödeme başarılı — session doğrula ve aboneliği aktifleştir.
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('billing.plans')->with('error', 'Geçersiz ödeme oturumu.');
        }

        try {
            $session = $this->stripe->getSession($sessionId);

            if ($session['payment_status'] !== 'paid' && $session['status'] !== 'complete') {
                return redirect()->route('billing.plans')->with('error', 'Ödeme onaylanmadı.');
            }

            // Zaten işlenmiş mi kontrol et
            $existing = Payment::where('provider_payment_id', $session['payment_intent'] ?? $sessionId)->first();
            if (!$existing) {
                $this->stripe->activateSubscription(Auth::user(), $session);
            }

            return redirect()->route('home')->with('success', '🎉 Aboneliğiniz başarıyla aktifleştirildi!');

        } catch (\Exception $e) {
            Log::error('Stripe success hatası: ' . $e->getMessage());
            return redirect()->route('billing.plans')->with('error', 'Ödeme doğrulanamadı: ' . $e->getMessage());
        }
    }

    /**
     * Ödeme iptal edildi.
     */
    public function cancel()
    {
        return redirect()->route('billing.plans')->with('info', 'Ödeme iptal edildi.');
    }

    /**
     * Stripe Webhook (imzalı).
     */
    public function webhook(Request $request)
    {
        $payload   = $request->getContent();
        $signature = $request->header('Stripe-Signature', '');

        try {
            $event = $this->stripe->handleWebhook($payload, $signature);
        } catch (\Exception $e) {
            Log::warning('Webhook doğrulama hatası: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $type = $event['type'] ?? '';
        $data = $event['data']['object'] ?? [];

        Log::info("Stripe webhook: {$type}");

        switch ($type) {
            case 'checkout.session.completed':
                $this->handleCheckoutCompleted($data);
                break;

            case 'invoice.payment_failed':
                $this->handlePaymentFailed($data);
                break;

            case 'customer.subscription.deleted':
                $this->handleSubscriptionCancelled($data);
                break;
        }

        return response()->json(['received' => true]);
    }

    private function handleCheckoutCompleted(array $session): void
    {
        try {
            $customerId = $session['customer'] ?? null;
            if (!$customerId) return;

            $user = \App\Models\User::where('stripe_customer_id', $customerId)->first();
            if (!$user) return;

            $existing = Payment::where('provider_payment_id', $session['payment_intent'] ?? $session['id'])->first();
            if (!$existing) {
                $this->stripe->activateSubscription($user, $session);
            }
        } catch (\Exception $e) {
            Log::error('handleCheckoutCompleted hatası: ' . $e->getMessage());
        }
    }

    private function handlePaymentFailed(array $invoice): void
    {
        $customerId = $invoice['customer'] ?? null;
        if (!$customerId) return;

        $user = \App\Models\User::where('stripe_customer_id', $customerId)->first();
        if ($user) {
            Log::warning("Stripe ödeme başarısız: user#{$user->id}");
        }
    }

    private function handleSubscriptionCancelled(array $subscription): void
    {
        $customerId = $subscription['customer'] ?? null;
        if (!$customerId) return;

        $user = \App\Models\User::where('stripe_customer_id', $customerId)->first();
        if ($user) {
            $user->update([
                'subscription_id'         => null,
                'subscription_expires_at' => now(),
            ]);
            Log::info("Stripe abonelik iptal edildi: user#{$user->id}");
        }
    }

    // ──────────────────────────────────────────────
    // İYZİCO
    // ──────────────────────────────────────────────

    /**
     * İyzico Checkout Form — ödeme sayfası (iframe veya redirect).
     */
    public function iyzicoCheckout(Request $request, Subscription $plan)
    {
        $request->validate([
            'billing_cycle' => 'required|in:monthly,yearly,lifetime',
        ]);

        if (!config('services.iyzico.api_key')) {
            return back()->with('error', 'İyzico henüz yapılandırılmadı. Admin ile iletişime geçin.');
        }

        try {
            $result = $this->iyzico->createCheckoutForm(
                Auth::user(),
                $plan,
                $request->billing_cycle
            );

            // Oturuma billing cycle ve plan bilgisini sakla
            session([
                'iyzico_plan_id'      => $plan->id,
                'iyzico_cycle'        => $request->billing_cycle,
                'iyzico_conv_id'      => 'order_' . Auth::id() . '_' . time(),
            ]);

            return view('billing.iyzico-checkout', [
                'plan'                => $plan,
                'billingCycle'        => $request->billing_cycle,
                'checkoutFormContent' => $result['checkoutFormContent'] ?? '',
                'paymentPageUrl'      => $result['paymentPageUrl'] ?? null,
                'token'               => $result['token'] ?? null,
            ]);

        } catch (\Exception $e) {
            Log::error('İyzico checkout hatası: ' . $e->getMessage());
            return back()->with('error', 'Ödeme başlatılamadı: ' . $e->getMessage());
        }
    }

    /**
     * İyzico Callback — ödeme tamamlandıktan sonra İyzico bu URL'i çağırır (POST).
     * CSRF koruması devre dışı (VerifyCsrfToken middleware'ine ekle).
     */
    public function iyzicoCallback(Request $request)
    {
        $token  = $request->input('token');
        $status = $request->input('status');

        if (!$token || $status === 'failure') {
            return redirect()->route('billing.plans')
                ->with('error', 'Ödeme başarısız veya iptal edildi.');
        }

        try {
            $result = $this->iyzico->retrieveCheckoutForm($token);

            $paymentStatus = $result['paymentStatus'] ?? '';

            if ($paymentStatus !== 'SUCCESS') {
                Log::warning('İyzico ödeme başarısız: ' . json_encode($result));
                return redirect()->route('billing.plans')
                    ->with('error', 'Ödeme onaylanmadı: ' . ($result['errorMessage'] ?? 'Bilinmeyen hata'));
            }

            // Kullanıcıyı token'dan değil session'dan bul (güvenli)
            $userId = session('iyzico_conv_id') ? explode('_', session('iyzico_conv_id', ''))[1] ?? null : null;

            // Alternatif: conversationId'den user ID'yi çıkar
            $convId = $result['conversationId'] ?? '';
            if (preg_match('/order_(\d+)_/', $convId, $m)) {
                $userId = $m[1];
            }

            $user = $userId ? \App\Models\User::find($userId) : Auth::user();

            if (!$user) {
                Log::error('İyzico callback: Kullanıcı bulunamadı', ['convId' => $convId]);
                return redirect()->route('login');
            }

            $billingCycle = session('iyzico_cycle', 'monthly');

            // Daha önce işlendi mi?
            $existing = Payment::where('provider', 'iyzico')
                ->where('provider_payment_id', $result['paymentId'] ?? '')
                ->first();

            if (!$existing) {
                $this->iyzico->activateSubscription($user, $result, $billingCycle);
            }

            return redirect()->route('home')
                ->with('success', '🎉 İyzico ödemeniz başarıyla tamamlandı! Aboneliğiniz aktifleştirildi.');

        } catch (\Exception $e) {
            Log::error('İyzico callback hatası: ' . $e->getMessage());
            return redirect()->route('billing.plans')
                ->with('error', 'Ödeme doğrulanamadı: ' . $e->getMessage());
        }
    }
}

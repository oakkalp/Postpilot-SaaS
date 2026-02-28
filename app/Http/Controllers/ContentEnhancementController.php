<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AiProvider;
use App\Models\AiApiKey;
use App\Models\Setting;
use App\Services\AI\GroqService;
use App\Services\AI\GrokService;
use App\Services\AI\OpenAiService;
use App\Services\AI\GeminiService;

class ContentEnhancementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Yetki kontrolü: Bu kullanıcı içerik iyileştirme özelliğini kullanabilir mi?
     * - free plan ve kendi API key'i yoksa → hayır
     * - own_key plan → kendi key'leriyle kullanabilir
     * - system_ai / premium / admin → sistem Grok API'siyle kullanabilir
     */
    private function getAccessInfo(): array
    {
        $user = Auth::user();

        if (in_array($user->role ?? '', ['admin', 'super_admin'])) {
            return ['can_use' => true, 'can_use_system' => true, 'can_use_own' => true, 'plan_type' => 'admin'];
        }

        try {
            $planType = $user->subscription?->plan_type ?? 'free';
        } catch (\Throwable $e) {
            $planType = 'free';
        }
        try {
            $hasOwnKeys = $user->aiKeys()->where('is_active', true)->exists();
        } catch (\Throwable $e) {
            $hasOwnKeys = false;
        }

        return [
            'can_use'        => in_array($planType, ['system_ai', 'premium']) || $hasOwnKeys,
            'can_use_system' => in_array($planType, ['system_ai', 'premium']),
            'can_use_own'    => $hasOwnKeys,
            'plan_type'      => $planType,
        ];
    }

    /**
     * İçerik iyileştirme endpoint
     * POST /posts/enhance-content
     */
    public function enhance(Request $request)
    {
        $access = $this->getAccessInfo();

        if (!$access['can_use']) {
            return response()->json([
                'success' => false,
                'error'   => 'Bu özellik ücretli paketlere özeldir. Lütfen paketinizi yükseltin.',
                'upgrade' => true,
            ], 403);
        }

        $request->validate([
            'content'       => 'required|string|min:3|max:5000',
            'content_type'  => 'required|in:caption,hashtags,prompt,video_prompt',
            'service'       => 'nullable|in:groq,grok,openai,gemini,leonardo,replicate,pixazo,own_key,auto',
            'context'       => 'nullable|string|max:500',
            'tone'          => 'nullable|string|max:50',
            'language'      => 'nullable|string|max:10',
        ]);

        $service      = $request->service ?? 'auto';
        $contentType  = $request->content_type;
        $content      = $request->content;
        $context      = $request->context ?? '';
        $allowedTone   = ['professional', 'friendly', 'funny', 'inspirational', 'sales', 'minimal'];
        $tone         = $request->filled('tone') && in_array($request->tone, $allowedTone) ? $request->tone : 'professional';
        $language     = in_array($request->language, ['tr', 'en'], true) ? $request->language : 'tr';

        // 'own_key' veya 'auto' seçiminde kendi key varsa onu kullan, yoksa sistem
        if ($service === 'own_key' && !$access['can_use_own']) {
            return response()->json(['success' => false, 'error' => 'Kendi AI anahtarınız bulunamadı.'], 422);
        }
        if (in_array($service, ['groq', 'grok', 'openai', 'gemini']) && !$access['can_use_system']) {
            return response()->json(['success' => false, 'error' => 'Bu servis paketinizde dahil değil.'], 403);
        }

        // Sistem kullanıcıları (can_use_system): kullanıcı seçemez, sadece adminin aktif ettiği servisler sırayla kullanılır
        if ($access['can_use_system']) {
            $fallbackOrder = $this->getSystemTextServicesOrder();
            if (empty($fallbackOrder)) {
                return response()->json([
                    'success' => false,
                    'error'   => 'İçerik AI için hiçbir servis yapılandırılmamış. Admin → Sistem Ayarları → İçerik AI bölümünden Groq veya Grok API anahtarı ekleyin.',
                ], 503);
            }
        } elseif ($service === 'auto') {
            $fallbackOrder = $access['can_use_own'] ? ['own_key'] : [];
            if (empty($fallbackOrder)) {
                return response()->json(['success' => false, 'error' => 'Bu özellik için paket yükseltin veya kendi AI anahtarınızı ekleyin.'], 403);
            }
        } else {
            $fallbackOrder = [$service];
        }

        $prompt = $this->buildPrompt($contentType, $content, $context, $tone, $language);
        $tried  = [];
        $lastException = null;

        foreach ($fallbackOrder as $tryService) {
            if (in_array($tryService, $tried, true)) {
                continue;
            }
            try {
                $enhanced = $this->callAiService($tryService, $prompt, $request);
                return response()->json([
                    'success'  => true,
                    'original' => $content,
                    'enhanced' => $enhanced,
                    'service'  => $tryService,
                ]);
            } catch (\Illuminate\Validation\ValidationException $e) {
                throw $e;
            } catch (\Throwable $e) {
                $lastException = $e;
                $tried[] = $tryService;
                $isConnectionError = str_contains($e->getMessage(), 'cURL error 28')
                    || str_contains($e->getMessage(), 'Could not connect')
                    || str_contains($e->getMessage(), 'Connection timed out');
                if (!$isConnectionError) {
                    break;
                }
                \Illuminate\Support\Facades\Log::warning("ContentEnhancement {$tryService} connection failed, trying next.", [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $message = $lastException ? $lastException->getMessage() : 'Bilinmeyen hata';
        \Illuminate\Support\Facades\Log::error('ContentEnhancement error: ' . $message, [
            'trace' => $lastException ? $lastException->getTraceAsString() : '',
            'service' => $service,
            'tried' => $tried,
        ]);
        if (str_contains($message, 'API') || str_contains($message, 'anahtar') || str_contains($message, 'key')) {
            return response()->json(['success' => false, 'error' => $message], 422);
        }
        $userMessage = (str_contains($message, 'cURL error 28') || str_contains($message, 'Could not connect'))
            ? 'Seçilen AI servisine sunucudan bağlanılamadı (zaman aşımı). Admin panelinden OpenAI veya Gemini API anahtarı ekleyip tekrar deneyin.'
            : 'AI servisi yanıt vermiyor: ' . $message;
        return response()->json(['success' => false, 'error' => $userMessage], 500);
    }

    /**
     * Kullanıcının mevcut yetki ve key bilgilerini döndür (sayfa yüklemesinde)
     */
    public function status()
    {
        $access = $this->getAccessInfo();
        $user   = Auth::user();

        $ownKeys = $access['can_use_own']
            ? $user->aiKeys()->where('is_active', true)
                ->select('id', 'provider_name', 'label')
                ->get()
            : collect();

        return response()->json([
            'access'   => $access,
            'own_keys' => $ownKeys,
        ]);
    }

    // ───────────────────────── Private Helpers ─────────────────────────

    /**
     * Adminin aktif ettiği metin servislerinin sırası (Groq → Grok → OpenAI → Gemini).
     * Sadece anahtarı girilmiş olanlar döner; kullanıcı seçemez.
     */
    private function getSystemTextServicesOrder(): array
    {
        $order = [];
        $groqEnabled = Setting::where('key', 'content_ai_groq_enabled')->value('value');
        $grokEnabled = Setting::where('key', 'content_ai_grok_enabled')->value('value');
        if (($groqEnabled === '1' || $groqEnabled === null) && !empty(Setting::where('key', 'groq_api_key')->value('value'))) {
            $order[] = 'groq';
        }
        if (($grokEnabled === '1' || $grokEnabled === null) && !empty(Setting::where('key', 'grok_api_key')->value('value'))) {
            $order[] = 'grok';
        }
        foreach (['openai', 'gemini'] as $name) {
            $provider = AiProvider::with(['apiKeys' => fn($q) => $q->where('is_active', true)])
                ->where('status', true)
                ->whereRaw('LOWER(name) LIKE ?', ["%{$name}%"])
                ->first();
            if ($provider && $provider->apiKeys->isNotEmpty() && !empty($provider->apiKeys->first()->api_key)) {
                $order[] = $name;
            } elseif ($provider && !empty($provider->api_key)) {
                $order[] = $name;
            }
        }
        return $order;
    }

    private function buildPrompt(string $type, string $content, string $context, string $tone, string $lang): string
    {
        $toneMap = [
            'professional'  => 'profesyonel ve kurumsal',
            'friendly'      => 'samimi ve arkadaşça',
            'funny'         => 'eğlenceli ve mizahi',
            'inspirational' => 'ilham verici ve motive edici',
            'sales'         => 'satış odaklı ve ikna edici',
            'minimal'       => 'sade ve minimal',
        ];
        $toneLabel = $toneMap[$tone] ?? 'profesyonel';
        $langLabel = $lang === 'en' ? 'English' : 'Türkçe';

        $contextLine = $context ? "\nEk bağlam: {$context}" : '';

        switch ($type) {
            case 'caption':
                return "Sen profesyonel bir sosyal medya uzmanısın. Aşağıdaki Instagram gönderisi için yaratıcı, etkileyici ve {$toneLabel} tonda TEK BİR açıklama (caption) yaz. {$langLabel} dilinde yaz. Emoji kullan. Maksimum 2200 karakter. Seçenek 1, Seçenek 2 gibi birden fazla alternatif sunma; sadece tek bir açıklama metni yaz.{$contextLine}\n\nMevcut açıklama:\n{$content}\n\nİyileştirilmiş tek versiyonu yaz (sadece açıklamayı, başka bir şey ekleme):";

            case 'hashtags':
                return "Sen bir Instagram hashtag uzmanısın. Aşağıdaki içerik için {$toneLabel} tonda, Türk Instagram kullanıcılarına uygun, keşfedilme şansı yüksek hashtag'ler oluştur. {$langLabel} ve İngilizce mix kullanabilirsin. 20-30 hashtag öner.{$contextLine}\n\nMevcut içerik veya hashtag'ler:\n{$content}\n\nİyileştirilmiş hashtag listesini yaz (sadece hashtag'leri, başka bir şey ekleme, # ile başlayan, boşlukla ayrılmış):";

            case 'prompt':
                return "Sen bir AI görsel üretim uzmanısın. Aşağıdaki görsel oluşturma prompt'unu daha detaylı, daha etkili ve AI modellerinin (Midjourney, DALL-E, Stable Diffusion) daha iyi anlayabileceği şekilde yeniden yaz. {$langLabel} dilinde yaz.{$contextLine}\n\nMevcut prompt:\n{$content}\n\nİyileştirilmiş prompt'u yaz (sadece prompt'u, açıklama ekleme):";

            case 'video_prompt':
                return "Sen bir AI video üretim uzmanısın. Aşağıdaki video oluşturma prompt'unu RunwayML, Pika Labs veya Kling AI için daha detaylı ve etkili hale getir. Kamera hareketi, ışıklandırma, renk paleti, atmosfer gibi detaylar ekle. {$langLabel} dilinde yaz.{$contextLine}\n\nMevcut prompt:\n{$content}\n\nİyileştirilmiş video prompt'unu yaz (sadece prompt'u):";

            default:
                return "Aşağıdaki metni {$toneLabel} tonda, daha etkili ve profesyonel hale getir:\n{$content}";
        }
    }

    private function callAiService(string $service, string $prompt, Request $request): string
    {
        $user = Auth::user();

        if ($service === 'own_key') {
            // Kullanıcının kendi key'ini kullan - önce tercih edilen, sonra rastgele aktif
            $preferredProvider = $request->preferred_provider ?? null;

            $keyRecord = $preferredProvider
                ? $user->aiKeys()->where('provider_name', $preferredProvider)->where('is_active', true)->first()
                : $user->aiKeys()->where('is_active', true)->first();

            if (!$keyRecord) {
                throw new \Exception('Aktif AI anahtarı bulunamadı. Lütfen Ayarlar → AI Anahtarlarım bölümünden ekleyin.');
            }

            return $this->callProvider($keyRecord->provider_name, $keyRecord->api_key, $prompt);
        }

        // Sistem API'si (grok, openai, gemini)
        // Önce o servise ait aktif bir sistem key'i bul
        $provider = AiProvider::with(['apiKeys' => fn($q) => $q->where('is_active', true)])
            ->where('status', true)
            ->whereRaw('LOWER(name) LIKE ?', ["%{$service}%"])
            ->first();

        if ($provider && $provider->apiKeys->isNotEmpty()) {
            $firstKey = $provider->apiKeys->first();
            $apiKey = $firstKey && !empty($firstKey->api_key) ? $firstKey->api_key : null;
            if ($apiKey) {
                return $this->callProvider($service, $apiKey, $prompt);
            }
        }

        // Legacy: doğrudan api_key kolonu
        if ($provider && !empty($provider->api_key)) {
            return $this->callProvider($service, $provider->api_key, $prompt);
        }

        // Settings tablosundan fallback (groq / grok)
        if ($service === 'groq') {
            $groqKey = Setting::where('key', 'groq_api_key')->value('value');
            if ($groqKey) {
                return $this->callProvider('groq', $groqKey, $prompt);
            }
        }
        if ($service === 'grok') {
            $grokKey = Setting::where('key', 'grok_api_key')->value('value');
            if ($grokKey) {
                return $this->callProvider('grok', $grokKey, $prompt);
            }
        }

        throw new \Exception("'{$service}' servisi için aktif API anahtarı bulunamadı. Admin panelinden ekleyin.");
    }

    private function callProvider(string $providerName, string $apiKey, string $prompt): string
    {
        $providerName = strtolower($providerName);

        if (str_contains($providerName, 'groq')) {
            return (new GroqService($apiKey))->generateText($prompt);
        }
        if (str_contains($providerName, 'grok') || str_contains($providerName, 'xai')) {
            return (new GrokService($apiKey))->generateText($prompt);
        }
        if (str_contains($providerName, 'openai') || str_contains($providerName, 'gpt')) {
            return (new OpenAiService($apiKey))->generateText($prompt);
        }
        if (str_contains($providerName, 'gemini') || str_contains($providerName, 'google')) {
            return (new GeminiService($apiKey))->generateText($prompt);
        }
        // Leonardo/Replicate/Pixazo metin üretimi desteklemez; OpenAI formatında dene
        return (new OpenAiService($apiKey))->generateText($prompt);
    }
}

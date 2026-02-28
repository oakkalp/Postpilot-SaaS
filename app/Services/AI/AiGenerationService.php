<?php

namespace App\Services\AI;

use App\Models\AiProvider;
use App\Models\Log;
use App\Models\Setting;
use App\Services\AI\AiProviderInterface;
use Exception;

class AiGenerationService
{
    /**
     * Generate content using available providers and rotating keys.
     *
     * @param string $type 'image' or 'text'
     * @param string $prompt
     * @param \App\Models\User|null $user
     * @param string|null $imagePath Optional local path for multimodal (vision)
     * @return string Result (Image URL or Text)
     * @throws Exception if all providers/keys fail
     */
    public function generate(string $type, string $prompt, array $options = [], $user = null, ?string $imagePath = null)
    {
        // 0. Check Usage Limits
        if ($user) {
            // Metin: Kota dolmuş olsa bile kullanıcının kendi API'si (örn. Leonardo) varsa geçir; metin için sistem API'si (Groq vb.) kullanılacak
            if ($type === 'text' && !$user->canGenerateText()) {
                $hasAnyOwnKey = $user->aiKeys()->where('is_active', true)->exists();
                if (!$hasAnyOwnKey) {
                    throw new Exception("Metin üretme limitiniz doldu. Lütfen paketinizi yükseltin.");
                }
            }
            // Görsel: Kendi API anahtarınız varsa önce onlar kullanılır (paket kotası sayılmaz). Yoksa paket kotası gerekir.
            if ($type === 'image' || $type === 'edit_image') {
                $hasOwnImageKey = $user->aiKeys()->where('is_active', true)->exists();
                if (!$user->canEditImage() && !$hasOwnImageKey) {
                    throw new Exception("Görsel kredi limitiniz doldu. Paketinizi yükseltin veya Ayarlar'dan kendi API anahtarınızı (örn. Gemini, Leonardo) ekleyin.");
                }
            }
        }

        // 0b. Görsel düzenleme: Düzenleme talimatını Groq ile İngilizceye çevir (referans özne modunda prompt zaten İngilizce, atla)
        if ($type === 'edit_image' && !empty(trim($prompt ?? '')) && empty($options['skip_prompt_translate'])) {
            $prompt = $this->translateEditPromptToEnglishWithGroq(trim($prompt), $user);
        }

        // 0c. Görsel üretimi (text-to-image): "X konsepli post" gibi konsept prompt'larını sahne açıklamasına çevir; böylece rastgele insan fotoğrafı yerine konsepte uygun görsel çıkar
        if (($type === 'image' || $type === 'generate_image') && !empty(trim($prompt ?? ''))) {
            $prompt = $this->expandConceptPromptToVisualScene(trim($prompt), $user);
        }

        // 1. Önce kullanıcının kendi AI anahtarları (Gemini, Leonardo vb.) — biri hata verirse diğerine geç (failover). Görsel işlemlerde Gemini (Nano) önce denensin.
        $lastUserKeyError = null;
        if ($user) {
            $keyQuery = $user->aiKeys()->where('is_active', true);
            if ($type === 'image' || $type === 'edit_image') {
                $keyQuery->orderByRaw("CASE WHEN LOWER(provider_name) IN ('gemini','google') THEN 0 ELSE 1 END")->orderBy('provider_name');
            }
            $userKeys = $keyQuery->get();
            foreach ($userKeys as $userKey) {
                $svc = $this->resolveBySlug($userKey->provider_name, $userKey->api_key);
                if (!$svc) {
                    \Illuminate\Support\Facades\Log::warning("UserAiKey atlandı (tanınmayan servis): {$userKey->provider_name}");
                    continue;
                }

                if ($type === 'edit_image') {
                    $imgPath = $options['image_path'] ?? ($options['image_url'] ?? '');
                    if (empty($imgPath)) {
                        \Illuminate\Support\Facades\Log::warning("UserAiKey edit_image: image_path boş, atlandı.");
                        continue;
                    }
                    try {
                        $result = $svc->editImage($imgPath, $prompt, $options);
                        \Illuminate\Support\Facades\Log::info("UserAiKey editImage kullanıldı (paket kotası dışı): {$userKey->provider_name} ({$userKey->label})");
                        return $result;
                    } catch (Exception $e) {
                        $lastUserKeyError = "{$userKey->provider_name}: " . $e->getMessage();
                        \Illuminate\Support\Facades\Log::warning("UserAiKey editImage başarısız ({$userKey->provider_name}), sonraki anahtar denenecek: " . $e->getMessage());
                        continue;
                    }
                }

                if ($type === 'image' || $type === 'generate_image') {
                    try {
                        $result = $svc->generateImage($prompt, $options);
                        \Illuminate\Support\Facades\Log::info("UserAiKey generateImage kullanıldı (paket kotası dışı): {$userKey->provider_name} ({$userKey->label})");
                        return $result;
                    } catch (Exception $e) {
                        $lastUserKeyError = "{$userKey->provider_name}: " . $e->getMessage();
                        \Illuminate\Support\Facades\Log::warning("UserAiKey generateImage başarısız ({$userKey->provider_name}), sonraki anahtar denenecek: " . $e->getMessage());
                        continue;
                    }
                }

                if ($type === 'text') {
                    try {
                        $result = $svc->generateText($prompt, $options, $imagePath);
                        $user->incrementAiUsage('text');
                        \Illuminate\Support\Facades\Log::info("UserAiKey kullanıldı: {$userKey->provider_name} ({$userKey->label})");
                        return $result;
                    } catch (Exception $e) {
                        $lastUserKeyError = "{$userKey->provider_name}: " . $e->getMessage();
                        \Illuminate\Support\Facades\Log::warning("UserAiKey başarısız ({$userKey->provider_name}): " . $e->getMessage());
                        continue;
                    }
                }
            }
        }

        // 2. Görsel için: Kendi API'ler hepsi başarısız olduysa, paket kotası dahilinde admin/sistem API'leri kullanılır. Kota yoksa burada çık.
        if ($user && ($type === 'image' || $type === 'edit_image') && !$user->canEditImage()) {
            throw new Exception("Görsel kredi limitiniz doldu. Paketinizi yükseltin veya Ayarlar'dan kendi API anahtarınızı (Gemini, Leonardo vb.) ekleyin.");
        }

        // 3. Get allowed provider IDs for this user's subscription
        $allowedProviderIds = null;
        if ($user && $user->subscription) {
            $allowedProviderIds = $user->subscription->allowed_ai_providers;
        }

        // Get active providers ordered by priority
        $query = AiProvider::with(['apiKeys' => function ($query) {
                $query->where('is_active', true)->orderBy('last_used_at', 'asc');
            }])
            ->where('status', true);

        // MULTIMODAL (Vision) OPTIMIZATION:
        if ($imagePath && $type === 'text') {
            $query->orderByRaw("(CASE WHEN LOWER(name) LIKE '%gemini%' OR LOWER(name) LIKE '%openai%' THEN 0 ELSE 1 END) ASC");
        }

        // TEXT-TO-IMAGE (prompt ile görsel üretimi): Leonardo, DALL-E, Gemini önce denensin
        if ($type === 'image' || $type === 'generate_image') {
            $query->orderByRaw("(CASE
                WHEN LOWER(name) LIKE '%leonardo%' THEN 0
                WHEN LOWER(name) LIKE '%openai%' OR LOWER(name) LIKE '%dall%' THEN 1
                WHEN LOWER(name) LIKE '%gemini%' OR LOWER(name) LIKE '%google%' THEN 2
                WHEN LOWER(name) LIKE '%midapi%' OR LOWER(name) LIKE '%midjourney%' THEN 3
                ELSE 4
            END) ASC");
        }

        // IMAGE EDITING OPTIMIZATION:
        // Öncelik: 1) MidAPI/Midjourney, 2) Leonardo (stabil img2img), 3) Gemini/OpenAI, 4) Diğerleri
        if ($type === 'edit_image') {
            $query->orderByRaw("(CASE
                WHEN LOWER(name) LIKE '%midapi%' OR LOWER(name) LIKE '%midjourney%' THEN 0
                WHEN LOWER(name) LIKE '%leonardo%' THEN 1
                WHEN LOWER(name) LIKE '%gemini%' OR LOWER(name) LIKE '%google%' THEN 2
                WHEN LOWER(name) LIKE '%openai%' OR LOWER(name) LIKE '%dall%' THEN 3
                ELSE 4
            END) ASC");
        }
            
        // If user has restricted providers, filter them
        if ($allowedProviderIds && is_array($allowedProviderIds) && count($allowedProviderIds) > 0) {
            $query->whereIn('id', $allowedProviderIds);
        }

        $providers = $query->orderBy('priority', 'asc')->get();

        if ($providers->isEmpty()) {
            throw new Exception("Geçerli paketinizde aktif AI sağlayıcısı bulunamadı.");
        }

        foreach ($providers as $providerModel) {
            // Check if provider has specific keys in ai_api_keys table
            $keys = $providerModel->apiKeys;

            // If no keys in new table, check legacy column or skip
            if ($keys->isEmpty()) {
                 if (!empty($providerModel->api_key)) {
                     // Wrap legacy key in a pseudo-object
                     $legacyKey = new \stdClass();
                     $legacyKey->api_key = $providerModel->api_key;
                     $legacyKey->id = null; 
                     $keys = collect([$legacyKey]);
                 } else {
                     Log::create([
                        'type' => 'warning',
                        'message' => "Provider {$providerModel->name} has no API keys configured.",
                    ]);
                    continue;
                 }
            }

            // Try each key for this provider
            foreach ($keys as $apiKeyModel) {
                try {
                    $service = $this->resolveProviderService($providerModel, $apiKeyModel->api_key);
                    
                    $result = match ($type) {
                        'image', 'generate_image' => $service->generateImage($prompt),
                        'text' => $service->generateText($prompt, $options, $imagePath),
                        'edit_image' => $service->editImage($options['image_path'] ?? '', $prompt, $options),
                        default => throw new Exception("Invalid generation type: $type"),
                    };

                    // Log success
                    Log::create([
                        'type' => 'ai_generation',
                        'message' => "Successfully generated $type using {$providerModel->name} (Key ID: " . ($apiKeyModel->id ?? 'legacy') . ")",
                        'context' => ['provider_id' => $providerModel->id, 'prompt' => $prompt]
                    ]);

                    // Update last_used_at if it's a real model
                    if ($apiKeyModel instanceof \App\Models\AiApiKey) {
                        $apiKeyModel->update(['last_used_at' => now()]);
                    }

                    // Increment User Usage
                    if ($user) {
                        $user->incrementAiUsage($type === 'text' ? 'text' : 'image');
                    }

                    return $result;

                } catch (Exception $e) {
                    // Log failure for this specific key
                    Log::create([
                        'type' => 'error',
                        'message' => "Provider {$providerModel->name} (Key ID: " . ($apiKeyModel->id ?? 'legacy') . ") failed: " . $e->getMessage(),
                    ]);
                    
                    // Failover logic: continue to next key or next provider
                    continue;
                }
            }
        }

        // Son çare: Pollinations.ai (ücretsiz, API key gerektirmez)
        if (in_array($type, ['image', 'generate_image', 'edit_image'])) {
            try {
                $pollinations = new \App\Services\AI\PollinationsService();
                if ($type === 'edit_image') {
                    $result = $pollinations->editImage($options['image_path'] ?? '', $prompt, $options);
                } else {
                    $result = $pollinations->generateImage($prompt);
                }
                Log::info("Pollinations fallback kullanıldı");
                if ($user) {
                    $user->incrementAiUsage('image');
                }
                return $result;
            } catch (\Throwable $e) {
                Log::warning("Pollinations fallback da başarısız: " . $e->getMessage());
            }
        }

        // Metin üretimi: Admin paneldeki Groq/Grok anahtarlarını son çare olarak dene (İçerik AI ile aynı kaynak)
        if ($type === 'text') {
            $groqKey = Setting::where('key', 'groq_api_key')->value('value');
            if (!empty(trim($groqKey ?? ''))) {
                try {
                    $svc = new GroqService($groqKey);
                    $result = $svc->generateText($prompt, $options, $imagePath);
                    \Illuminate\Support\Facades\Log::info("AiGenerationService text fallback: Groq (Settings) kullanıldı.");
                    if ($user) {
                        $user->incrementAiUsage('text');
                    }
                    return $result;
                } catch (\Throwable $e) {
                    Log::warning("Groq (Settings) text fallback başarısız: " . $e->getMessage());
                }
            }
            $grokKey = Setting::where('key', 'grok_api_key')->value('value');
            if (!empty(trim($grokKey ?? ''))) {
                try {
                    $svc = new GrokService($grokKey);
                    $result = $svc->generateText($prompt, $options, $imagePath);
                    \Illuminate\Support\Facades\Log::info("AiGenerationService text fallback: Grok (Settings) kullanıldı.");
                    if ($user) {
                        $user->incrementAiUsage('text');
                    }
                    return $result;
                } catch (\Throwable $e) {
                    Log::warning("Grok (Settings) text fallback başarısız: " . $e->getMessage());
                }
            }
        }

        if (in_array($type, ['image', 'generate_image', 'edit_image'])) {
            $detail = $lastUserKeyError ?? '';
            $msg   = "Görsel oluşturulamadı. Kendi API'leriniz ve sistem servisleri denendi.";
            if ($detail) {
                $msg .= " Son hata: " . $detail . ".";
            }
            $msg .= " API anahtarlarınızı (Ayarlar → AI Anahtarlarım) ve kredi limitinizi kontrol edin. Kredi limitiniz dolduysa paketinizi yükseltin.";
            throw new Exception($msg);
        }
        throw new Exception("Tüm AI servisleri şu anda yoğun veya yanıt vermiyor. Lütfen biraz sonra tekrar deneyin. Yönetici: Sistem Ayarları → İçerik AI bölümünden Groq/Grok veya AI Sağlayıcılar’dan OpenAI/Gemini anahtarlarını kontrol edin.");
    }

    /**
     * Generate SEO optimized Instagram caption and hashtags.
     */
    public function generateCaption(string $postContext, $user = null, ?string $imagePath = null): array
    {
        $businessName = $user->business_name ?? 'Değerli İşletmemiz';
        $businessDesc = $user->business_description ?? 'Hizmet veren bir işletme';

        $prompt = "Sen uzman bir sosyal medya yöneticisisin. Sana gönderilen görseli (eğer varsa) ve konuyu analiz ederek TEK BİR Instagram açıklaması hazırla.\n\n"
                . "İşletme Adı: {$businessName}\n"
                . "İşletme Özeti: {$businessDesc}\n"
                . "Gönderi Konusu: {$postContext}\n\n"
                . "TALİMATLAR:\n"
                . "1. Sadece TEK BİR açıklama ve TEK BİR hashtag seti üret. Asla 'Seçenek 1', 'Seçenek 2' veya birden fazla alternatif yazma.\n"
                . "2. Görseldeki sahneye/konuya uyumlu, tek bir tema ve ton kullan. Görselde cami/dua teması varsa açıklama da ona uygun olsun; kahve/doğa varsa ona uygun.\n"
                . "3. Merak uyandırıcı, kısa veya orta uzunlukta tek bir metin yaz. 5-10 hashtag ekle.\n"
                . "4. Cevabında asla '[buraya gelecek]', köşeli parantez veya birden fazla seçenek kullanma.\n\n"
                . "Tam olarak şu formatta yanıt ver (başka bir şey ekleme):\n"
                . "Açıklama: [tek açıklama metni]\n"
                . "Hashtagler: #etiket1 #etiket2 #etiket3";

        try {
            // When an image is provided, we SHOULD prioritize Vision-capable providers (Gemini, OpenAI)
            // even if Grok has higher overall priority, because Grok currently lacks vision in this setup.
            
            $text = $this->generate('text', $prompt, [], $user, $imagePath);
            
            // Basic parsing
            $caption = '';
            $hashtags = '';
            
            // Clean the response from common AI prefixes
            $text = str_replace(['Açıklama:', 'Hashtagler:', 'Hashtags:', 'Açıklama :'], '|||', $text);
            $parts = explode('|||', $text);
            
            if (count($parts) >= 2) {
                $caption = trim($parts[1]);
                $hashtags = isset($parts[2]) ? trim($parts[2]) : '';
            } else {
                $caption = trim($parts[0]);
            }

            // Thoroughly clean placeholders
            $caption = trim(str_replace(['[buraya açıklama gelecek]', 'Gerçek açıklama metni buraya'], '', $caption));
            $hashtags = trim(str_replace(['[buraya aralarda boşluk olan hashtagler gelecek]', '#etiket1 #etiket2 #etiket3'], '', $hashtags));

            // Fallback if results are too short
            if (strlen($caption) < 10) $caption = $postContext;
            if (!$hashtags) $hashtags = "#insta #business #ai";
            
            return [
                'caption' => $caption,
                'hashtags' => $hashtags
            ];
            
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error("Caption Generation Failed (Multimodal): " . $e->getMessage());
            
            // Fallback: Try a simpler text-only generation if multimodal failed
            try {
                $simpleText = $this->generate('text', "Şuna benzer bir Instagram açıklaması yaz: " . $postContext, [], $user);
                return [
                    'caption' => trim(str_replace(['Açıklama:', 'Caption:'], '', $simpleText)),
                    'hashtags' => '#insta #business #socialmedia'
                ];
            } catch (Exception $e2) {
                return [
                    'caption' => $postContext,
                    'hashtags' => '#instagram #business #seo'
                ];
            }
        }
    }

    /**
     * Türkçe veya başka dilden metni İngilizceye çevirir (örn. referans özne senaryosu).
     * Groq kullanır; başarısızsa orijinal metni döner.
     */
    public function translateToEnglish(string $text, $user = null): string
    {
        $text = trim($text);
        if ($text === '') {
            return $text;
        }
        $groqKey = null;
        if ($user) {
            $groqKeyRecord = $user->aiKeys()->where('is_active', true)->get()->first(function ($k) {
                return str_contains(strtolower($k->provider_name ?? ''), 'groq');
            });
            if ($groqKeyRecord && !empty(trim($groqKeyRecord->api_key ?? ''))) {
                $groqKey = trim($groqKeyRecord->api_key);
            }
        }
        if (!$groqKey) {
            $groqKey = trim(Setting::where('key', 'groq_api_key')->value('value') ?? '');
        }
        if (empty($groqKey)) {
            \Illuminate\Support\Facades\Log::debug("Groq çeviri atlandı: API anahtarı yok.");
            return $text;
        }
        try {
            $translationPrompt = "Translate the following text to English. It is a short scene/scenario description for an AI image generator (e.g. 'running', 'at the beach at sunset', 'as an astronaut'). Output ONLY the English translation, no explanation or quotes.";
            $groq = new GroqService($groqKey);
            $translated = $groq->generateText($translationPrompt . "\n\nText: " . $text, [], null);
            $translated = trim($translated, " \t\n\r\"'");
            if ($translated !== '' && strlen($translated) < 2000) {
                return $translated;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Groq senaryo çevirisi başarısız, orijinal kullanılıyor: " . $e->getMessage());
        }
        return $text;
    }

    /**
     * Görsel düzenleme talimatını Groq ile İngilizceye çevirir ve iyileştirir.
     * Önce kullanıcının Groq anahtarı, yoksa sistem (Setting) groq_api_key kullanılır. Başarısızsa orijinal prompt döner.
     */
    protected function translateEditPromptToEnglishWithGroq(string $prompt, $user = null): string
    {
        $groqKey = null;
        if ($user) {
            $groqKeyRecord = $user->aiKeys()->where('is_active', true)->get()->first(function ($k) {
                return str_contains(strtolower($k->provider_name ?? ''), 'groq');
            });
            if ($groqKeyRecord && !empty(trim($groqKeyRecord->api_key ?? ''))) {
                $groqKey = trim($groqKeyRecord->api_key);
            }
        }
        if (!$groqKey) {
            $groqKey = trim(Setting::where('key', 'groq_api_key')->value('value') ?? '');
        }
        if (empty($groqKey)) {
            \Illuminate\Support\Facades\Log::debug("Groq çeviri atlandı: API anahtarı yok.");
            return $prompt;
        }
        try {
            $translationPrompt = "You are a translator for an AI image editor. The goal is to KEEP the main subject (dog, person, product) and ONLY change the background or add/modify minor details. Rules:\n"
                . "1. Translate to English. Fix typos. Output ONLY the edit instruction.\n"
                . "2. The instruction MUST start with 'Keep the main subject as it is and...' \n"
                . "3. If user wants to change background: 'Keep the main subject as it is and replace the entire background with [X].'\n"
                . "4. NEVER suggest changing the main animal or person.\n\nUser instruction: " . $prompt;
            $groq = new GroqService($groqKey);
            $translated = $groq->generateText($translationPrompt, [], null);
            $translated = trim($translated);
            if ($translated !== '' && strlen($translated) < 2000) {
                \Illuminate\Support\Facades\Log::info("Edit prompt Groq ile İngilizceye çevrildi: " . substr($translated, 0, 80));
                return $translated;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Groq prompt çevirisi başarısız, orijinal kullanılıyor: " . $e->getMessage());
        }
        return $prompt;
    }

    /**
     * "Hayırlı Cumalar konsepli post" gibi konsept prompt'unu, görsel üretici için sahne açıklamasına çevirir.
     * Böylece rastgele insan fotoğrafı yerine konsepte uygun (atmosfer, sembol, manzara) görsel üretilir.
     */
    protected function expandConceptPromptToVisualScene(string $prompt, $user = null): string
    {
        $groqKey = null;
        if ($user) {
            $groqKeyRecord = $user->aiKeys()->where('is_active', true)->get()->first(function ($k) {
                return str_contains(strtolower($k->provider_name ?? ''), 'groq');
            });
            if ($groqKeyRecord && !empty(trim($groqKeyRecord->api_key ?? ''))) {
                $groqKey = trim($groqKeyRecord->api_key);
            }
        }
        if (!$groqKey) {
            $groqKey = trim(Setting::where('key', 'groq_api_key')->value('value') ?? '');
        }
        if (empty($groqKey)) {
            return $prompt;
        }
        try {
            $systemPrompt = "You convert an Instagram post concept into a single, clear IMAGE DESCRIPTION for an AI image generator (e.g. Leonardo, DALL-E). "
                . "Rules: 1) Describe only the VISUAL: scene, mood, colors, style, lighting. 2) The image MUST match the theme of the caption/concept. "
                . "3) If the concept is religious or spiritual (e.g. Hayırlı Cumalar, Cuma, mosque, dua, Ramadan, Eid, mübarek, Blessed Friday), you MUST include appropriate visual symbols: mosque or minaret silhouette, prayer beads, Islamic geometric patterns or calligraphy, soft golden or warm light, peaceful spiritual atmosphere. Do NOT describe a generic breakfast table, coffee cups, flowers on a table, or random interior—those do not match a Hayırlı Cumalar / religious post. "
                . "4) Avoid a random portrait or generic person unless the concept explicitly asks for a person. 5) No text, no logos in the image. 6) Output in English, 1-2 sentences, no explanation.";
            $userPrompt = "Concept: " . $prompt;
            $groq = new GroqService($groqKey);
            $result = $groq->generateText($systemPrompt . "\n\n" . $userPrompt, [], null);
            $result = trim($result);
            if ($result !== '' && strlen($result) < 1500) {
                \Illuminate\Support\Facades\Log::info("Concept prompt expanded to visual scene: " . substr($result, 0, 100));
                return $result;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::debug("expandConceptPromptToVisualScene failed: " . $e->getMessage());
        }
        return $prompt;
    }

    protected function resolveBySlug(string $slug, string $apiKey): ?AiProviderInterface
    {
        $slug = strtolower($slug);
        if (str_contains($slug, 'openai') || str_contains($slug, 'gpt') || str_contains($slug, 'dall'))
            return new OpenAiService($apiKey);
        if (str_contains($slug, 'gemini') || str_contains($slug, 'google'))
            return new GeminiService($apiKey);
        if (str_contains($slug, 'groq'))
            return new GroqService($apiKey);
        if (str_contains($slug, 'grok') || str_contains($slug, 'xai'))
            return new GrokService($apiKey);
        if (str_contains($slug, 'midjourney') || str_contains($slug, 'midapi') || str_contains($slug, 'mid'))
            return new MidApiService($apiKey);
        if (str_contains($slug, 'leonardo'))
            return new LeonardoService($apiKey);
        if (str_contains($slug, 'replicate'))
            return new ReplicateService($apiKey);
        if (str_contains($slug, 'pixazo'))
            return new PixazoService($apiKey);
        return null;
    }

    protected function resolveProviderService(AiProvider $provider, string $apiKey)
    {
        // Normalize name for matching
        $name = strtolower($provider->name);

        if (str_contains($name, 'midjourney') || str_contains($name, 'midapi') || str_contains($name, 'mid')) {
            return new MidApiService($apiKey);
        }

        if (str_contains($name, 'openai') || str_contains($name, 'dall-e')) {
            return new OpenAiService($apiKey);
        }

        if (str_contains($name, 'gemini') || str_contains($name, 'google')) {
            return new GeminiService($apiKey);
        }

        if (str_contains($name, 'anthropic') || str_contains($name, 'claude')) {
             return new GeminiService($apiKey); // Placeholder
        }

        if (str_contains($name, 'stability') || str_contains($name, 'stable diffusion')) {
            return new OpenAiService($apiKey); // Placeholder
        }

        if (str_contains($name, 'groq')) {
            return new GroqService($apiKey);
        }

        if (str_contains($name, 'grok') || str_contains($name, 'xai')) {
            return new GrokService($apiKey);
        }

        if (str_contains($name, 'leonardo')) {
            return new LeonardoService($apiKey);
        }

        if (str_contains($name, 'replicate')) {
            return new ReplicateService($apiKey);
        }

        if (str_contains($name, 'pixazo')) {
            return new PixazoService($apiKey);
        }

        // For others, fallback
        return new OpenAiService($apiKey); // Global Placeholder for now
    }
}

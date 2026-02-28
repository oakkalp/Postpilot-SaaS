<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\AiProvider;
use App\Services\AI\AiGenerationService;
use App\Services\Image\ImageManipulationService;
use App\Services\Instagram\InstagramService;
use App\Services\Instagram\InstagramPrivateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    /**
     * Try to obtain the VPS/OS timezone or offset string.
     * Returns either a timezone name (e.g. "Europe/Istanbul") or an offset like "+03:00".
     */
    private function getRawSystemTz()
    {
        try {
            if (stripos(PHP_OS, 'WIN') === 0) {
                $out = trim(shell_exec('powershell -NoProfile -Command "Get-Date -Format o" 2>&1'));
                if ($out) {
                    try {
                        $dt = new \DateTime($out);
                        // Return a timezone name if possible, otherwise the offset
                        $tz = $dt->getTimezone()->getName();
                        return $tz ?: $dt->format('P');
                    } catch (\Throwable $e) {
                        // fallthrough
                    }
                }
            }
        } catch (\Throwable $e) {
            // ignore and fallback
        }
        return date_default_timezone_get();
    }

    protected $aiService;
    protected $imageService;
    protected $instagramService;
    protected $instagramPrivateService;

    public function __construct(
        AiGenerationService $aiService,
        ImageManipulationService $imageService,
        InstagramService $instagramService,
        InstagramPrivateService $instagramPrivateService
    ) {
        $this->middleware('auth');
        $this->aiService               = $aiService;
        $this->imageService            = $imageService;
        $this->instagramService        = $instagramService;
        $this->instagramPrivateService = $instagramPrivateService;
    }

    public function index(Request $request)
    {
        $query = Auth::user()->posts()->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate(12)->withQueryString();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
            'image' => 'nullable|mimes:jpeg,png,jpg,webp|max:10240',
            'style' => 'nullable|string',
        ]);

        try {
            $user = Auth::user();

            // Önce kullanıcının kendi API'leri (Leonardo vb.), hepsi başarısızsa paket kredisi varsa sistem API'leri kullanılır (edit_image ile aynı mantık)
            $imageUrl = $this->aiService->generate('image', $request->prompt, [], $user);
            $imageContent = file_get_contents($imageUrl);
            $filename = 'posts/' . uniqid() . '.jpg';
            Storage::disk('public')->put($filename, $imageContent);
            $localImagePath = Storage::disk('public')->path($filename);

            if ($user->logo_path) {
                $logoPath = Storage::disk('public')->path($user->logo_path);
                if (file_exists($logoPath)) {
                    $this->imageService->applyLogo($localImagePath, $logoPath);
                }
            }

            // Tek sahne: Görsele uyumlu tek bir açıklama + hashtag seti (birden fazla seçenek üretilmez)
            $aiContent = $this->aiService->generateCaption($request->prompt, $user, $localImagePath);
            $caption  = $aiContent['caption'];
            $hashtags = $aiContent['hashtags'];

            $post = Post::create([
                'user_id' => $user->id,
                'original_image' => $filename,
                'ai_generated_image' => $filename,
                'caption' => $caption,
                'hashtags' => $hashtags,
                'status' => 'draft',
                'type' => 'post'
            ]);

            return redirect()->route('posts.index')->with('success', 'Post generated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Generation failed: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        return view('posts.show', compact('post'));
    }

    /**
     * API endpoint returning JSON for a post (used by modal).
     */
    public function api(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $imgUrl = null;
        if ($post->ai_generated_image) $imgUrl = asset('storage/' . $post->ai_generated_image);
        elseif ($post->original_image) $imgUrl = asset('storage/' . $post->original_image);

        return response()->json([
            'id' => $post->id,
            'caption' => $post->caption,
            'hashtags' => $post->hashtags,
            'scheduled_date' => $post->scheduled_date ? $post->scheduled_date->format('Y-m-d H:i:s') : null,
            'scheduled_date_local' => $post->scheduled_date ? $post->scheduled_date->timezone(date_default_timezone_get())->format('Y-m-d H:i') : null,
            'type' => $post->type,
            'post_sub_type' => $post->post_sub_type,
            'status' => $post->status,
            'imageUrl' => $imgUrl,
        ]);
    }

    public function createAdvanced()
    {
        $activeProviders = AiProvider::where('status', true)->get();
        return view('posts.create_advanced', compact('activeProviders'));
    }

    public function bulkCreate()
    {
        return view('posts.bulk_create');
    }

    public function bulkStore(Request $request)
    {
        set_time_limit(300); // 5 minutes for bulk operations

        $request->validate([
            'images'         => 'required|array|max:20',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'global_prompt'  => 'nullable|string|max:1000',
            'post_type'      => 'nullable|in:post,story',
            'publish_mode'   => 'nullable|in:draft,now',
        ]);

        $user = Auth::user();
        $globalPrompt = $request->input('global_prompt', '');
        $postType = $request->input('post_type', 'post');
        $publishMode = $request->input('publish_mode', 'draft');
        $applyLogo = $request->boolean('apply_logo');
        $prompts = $request->input('prompts', []);
        $generatedPosts = [];

        foreach ($request->file('images') as $index => $file) {
            try {
                // Combine global + individual prompt
                $individualPrompt = $prompts[$index] ?? '';
                $finalPrompt = trim($globalPrompt . " " . $individualPrompt);
                if (empty($finalPrompt)) $finalPrompt = "Profesyonel bir paylaşım oluştur";

                $originalPath = $file->store('uploads/originals', 'public');
                $localOriginalPath = Storage::disk('public')->path($originalPath);
                $editedFilename = 'posts/edited_' . uniqid() . '.jpg';
                $editedLocalPath = Storage::disk('public')->path($editedFilename);
                
                $aiSuccess = false;
                $aiTaskId = null;
                $aiError = null;
                $remoteImageUrl = null;

                // 1. AI Image Edit Task
                try {
                    $publicImageUrl = url('storage/' . $originalPath);
                    $result = $this->aiService->generate('edit_image', $finalPrompt, [
                        'image_path' => $localOriginalPath,
                        'image_url'  => $publicImageUrl,
                    ], $user);

                    if (str_starts_with($result, 'midapi_task::')) {
                        $aiTaskId = substr($result, strlen('midapi_task::'));
                    } else {
                        try {
                            $dlResponse = \Illuminate\Support\Facades\Http::timeout(30)->get($result);
                            if ($dlResponse->successful()) {
                                Storage::disk('public')->put($editedFilename, $dlResponse->body());
                                $aiSuccess = true;
                            } else {
                                $aiError = "Görsel indirme başarısız (HTTP " . $dlResponse->status() . ")";
                            }
                        } catch (\Exception $dlEx) {
                            $msg = $dlEx->getMessage();
                            if ((str_contains($msg, 'cURL error 28') || str_contains($msg, 'Could not connect')) && filter_var($result, FILTER_VALIDATE_URL)) {
                                $remoteImageUrl = $result;
                                $aiSuccess = true;
                            } else {
                                $aiError = $msg;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $aiError = $e->getMessage();
                    Log::warning("Bulk item AI edit failed: " . $e->getMessage());
                }

                // 2. AI Caption (always try multimodal)
                $aiContent = $this->aiService->generateCaption($finalPrompt, $user, $localOriginalPath);

                // 3. GD Fallback if not sync success and no remote URL
                if (!$aiSuccess && !$aiTaskId && !$remoteImageUrl) {
                    $this->applyGdFallback($localOriginalPath, $editedLocalPath, $finalPrompt);
                }

                // 4. Apply Logo if sync success (local file)
                if ($aiSuccess && !$remoteImageUrl && $applyLogo && $user->logo_path) {
                    $logoPath = Storage::disk('public')->path($user->logo_path);
                    if (file_exists($logoPath)) {
                        $this->imageService->applyLogo($editedLocalPath, $logoPath);
                    }
                }

                $postData = [
                    'user_id'            => $user->id,
                    'original_image'     => $originalPath,
                    'ai_generated_image' => $editedFilename,
                    'caption'            => $aiContent['caption'],
                    'hashtags'           => $aiContent['hashtags'],
                    'status'             => ($publishMode === 'now') ? 'approved' : 'draft',
                    'type'               => $postType,
                    'ai_task_id'         => $aiTaskId,
                    'ai_task_status'     => $aiTaskId ? 'pending' : ($aiSuccess ? 'completed' : 'failed'),
                    'ai_error'           => $aiError,
                    'ai_used_fallback'   => !$aiSuccess && !$aiTaskId && !($remoteImageUrl ?? null),
                ];
                if (Schema::hasColumn('posts', 'ai_generated_image_url')) {
                    $postData['ai_generated_image_url'] = $remoteImageUrl ?? null;
                }
                $post = Post::create($postData);

                $generatedPosts[] = $post->id;

            } catch (\Exception $e) {
                Log::error("Bulk Factory Item Failed: " . $e->getMessage());
            }
        }

        $postIds = implode(',', $generatedPosts);
        return redirect()->route('posts.preview', ['ids' => $postIds])
            ->with('success', count($generatedPosts) . ' içerik fabrika kuyruğuna girdi!');
    }

    public function storeAdvanced(Request $request)
    {
        $request->validate([
            'prompt'               => 'required|string|max:1000',
            'images'               => 'required',
            'images.*'             => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'use_reference_subject' => 'nullable|boolean',
            'post_type'            => 'nullable|in:post,story',
            'publish_mode'         => 'nullable|in:draft,now,schedule',
            'scheduled_date'       => 'nullable|date|after:now',
        ]);

        $user = Auth::user();
        $generatedPosts = [];
        $errors = [];

        if (!$request->hasFile('images')) {
            return back()->with('error', 'Görsel yüklenmedi.')->withInput();
        }

        $postType    = $request->input('post_type', 'post');
        $publishMode = $request->input('publish_mode', 'draft');
        $applyLogo   = $request->boolean('apply_logo');
        $useRefSubject = $request->boolean('use_reference_subject');

        $files = $request->file('images');
        if ($useRefSubject && count($files) > 1) {
            $files = [array_values($files)[0]];
        }

        foreach ($files as $file) {
            try {
                // 1. Save original upload
                $originalPath = $file->store('uploads/originals', 'public');
                $localOriginalPath = Storage::disk('public')->path($originalPath);

                // 2. Try AI edit
                $editedFilename  = 'posts/edited_' . uniqid() . '.jpg';
                $editedLocalPath = Storage::disk('public')->path($editedFilename);

                    $aiSuccess = false;
                    $aiTaskId  = null;
                    $aiError   = null;
                    $remoteImageUrl = null;
                    $caption   = '';
                    $hashtags  = '';

                    try {
                        // Generate Image (referans özne modunda: senaryoyu Türkçe→İngilizce çevir, özneyi aynı senaryoda oluştur)
                        $publicImageUrl = url('storage/' . $originalPath);
                        $editPrompt = $request->prompt;
                        if ($useRefSubject) {
                            $scenarioEn = $this->aiService->translateToEnglish($request->prompt, $user);
                            $editPrompt = $this->buildReferenceSubjectPromptForAdvanced($scenarioEn);
                        }
                        $result = $this->aiService->generate('edit_image', $editPrompt, [
                            'image_path' => $localOriginalPath,
                            'image_url'  => $publicImageUrl,
                            'skip_prompt_translate' => $useRefSubject,
                        ], $user);

                        // Generate Caption & Hashtags (orijinal kullanıcı prompt'u ile)
                        $aiContent = $this->aiService->generateCaption($request->prompt, $user, $localOriginalPath);
                        $caption  = $aiContent['caption'];
                        $hashtags = $aiContent['hashtags'];

                    if (str_starts_with($result, 'midapi_task::')) {
                        $aiTaskId = substr($result, strlen('midapi_task::'));
                        Log::info("MidAPI task submitted: $aiTaskId — GD placeholder applied");
                    } else {
                        $remoteImageUrl = null;
                        try {
                            $dlResponse = \Illuminate\Support\Facades\Http::timeout(30)->get($result);
                            if ($dlResponse->successful()) {
                                Storage::disk('public')->put($editedFilename, $dlResponse->body());
                                $aiSuccess = true;
                            } else {
                                $aiError = "Görsel indirme başarısız (HTTP " . $dlResponse->status() . ")";
                            }
                        } catch (\Exception $e) {
                            $msg = $e->getMessage();
                            $isConnectionError = str_contains($msg, 'cURL error 28') || str_contains($msg, 'Could not connect') || str_contains($msg, 'Connection timed out');
                            if ($isConnectionError && filter_var($result, FILTER_VALIDATE_URL)) {
                                $remoteImageUrl = $result;
                                $aiError = null;
                                $aiSuccess = true; // Önizleme uzak URL ile gösterilecek
                                Log::info("AI image download skipped (server cannot reach CDN), storing remote URL for preview: " . substr($result, 0, 60) . "...");
                            } else {
                                $aiError = "Görsel indirme hatası: " . $msg;
                            }
                            Log::warning("Immediate download failed: " . $msg);
                        }
                    }
                } catch (\Exception $e) {
                    $aiError  = $e->getMessage();
                    $errors[] = "AI Hatası: " . $e->getMessage();
                    Log::warning("AI edit failed, using GD fallback: " . $e->getMessage());
                    $caption  = $request->prompt;
                    $hashtags = "#insta #ai";
                }

                $remoteImageUrl = $remoteImageUrl ?? null;

                // 3. GD Fallback — apply only if we don't have a remote URL and didn't get a sync result
                if (!$aiSuccess && !$remoteImageUrl) {
                    $this->applyGdFallback($localOriginalPath, $editedLocalPath, $request->prompt);
                }

                // 4. Apply Logo if requested and image already edited synchronously (local file exists)
                if ($aiSuccess && $applyLogo && $user->logo_path && !$remoteImageUrl) {
                    $logoPath = Storage::disk('public')->path($user->logo_path);
                    if (file_exists($logoPath)) {
                        try {
                            $this->imageService->applyLogo($editedLocalPath, $logoPath, 'bottom-right');
                        } catch (\Exception $e) {
                            Log::warning("Logo overlay failed: " . $e->getMessage());
                        }
                    }
                }

                // 5. Determine status
                $status = 'draft';
                $scheduledDate = null;
                if ($publishMode === 'now') {
                    $status = 'approved';
                } elseif ($publishMode === 'schedule' && $request->filled('scheduled_date')) {
                    $status = 'scheduled';
                    try {
                        $serverTz = $this->getRawSystemTz();
                        $sd = \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $request->scheduled_date, $serverTz);
                        $scheduledDate = $sd->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s');
                    } catch (\Throwable $e) {
                        $scheduledDate = $request->scheduled_date;
                    }
                }

                // 6. Save post (ai_generated_image_url: sunucu CDN'e bağlanamadığında önizleme bu URL ile gösterilir)
                $postData = [
                    'user_id'            => $user->id,
                    'original_image'     => $originalPath,
                    'ai_generated_image' => $editedFilename,
                    'caption'            => $caption,
                    'hashtags'           => $hashtags,
                    'scheduled_date'     => $scheduledDate,
                    'type'               => $postType,
                    'status'             => $status,
                    'ai_task_id'         => $aiTaskId,
                    'ai_task_status'     => $aiTaskId ? 'pending' : ($aiSuccess ? 'completed' : 'failed'),
                    'ai_error'           => $aiError,
                    'ai_used_fallback'   => !$aiSuccess && !$aiTaskId && !$remoteImageUrl,
                ];
                if (Schema::hasColumn('posts', 'ai_generated_image_url')) {
                    $postData['ai_generated_image_url'] = $remoteImageUrl;
                }
                $post = Post::create($postData);

                $generatedPosts[] = $post->id;

            } catch (\Exception $e) {
                $errors[] = $e->getMessage();
                Log::error("storeAdvanced error: " . $e->getMessage());
            }
        }

        if (empty($generatedPosts)) {
            return back()->with('error', 'Tüm görseller işlenemedi: ' . implode(', ', $errors))->withInput();
        }

        $postIds = implode(',', $generatedPosts);
        return redirect()->route('posts.preview', ['ids' => $postIds])
            ->with('success', count($generatedPosts) . ' görsel işlendi!');
    }

    /**
     * Gelişmiş sayfa referans özne modu: görseldeki özneyi incele, aynı özneyi kullanıcının yazdığı senaryoda oluştur.
     * Modelin sadece arka plan değiştirmesini engellemek için güçlü talimat: yeni poz, yeni açı, yeni kompozisyon zorunlu.
     */
    protected function buildReferenceSubjectPromptForAdvanced(string $userScenarioPrompt): string
    {
        $scenario = trim($userScenarioPrompt);
        return "TASK: Use this image ONLY as a REFERENCE to identify the SUBJECT (dog, person, pet, object). "
            . "Then generate a COMPLETELY NEW photograph: the SAME subject (clearly recognizable) but REIMAGINED in this scenario: \"{$scenario}\". "
            . "CRITICAL: The subject must be in a NEW POSE, NEW BODY POSITION, NEW CAMERA ANGLE, and NEW ENVIRONMENT — as if you took a brand new photo of this subject in that situation. "
            . "FORBIDDEN: Do NOT keep the exact same pose/crop and only replace the background. That is wrong. "
            . "REQUIRED: The subject must be actively in the scenario (e.g. if scenario is 'running', the subject must be shown running; if 'lying down', actually lying down; if 'golden hour at beach', a new shot of the subject at the beach in golden hour). "
            . "Output one cohesive, professional, Instagram-worthy, high-quality 4K photograph.";
    }

    /**
     * GD Fallback: copy image and add a text overlay with the prompt.
     * If GD extension is not loaded, just copies the file.
     */
    protected function applyGdFallback(string $sourcePath, string $destPath, string $prompt): void
    {
        // Ensure destination directory exists
        $destDir = dirname($destPath);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        // If GD is not available, just copy the file
        if (!extension_loaded('gd')) {
            copy($sourcePath, $destPath);
            return;
        }

        // Detect image type
        $info = @\getimagesize($sourcePath);
        $mime = $info ? $info['mime'] : 'image/jpeg';

        $src = null;
        switch ($mime) {
            case 'image/png':
                $src = \imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                $src = function_exists('\\imagecreatefromwebp') ? \imagecreatefromwebp($sourcePath) : null;
                break;
            default:
                $src = \imagecreatefromjpeg($sourcePath);
        }

        if (!$src) {
            copy($sourcePath, $destPath);
            return;
        }

        $w = \imagesx($src);
        $h = \imagesy($src);

        // Draw semi-transparent dark bar at bottom
        $overlay = \imagecreatetruecolor($w, 60);
        $black   = \imagecolorallocatealpha($overlay, 0, 0, 0, 60);
        \imagefill($overlay, 0, 0, $black);
        \imagecopymerge($src, $overlay, 0, $h - 60, 0, 0, $w, 60, 60);
        \imagedestroy($overlay);

        // Add prompt text
        $white = \imagecolorallocate($src, 255, 255, 255);
        $text  = mb_substr($prompt, 0, 60) . (mb_strlen($prompt) > 60 ? '...' : '');
        \imagestring($src, 4, 10, $h - 45, $text, $white);

        // Create a dark semi-transparent overlay to make it look distinct from original
        $overlay = \imagecreatetruecolor($w, $h);
        $black = \imagecolorallocate($overlay, 0, 0, 0);
        \imagefill($overlay, 0, 0, $black);
        \imagecopymerge($src, $overlay, 0, 0, 0, 0, $w, $h, 20); // 20% dark overlay

        // Add prominent watermark
        $yellow = \imagecolorallocate($src, 255, 220, 0);
        $font = 5; // Larger font
        \imagestring($src, $font, 20, $h / 2, 'YAPAY ZEKA ISLEMI DEVAM EDIYOR...', $yellow);
        \imagestring($src, 3, 20, ($h / 2) + 25, '(Bu bir gecici onizlemedir)', $yellow);

        \imagejpeg($src, $destPath, 90);
        \imagedestroy($src);
    }

    public function preview(Request $request)
    {
        $ids = array_filter(explode(',', $request->query('ids', '')));
        if (empty($ids)) {
            return redirect()->route('posts.index');
        }

        $posts = Post::whereIn('id', $ids)
            ->where('user_id', Auth::id())
            ->get();

        if ($posts->isEmpty()) {
            return redirect()->route('posts.index')->with('error', 'Posts not found.');
        }

        return view('posts.preview', compact('posts'));
    }

    public function updatePreview(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'caption'        => 'nullable|string|max:2200',
            'hashtags'       => 'nullable|string|max:2200',
            'action'         => 'required|in:draft,publish,schedule',
            'scheduled_date' => 'nullable|date|after:now',
        ]);

        $post->caption  = $request->caption;
        $post->hashtags = $request->hashtags;

        if ($request->action === 'publish') {
            $post->status = 'approved';
        } elseif ($request->action === 'schedule' && $request->filled('scheduled_date')) {
            $post->status = 'scheduled';
            try {
                $serverTz = $this->getRawSystemTz();
                $sd = \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $request->scheduled_date, $serverTz);
                $post->scheduled_date = $sd->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                $post->scheduled_date = $request->scheduled_date;
            }
        } else {
            $post->status = 'draft';
        }

        $post->save();

        return response()->json(['success' => true, 'message' => 'Post updated.', 'status' => $post->status]);
    }

    public function publishToInstagram(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $user   = Auth::user();
        $method = $user->instagram_login_method;

        // Bağlantı kontrolü: Meta API veya Private (cookie) yöntemi
        $hasApiConnection     = $user->instagram_access_token && $user->instagram_account_id;
        $hasPrivateConnection = ($method === 'private') && $user->instagram_private_session && $user->instagram_account_id;

        if (!$hasApiConnection && !$hasPrivateConnection) {
            return response()->json([
                'success' => false,
                'error'   => 'Instagram hesabını bağlaman gerekiyor. Ayarlar → Instagram Bağla.',
            ], 422);
        }

        $caption = trim(($post->caption ?? '') . "\n\n" . ($post->hashtags ?? ''));
        $subType = $post->post_sub_type ?? 'single';

        try {
            // ── Private / Cookie yöntemi ──────────────────────────────────────
            if ($hasPrivateConnection) {
                try {
                    $session = json_decode(Crypt::decryptString($user->instagram_private_session), true);
                } catch (\Throwable $e) {
                    Log::warning("Instagram session decrypt failed for user#{$user->id}: " . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'error'   => 'Instagram oturumu geçersiz. Lütfen Ayarlar → Instagram sayfasından tekrar bağlanın.',
                    ], 422);
                }

                $imagePath = $post->ai_generated_image ?: $post->original_image;

                if (!$imagePath) {
                    return response()->json(['success' => false, 'error' => 'Paylaşılacak görsel bulunamadı.'], 422);
                }

                if (!Storage::disk('public')->exists($imagePath)) {
                    return response()->json(['success' => false, 'error' => "Görsel dosyası bulunamadı: {$imagePath}"], 422);
                }

                $imageData = Storage::disk('public')->get($imagePath);

                if ($post->type === 'story') {
                    $this->instagramPrivateService->uploadStoryPhoto($session, $imageData);
                } else {
                    $this->instagramPrivateService->uploadPhoto($session, $imageData, $caption);
                }

                $post->update(['status' => 'published', 'published_at' => now()]);
                return response()->json(['success' => true, 'message' => 'Instagram\'a başarıyla yayınlandı! (Private API)']);
            }

            // ── Meta Graph API yöntemi ────────────────────────────────────────
            $igId  = $user->instagram_account_id;
            $token = $user->instagram_access_token;

            if ($subType === 'carousel' && !empty($post->carousel_images)) {
                $urls = collect($post->carousel_images)
                    ->map(fn($img) => asset('storage/' . $img))
                    ->toArray();
                $this->instagramService->publishCarousel($igId, $urls, $caption, $token);

            } elseif ($post->type === 'reel' && !empty($post->video_path)) {
                $videoUrl = asset('storage/' . $post->video_path);
                $coverUrl = $post->ai_generated_image
                    ? asset('storage/' . $post->ai_generated_image)
                    : null;
                $this->instagramService->publishReel($igId, $videoUrl, $caption, $token, $coverUrl);

            } elseif ($post->type === 'story') {
                $isVideo  = !empty($post->video_path);
                $mediaUrl = $isVideo
                    ? asset('storage/' . $post->video_path)
                    : asset('storage/' . ($post->ai_generated_image ?: $post->original_image));
                $this->instagramService->publishStory($igId, $mediaUrl, $token, $isVideo);

            } else {
                $mediaUrl = asset('storage/' . ($post->ai_generated_image ?: $post->original_image));
                $this->instagramService->publishPost($igId, $mediaUrl, $caption, $token);
            }

            $post->update(['status' => 'published', 'published_at' => now()]);
            return response()->json(['success' => true, 'message' => 'Instagram\'a başarıyla yayınlandı!']);

        } catch (\Exception $e) {
            Log::error("Instagram publish post#{$post->id} [{$method}]: " . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    /**
     * AJAX: Check MidAPI task status and update post image if ready.
     */
    public function taskStatus(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!$post->ai_task_id) {
            return response()->json(['status' => 'local', 'message' => 'No async task.']);
        }

        if ($post->ai_task_status === 'success') {
            return response()->json([
                'status'   => 'success',
                'imageUrl' => $post->getMainImageUrl() ?? asset('storage/' . $post->ai_generated_image),
            ]);
        }

        // Zaten başarısız olmuş → tekrar sorgulamayı durdur
        if ($post->ai_task_status === 'failed') {
            return response()->json(['status' => 'failed', 'error' => $post->ai_error ?? 'AI işlemi başarısız.']);
        }

        // 10 dakikadan eski pending task → timeout olarak işaretle (404 gürültüsünü önler)
        if ($post->ai_task_status === 'pending' && $post->created_at->diffInMinutes(now()) > 10) {
            $post->update(['ai_task_status' => 'failed', 'ai_error' => 'Zaman aşımı (10 dk)']);
            return response()->json(['status' => 'failed', 'error' => 'AI işlemi zaman aşımına uğradı.']);
        }

        // Get the API key for Midjourney provider
        try {
            $provider = \App\Models\AiProvider::where('status', true)
                ->where(function($q) {
                    $q->whereRaw("LOWER(name) LIKE '%midjourney%'")
                      ->orWhereRaw("LOWER(name) LIKE '%midapi%'");
                })->first();

            if (!$provider) {
                return response()->json(['status' => 'failed', 'error' => 'Provider not found']);
            }

            $apiKeyModel = $provider->apiKeys()->where('is_active', true)->first();
            if (!$apiKeyModel) {
                return response()->json(['status' => 'failed', 'error' => 'No API key']);
            }

            $result = \App\Services\AI\MidApiService::fetchTaskResult($apiKeyModel->api_key, $post->ai_task_id);

            if ($result['status'] === 'success' && !empty($result['imageUrl'])) {
                // Download and save the real AI-generated image
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(60)->get($result['imageUrl']);
                    if ($response->successful() && strlen($response->body()) > 500) {
                        Storage::disk('public')->put($post->ai_generated_image, $response->body());
                        $post->update(['ai_task_status' => 'success']);

                        return response()->json([
                            'status'   => 'success',
                            'imageUrl' => asset('storage/' . $post->ai_generated_image) . '?v=' . time(),
                        ]);
                    } else {
                        Log::warning("Downloaded image is too small or request failed for taskId {$post->ai_task_id}");
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning("AI image download failed for taskId: {$post->ai_task_id} - " . $e->getMessage());
                }
                
                return response()->json(['status' => 'processing', 'message' => 'Görsel indiriliyor...']);
            }

            if ($result['status'] === 'failed') {
                $post->update(['ai_task_status' => 'failed']);
                return response()->json(['status' => 'failed', 'error' => $result['error'] ?? 'Task failed']);
            }

            // If the API explicitly says it's processing/waiting, relay that
            return response()->json(['status' => 'processing', 'message' => 'Yapay zeka çiziyor...']);

        } catch (\Exception $e) {
            $msg = $e->getMessage();
            // 404 hatası → task ID artık geçersiz, spam'i önle
            if (str_contains($msg, '404') || str_contains($msg, 'not found')) {
                $post->update(['ai_task_status' => 'failed', 'ai_error' => 'Task ID bulunamadı (404)']);
                \Illuminate\Support\Facades\Log::info("MidAPI task #{$post->ai_task_id} artık geçersiz (404), post#{$post->id} failed olarak işaretlendi.");
                return response()->json(['status' => 'failed', 'error' => 'AI task bulunamadı.']);
            }
            \Illuminate\Support\Facades\Log::error("taskStatus error post#{$post->id}: {$msg}");
            return response()->json(['status' => 'processing']);
        }
    }

    /**
     * Zamanlama / güncelleme (AJAX veya form)
     */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) abort(403);

        // AJAX zamanlama isteği (_schedule flag'i ile gelir)
        if ($request->boolean('_schedule') || $request->wantsJson()) {
            $request->validate([
                'scheduled_date' => 'required|date|after:now',
                'type'           => 'nullable|in:post,story,reel,carousel',
            ]);
            // Normalize scheduled_date to UTC before saving to avoid timezone mismatch between DB and server
            $raw = (string) $request->scheduled_date;
            // If incoming string contains timezone info or a trailing Z, parse directly.
            try {
                if (preg_match('/[Zz]|[+\-]\\d{2}:?\\d{2}$/', $raw)) {
                    $scheduled = \Carbon\Carbon::parse($raw);
                } else {
                    // Treat incoming datetime-local (no TZ) as SERVER (raw system) timezone
                    $serverTz = $this->getRawSystemTz();
                    $scheduled = \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $raw, $serverTz);
                }
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'error' => 'Geçersiz tarih formatı.'], 422);
            }

            // UTC'de sakla ki PublishScheduledPosts (cron) hangi sunucuda çalışırsa çalışsın doğru karşılaştırsın
            $appTz = config('app.timezone', 'UTC');
            $scheduledUtc = $scheduled->copy()->setTimezone($appTz)->format('Y-m-d H:i:s');

            \Illuminate\Support\Facades\Log::info("Scheduling post#{$post->id} requested_by_user=" . Auth::id() . " original='{$request->scheduled_date}' stored_utc='{$scheduledUtc}'");

            $post->update([
                'scheduled_date' => $scheduledUtc,
                'type'           => $request->type ?? $post->type,
                'status'         => 'scheduled',
            ]);

            return response()->json(['success' => true, 'message' => 'Gönderi zamanlandı.', 'scheduled_date' => $scheduled->format('Y-m-d H:i')]);
        }

        // Normal form güncelleme
        $request->validate([
            'caption'        => 'nullable|string|max:2200',
            'hashtags'       => 'nullable|string|max:2200',
            'scheduled_date' => 'nullable|date|after:now',
            'type'           => 'nullable|in:post,story,reel,carousel',
            'status'         => 'nullable|in:draft,approved,scheduled',
        ]);

        $post->fill($request->only(['caption', 'hashtags', 'scheduled_date', 'type', 'status']));
        $post->save();

        return back()->with('success', 'Gönderi güncellendi.');
    }

    // ────────────────────────── CAROUSEL ──────────────────────────

    public function carouselCreate()
    {
        return view('posts.carousel');
    }

    public function carouselStore(Request $request)
    {
        $request->validate([
            'images'         => 'required|array|min:1|max:10',
            'images.*'       => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'caption'        => 'nullable|string|max:2200',
            'hashtags'       => 'nullable|string|max:2200',
            'publish_timing' => 'nullable|in:now,schedule',
            'scheduled_date' => 'nullable|required_if:publish_timing,schedule|date|after:now',
        ]);

        $user = Auth::user();

        // Görselleri kaydet
        $paths = [];
        foreach ($request->file('images', []) as $img) {
            $paths[] = $img->store("carousel/{$user->id}", 'public');
        }

        $status = ($request->publish_timing === 'schedule') ? 'scheduled' : 'approved';

        // normalize scheduled_date if provided (treat as server-local)
        $sched = null;
        if ($request->publish_timing === 'schedule' && $request->filled('scheduled_date')) {
            try {
                $serverTz = $this->getRawSystemTz();
                $sd = \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $request->scheduled_date, $serverTz);
                $sched = $sd->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                $sched = $request->scheduled_date;
            }
        }

        $post = Post::create([
            'user_id'          => $user->id,
            'type'             => 'post',
            'post_sub_type'    => 'carousel',
            'carousel_images'  => $paths,
            'ai_generated_image' => $paths[0] ?? null,
            'caption'          => $request->caption,
            'hashtags'         => $request->hashtags,
            'status'           => $status,
            'scheduled_date'   => $sched,
        ]);

        return redirect()->route('posts.show', $post)->with('success', 'Carousel post oluşturuldu!');
    }

    // ────────────────────────── VIDEO ──────────────────────────

    public function videoCreate()
    {
        return view('posts.video');
    }

    public function videoStore(Request $request)
    {
        $request->validate([
            'prompt'         => 'required|string|max:1000',
            'mode'           => 'nullable|in:prompt,image,slideshow',
            'duration'       => 'nullable|integer|min:5|max:59',
            'aspect_ratio'   => 'nullable|string',
            'ai_service'     => 'nullable|in:runway,pika,auto',
            'video_type'     => 'nullable|in:reel,story',
            'video_timing'   => 'nullable|in:now,schedule',
            'scheduled_date' => 'nullable|date|after:now',
            'caption'        => 'nullable|string|max:2200',
            'hashtags'       => 'nullable|string|max:2200',
            'source_images'  => 'nullable|array|max:10',
            'source_images.*'=> 'image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        $user       = Auth::user();
        $mode       = $request->input('mode', 'prompt');
        $aiService  = $request->input('ai_service', 'auto');
        $duration   = (int) ($request->input('duration', 5));
        $ratio      = $request->input('aspect_ratio', '16:9');

        // Kaynak görsel varsa yükle
        $sourceImagePath = null;
        $sourceImageUrl  = null;
        if ($mode === 'image' && $request->hasFile('source_images')) {
            $file = $request->file('source_images')[0];
            $sourceImagePath = $file->store("video_sources/{$user->id}", 'public');
            $sourceImageUrl  = asset('storage/' . $sourceImagePath);
        }

        $videoTaskId     = null;
        $videoService    = null;
        $videoTaskStatus = 'pending';
        $aiError         = null;

        // AI Video servisi seç ve başlat
        $services = $aiService === 'auto'
            ? ['runway', 'pika']
            : [$aiService];

        foreach ($services as $svc) {
            try {
                $apiKey = $this->getVideoApiKey($svc, $user);
                if (!$apiKey) continue;

                if ($svc === 'runway') {
                    $runway = new \App\Services\AI\RunwayService($apiKey);
                    $videoTaskId = ($mode === 'image' && $sourceImageUrl)
                        ? $runway->generateVideoFromImage($sourceImageUrl, $request->prompt, $duration, $ratio)
                        : $runway->generateVideoFromText($request->prompt, $duration, $ratio);
                    $videoService = 'runway';
                } elseif ($svc === 'pika') {
                    $pika = new \App\Services\AI\PikaService($apiKey);
                    $videoTaskId = ($mode === 'image' && $sourceImageUrl)
                        ? $pika->generateVideoFromImage($sourceImageUrl, $request->prompt, $duration, $ratio)
                        : $pika->generateVideoFromText($request->prompt, $duration, $ratio);
                    $videoService = 'pika';
                }

                if ($videoTaskId) break;

            } catch (\Exception $e) {
                $aiError = $e->getMessage();
                Log::warning("Video AI [{$svc}] başarısız: " . $e->getMessage());
            }
        }

        if (!$videoTaskId) {
            $videoTaskStatus = 'failed';
        }

        // normalize scheduled_date if provided (treat as server-local)
        $sched = null;
        if ($request->video_timing === 'schedule' && $request->filled('scheduled_date')) {
            try {
                $serverTz = $this->getRawSystemTz();
                $sd = \Carbon\Carbon::createFromFormat('Y-m-d\\TH:i', $request->scheduled_date, $serverTz);
                $sched = $sd->setTimezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                $sched = $request->scheduled_date;
            }
        }

        $post = Post::create([
            'user_id'           => $user->id,
            'type'              => $request->input('video_type', 'reel'),
            'post_sub_type'     => 'single',
            'original_image'    => $sourceImagePath,
            'caption'           => $request->caption,
            'hashtags'          => $request->hashtags,
            'status'            => ($request->video_timing === 'schedule') ? 'scheduled' : 'draft',
            'scheduled_date'    => $sched,
            'video_task_id'     => $videoTaskId,
            'video_task_status' => $videoTaskStatus,
            'video_duration'    => $duration,
            'ai_task_id'        => $videoTaskId,
            'ai_task_status'    => $videoTaskId ? 'pending' : 'failed',
            'ai_error'          => $aiError,
        ]);

        // Meta olarak servis adını kaydet
        if ($videoService) {
            $post->update(['ai_task_status' => 'pending']);
            // video_service alanı yoksa caption'a ekle (workaround)
            \Illuminate\Support\Facades\Cache::put("video_service_{$post->id}", $videoService, 3600);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'post_id'  => $post->id,
                'task_id'  => $videoTaskId,
                'service'  => $videoService,
                'message'  => $videoTaskId
                    ? "Video {$videoService} tarafından işleniyor. Birkaç dakika içinde hazır olacak."
                    : "Video servisi başlatılamadı: {$aiError}",
            ]);
        }

        if (!$videoTaskId) {
            return redirect()->route('posts.index')
                ->with('error', "Video servisi başlatılamadı: {$aiError}");
        }

        return redirect()->route('posts.video_status', $post->id)
            ->with('success', "Video {$videoService} tarafından oluşturuluyor...");
    }

    /**
     * Video AI servis API key'ini bul (kullanıcının kendi key'i veya sistem key'i).
     */
    private function getVideoApiKey(string $service, $user): ?string
    {
        // Önce kullanıcının kendi key'i
        $userKey = \App\Models\UserAiKey::where('user_id', $user->id)
            ->where('provider_name', $service)
            ->where('is_active', true)
            ->first();
        if ($userKey) return $userKey->api_key;

        // Sonra sistem key'i
        $provider = \App\Models\AiProvider::where('status', true)
            ->whereRaw("LOWER(name) LIKE ?", ["%{$service}%"])
            ->first();
        if (!$provider) return null;

        $key = $provider->apiKeys()->where('is_active', true)->first();
        return $key?->api_key;
    }

    /**
     * Video task durumunu sorgula (AJAX polling).
     */
    public function videoTaskStatus(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json(['error' => 'Yetkisiz'], 403);
        }

        if (!$post->video_task_id) {
            return response()->json(['status' => 'none']);
        }

        if ($post->video_task_status === 'completed') {
            return response()->json([
                'status'   => 'completed',
                'videoUrl' => $post->video_path ? asset('storage/' . $post->video_path) : null,
            ]);
        }

        if ($post->video_task_status === 'failed') {
            return response()->json(['status' => 'failed', 'error' => $post->ai_error]);
        }

        // Servis adını cache'den al
        $service = \Illuminate\Support\Facades\Cache::get("video_service_{$post->id}", 'runway');

        try {
            $user   = Auth::user();
            $apiKey = $this->getVideoApiKey($service, $user);

            if (!$apiKey) {
                return response()->json(['status' => 'processing', 'message' => 'API key bulunamadı']);
            }

            $result = null;
            if ($service === 'runway') {
                $runway = new \App\Services\AI\RunwayService($apiKey);
                $result = $runway->getTaskStatus($post->video_task_id);
            } elseif ($service === 'pika') {
                $pika = new \App\Services\AI\PikaService($apiKey);
                $result = $pika->getTaskStatus($post->video_task_id);
            }

            $status = $result['status'] ?? 'PROCESSING';

            if (in_array($status, ['SUCCEEDED', 'COMPLETED']) && !empty($result['url'])) {
                // Video URL'ini indir ve kaydet
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(120)->get($result['url']);
                    if ($response->successful()) {
                        $path = "videos/{$user->id}/" . uniqid() . '.mp4';
                        Storage::disk('public')->put($path, $response->body());
                        $post->update([
                            'video_path'        => $path,
                            'video_task_status' => 'completed',
                            'ai_task_status'    => 'success',
                        ]);
                        return response()->json([
                            'status'   => 'completed',
                            'videoUrl' => asset('storage/' . $path),
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::warning("Video indirme başarısız: " . $e->getMessage());
                }
                // URL var ama indirme başarısız → URL'i doğrudan dön
                return response()->json([
                    'status'   => 'completed',
                    'videoUrl' => $result['url'],
                ]);
            }

            if (in_array($status, ['FAILED', 'ERROR'])) {
                $post->update(['video_task_status' => 'failed', 'ai_error' => $result['error']]);
                return response()->json(['status' => 'failed', 'error' => $result['error'] ?? 'Video üretilemedi.']);
            }

            return response()->json([
                'status'   => 'processing',
                'progress' => $result['progress'] ?? 0,
                'message'  => 'Video işleniyor...',
            ]);

        } catch (\Exception $e) {
            Log::error("videoTaskStatus error: " . $e->getMessage());
            return response()->json(['status' => 'processing']);
        }
    }

    /**
     * Video task durum sayfası.
     */
    public function videoStatus(Post $post)
    {
        if ($post->user_id !== Auth::id()) abort(403);
        return view('posts.video_status', compact('post'));
    }

    /**
     * Gönderiyi sil
     */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) abort(403);

        // Dosyaları da sil
        if ($post->original_image) Storage::disk('public')->delete($post->original_image);
        if ($post->ai_generated_image && !filter_var($post->ai_generated_image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($post->ai_generated_image);
        }
        if ($post->video_path) Storage::disk('public')->delete($post->video_path);

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Gönderi silindi.');
    }
}

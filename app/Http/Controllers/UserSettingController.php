<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\UserAiKey;
use App\Models\UserDailyContentTheme;

class UserSettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', __('Lütfen giriş yapın.'));
        }
        $userAiKeys = $user->aiKeys()->orderBy('provider_name')->get();
        $supportedProviders = [
            'openai'      => ['name' => 'OpenAI (GPT-4o)',         'icon' => 'fa-solid fa-robot',        'color' => '#10a37f'],
            'gemini'      => ['name' => 'Google Gemini',            'icon' => 'fa-brands fa-google',      'color' => '#4285f4'],
            'grok'        => ['name' => 'xAI Grok',                 'icon' => 'fa-brands fa-x-twitter',   'color' => '#000'],
            'midjourney'  => ['name' => 'Midjourney (MidAPI)',       'icon' => 'fa-solid fa-paintbrush',   'color' => '#6366f1'],
            'runway'      => ['name' => 'RunwayML (Video)',          'icon' => 'fa-solid fa-film',         'color' => '#e53e3e'],
            'pika'        => ['name' => 'Pika Labs (Video)',         'icon' => 'fa-solid fa-video',        'color' => '#805ad5'],
            'leonardo'    => ['name' => 'Leonardo AI',              'icon' => 'fa-solid fa-brush',        'color' => '#ff6b6b'],
            'replicate'   => ['name' => 'Replicate',                'icon' => 'fa-solid fa-retweet',      'color' => '#6b7280'],
            'pixazo'      => ['name' => 'Pixazo',                   'icon' => 'fa-solid fa-cube',         'color' => '#0ea5a4'],
        ];
        try {
            $dailyTheme = $user->dailyContentTheme;
        } catch (\Throwable $e) {
            $dailyTheme = null; // Tablo yoksa veya hata varsa (örn. migration henüz çalışmadı)
        }
        return view('settings.index', compact('user', 'userAiKeys', 'supportedProviders', 'dailyTheme'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', __('Lütfen giriş yapın.'));
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'logo'     => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->business_name = $request->business_name;
        $user->business_description = $request->business_description;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Logo Upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($user->logo_path && Storage::disk('public')->exists($user->logo_path)) {
                Storage::disk('public')->delete($user->logo_path);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $user->logo_path = $logoPath;
        }

        // Remove logo
        if ($request->has('remove_logo') && $request->remove_logo == '1') {
            if ($user->logo_path && Storage::disk('public')->exists($user->logo_path)) {
                Storage::disk('public')->delete($user->logo_path);
            }
            $user->logo_path = null;
        }

        $user->save();

        return redirect()->back()->with('success', __('Profile updated successfully.'));
    }
    
    public function storeAiKey(Request $request)
    {
        if (!Auth::id()) {
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Unauthorized'], 401)
                : redirect()->route('login')->with('error', __('Lütfen giriş yapın.'));
        }
        $request->validate([
            'provider_name' => 'required|string',
            'api_key'       => 'required|string',
            'label'         => 'nullable|string|max:100',
        ]);

        $key = UserAiKey::create([
            'user_id'       => Auth::id(),
            'provider_name' => $request->provider_name,
            'api_key'       => $request->api_key,
            'label'         => $request->label ?: $request->provider_name . ' Key',
            'is_active'     => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'key' => array_merge($key->toArray(), ['masked_key' => $key->masked_key])]);
        }
        return back()->with('success', 'API anahtarı eklendi.');
    }

    public function toggleAiKey(UserAiKey $key)
    {
        if (!Auth::id() || $key->user_id !== Auth::id()) abort(403);
        $key->update(['is_active' => !$key->is_active]);
        return response()->json(['success' => true, 'is_active' => $key->is_active]);
    }

    public function deleteAiKey(UserAiKey $key)
    {
        if (!Auth::id() || $key->user_id !== Auth::id()) abort(403);
        $key->delete();
        return response()->json(['success' => true]);
    }

    public function updateInstagramManual(Request $request) {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', __('Lütfen giriş yapın.'));
        }
        $request->validate([
            'instagram_user_id' => 'required|string',
            'instagram_access_token' => 'required|string',
        ]);
        
        $user->instagram_account_id = $request->instagram_user_id;
        $user->instagram_access_token = $request->instagram_access_token;
        $user->save();
        
        return redirect()->back()->with('success', __('Instagram Details Updated Manually.'));
    }

    /**
     * Günlük içerik teması: konu/prompt, isteğe bağlı referans görsel, saat, story/post.
     */
    public function updateDailyContent(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', __('Lütfen giriş yapın.'));
        }
        if (!\Illuminate\Support\Facades\Schema::hasTable('user_daily_content_themes')) {
            return redirect()->back()->with('error', __('Günlük içerik özelliği henüz kurulmadı. Lütfen yöneticiyle iletişime geçin veya migration çalıştırın.'));
        }

        $request->validate([
            'topic_prompt'   => 'required|string|max:2000',
            'post_time'      => 'required|date_format:H:i',
            'post_type'      => 'required|in:story,post',
            'is_active'      => 'nullable|in:0,1',
            'reference_image'=> 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $referencePath = null;
        if ($request->hasFile('reference_image')) {
            $theme = $user->dailyContentTheme;
            if ($theme?->reference_image_path && Storage::disk('public')->exists($theme->reference_image_path)) {
                Storage::disk('public')->delete($theme->reference_image_path);
            }
            $referencePath = $request->file('reference_image')->store('daily-theme-refs', 'public');
        }

        $theme = $user->dailyContentTheme()->firstOrNew([]);
        if (!$theme->exists) {
            $theme->user_id = $user->id;
        }
        $theme->topic_prompt = trim($request->topic_prompt);
        $theme->post_time = $request->post_time;
        $theme->post_type = $request->post_type;
        $theme->is_active = (bool) $request->input('is_active', 0);
        if ($referencePath !== null) {
            $theme->reference_image_path = $referencePath;
        }
        $theme->save();

        if ($request->has('remove_reference') && $request->remove_reference == '1') {
            if ($theme->reference_image_path && Storage::disk('public')->exists($theme->reference_image_path)) {
                Storage::disk('public')->delete($theme->reference_image_path);
            }
            $theme->reference_image_path = null;
            $theme->save();
        }

        return redirect()->back()->with('success', __('Günlük içerik ayarları kaydedildi. Her gün belirlediğiniz saatte AI bu konuda benzersiz bir paylaşım üretecek.'));
    }

    /**
     * Günlük içerik için "Şimdi paylaş" testi — zaman kontrolü atlanır.
     */
    public function runDailyContentNow(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Giriş yapın.'], 401);
        }
        if (!\Illuminate\Support\Facades\Schema::hasTable('user_daily_content_themes')) {
            return response()->json(['success' => false, 'message' => 'Günlük içerik tablosu yok. Önce Migration Çalıştırın.'], 400);
        }
        $theme = $user->dailyContentTheme;
        if (!$theme || !$theme->topic_prompt) {
            return response()->json(['success' => false, 'message' => 'Günlük içerik konusu tanımlı değil. Önce konu yazıp kaydedin.'], 400);
        }
        $hasIg = $user->instagram_account_id && ($user->instagram_access_token || (($user->instagram_login_method === 'private') && $user->instagram_private_session));
        if (!$hasIg) {
            return response()->json(['success' => false, 'message' => 'Instagram hesabı bağlı değil.'], 400);
        }

        \Artisan::call('daily-content:publish', [
            '--user-id'       => (string) $user->id,
            '--ignore-time'   => true,
            '--ignore-posted' => true,
        ]);
        $output = \Artisan::output();
        return response()->json(['success' => true, 'message' => 'Komut çalıştırıldı.', 'output' => $output]);
    }
}

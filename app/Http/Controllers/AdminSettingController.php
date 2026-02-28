<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $systemProviders = \App\Models\AiProvider::where('category', 'system')
            ->with('apiKeys')
            ->orderBy('priority', 'asc')
            ->get();
        return view('admin.system_settings', compact('settings', 'systemProviders'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method', 'site_logo');

        foreach ($data as $key => $value) {
            // Boş bırakılan şifre/API key alanlarını güncelleme (mevcut değeri koru)
            if (in_array($key, ['groq_api_key', 'grok_api_key', 'google_client_secret']) && $value === '') {
                continue;
            }
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $this->getGroupForKey($key)]
            );
        }

        return back()->with('success', 'Ayarlar kaydedildi.');
    }

    /**
     * Logo yükleme endpoint'i.
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'site_logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Eski logoyu sil
        $old = Setting::where('key', 'site_logo')->value('value');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        $path = $request->file('site_logo')->store('logos', 'public');

        Setting::updateOrCreate(
            ['key' => 'site_logo'],
            ['value' => $path, 'group' => 'general']
        );

        return back()->with('success', 'Logo güncellendi.');
    }

    /**
     * Logo silme endpoint'i — default SVG'ye döner.
     */
    public function deleteLogo()
    {
        $old = Setting::where('key', 'site_logo')->value('value');
        if ($old && Storage::disk('public')->exists($old)) {
            Storage::disk('public')->delete($old);
        }

        Setting::where('key', 'site_logo')->delete();

        return back()->with('success', 'Logo silindi. Varsayılan logo aktif.');
    }

    private function getGroupForKey(string $key): string
    {
        if (str_starts_with($key, 'google_') || str_starts_with($key, 'apple_')) return 'oauth';
        if (str_starts_with($key, 'free_') || str_starts_with($key, 'post_')) return 'limits';
        if (str_starts_with($key, 'grok_') || str_starts_with($key, 'groq_') || str_starts_with($key, 'content_ai_')) return 'content_ai';
        return 'general';
    }
}

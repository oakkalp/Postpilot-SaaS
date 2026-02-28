<?php

namespace App\Http\Controllers;

use App\Models\DmLog;
use App\Models\WelcomeDmSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WelcomeDmController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Ayarlar sayfası
     */
    public function index()
    {
        $user    = Auth::user();
        $setting = WelcomeDmSetting::firstOrCreate(
            ['user_id' => $user->id],
            [
                'is_active'        => false,
                'message_template' => $this->defaultTemplate($user->name ?? 'Hesabımız'),
                'daily_limit'      => 50,
                'delay_seconds'    => 30,
            ]
        );

        $canUseDm = $this->userCanUseDm($user);

        // Son DM logları
        $recentLogs = DmLog::where('user_id', $user->id)
            ->latest()
            ->limit(20)
            ->get();

        // İstatistikler
        $stats = [
            'total_sent'   => DmLog::where('user_id', $user->id)->where('status', 'sent')->count(),
            'total_failed' => DmLog::where('user_id', $user->id)->where('status', 'failed')->count(),
            'today_sent'   => DmLog::where('user_id', $user->id)
                ->where('status', 'sent')
                ->whereDate('sent_at', today())
                ->count(),
        ];

        return view('welcome-dm.index', compact('setting', 'canUseDm', 'recentLogs', 'stats'));
    }

    /**
     * Ayarları kaydet
     */
    public function save(Request $request)
    {
        $user = Auth::user();

        if (!$this->userCanUseDm($user)) {
            return back()->with('error', 'Bu özellik Pro veya üzeri paket gerektirir.');
        }

        $request->validate([
            'message_template' => 'required|string|min:10|max:1000',
            'daily_limit'      => 'required|integer|min:1|max:200',
            'delay_seconds'    => 'required|integer|min:10|max:300',
        ]);

        $setting = WelcomeDmSetting::firstOrCreate(['user_id' => $user->id]);
        $setting->fill([
            'is_active'        => $request->boolean('is_active'),
            'message_template' => $request->message_template,
            'daily_limit'      => $request->daily_limit,
            'delay_seconds'    => $request->delay_seconds,
        ])->save();

        return back()->with('success', 'Karşılama DM ayarları kaydedildi!');
    }

    /**
     * Aktif/Pasif toggle (AJAX)
     */
    public function toggle(Request $request)
    {
        $user    = Auth::user();

        if (!$this->userCanUseDm($user)) {
            return response()->json(['error' => 'Bu özellik Pro veya üzeri paket gerektirir.'], 403);
        }

        $setting = WelcomeDmSetting::firstOrCreate(['user_id' => $user->id]);
        $setting->is_active = !$setting->is_active;
        $setting->save();

        return response()->json([
            'is_active' => $setting->is_active,
            'message'   => $setting->is_active ? 'Karşılama DM aktif edildi.' : 'Karşılama DM durduruldu.',
        ]);
    }

    /**
     * Mesaj önizleme
     */
    public function preview(Request $request)
    {
        $request->validate(['template' => 'required|string|max:1000']);

        $user    = Auth::user();
        $setting = new WelcomeDmSetting(['message_template' => $request->template]);

        $preview = $setting->renderMessage([
            'isim'          => 'Ahmet',
            'kullanıcı_adı' => '@ahmet_demo',
            'hesap_adı'     => $user->instagram_username ?? $user->name ?? 'Hesabınız',
            'tarih'         => now()->format('d.m.Y'),
        ]);

        return response()->json(['preview' => $preview]);
    }

    /**
     * DM log sil
     */
    public function clearLogs()
    {
        DmLog::where('user_id', Auth::id())->delete();
        return back()->with('success', 'DM geçmişi temizlendi.');
    }

    private function userCanUseDm($user): bool
    {
        return $user->canUseWelcomeDm();
    }

    private function defaultTemplate(string $accountName): string
    {
        return "Merhaba {isim} 👋\n\nBizi takip ettiğin için çok teşekkürler! ❤️\n\nHer gün ilham verici içerikler, ipuçları ve özel teklifler paylaşıyoruz. Herhangi bir sorun veya isteğin olursa bizimle iletişime geçmekten çekinme — her zaman buradayız! 🙌\n\n— {hesap_adı} Ekibi";
    }
}

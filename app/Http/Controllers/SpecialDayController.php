<?php

namespace App\Http\Controllers;

use App\Models\SpecialDay;
use App\Models\User;
use App\Models\UserSpecialDaySetting;
use App\Services\SpecialDayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpecialDayController extends Controller
{
    public function __construct(protected SpecialDayService $service) {}

    /**
     * Show the special days settings page.
     */
    public function index()
    {
        $user    = Auth::user();
        $city    = mb_strtolower($user->city ?? '', 'UTF-8');
        $district = mb_strtolower($user->district ?? '', 'UTF-8');

        $all = SpecialDay::where('is_active', true)->orderBy('month')->orderBy('day')->get();

        // Filter regional days: only show days matching user's city or district
        $grouped = [
            'national'      => $all->where('scope', 'national'),
            'religious'     => $all->where('scope', 'religious'),
            'international' => $all->where('scope', 'international'),
            'regional'      => $all->where('scope', 'regional')->filter(function ($day) use ($city, $district) {
                if (!$city && !$district) return false;
                $region = mb_strtolower($day->region ?? '', 'UTF-8');
                if ($day->region_type === 'district') return $district && $district === $region;
                if ($day->region_type === 'city')     return $city && $city === $region;
                return false;
            }),
        ];

        $settingsMap = \App\Models\UserSpecialDaySetting::where('user_id', $user->id)
            ->get()->keyBy('special_day_id');

        $cities = $this->turkishCities();

        return view('special-days.index', compact('grouped', 'settingsMap', 'user', 'cities'));
    }

    /**
     * Save user's special day preferences.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $data = $request->input('days', []);

        // Sadece formda gelen günleri güncelle (checkbox işaretsizken is_active gelmez; hidden ile 0 gönderiyoruz)
        foreach ($data as $dayId => $pref) {
            $dayId = (int) $dayId;
            if ($dayId <= 0) {
                continue;
            }
            $isActive = filter_var($pref['is_active'] ?? 0, FILTER_VALIDATE_BOOLEAN);
            UserSpecialDaySetting::updateOrCreate(
                ['user_id' => $user->id, 'special_day_id' => $dayId],
                [
                    'is_active'     => $isActive,
                    'post_type'     => $pref['post_type'] ?? 'story',
                    'custom_prompt' => trim($pref['custom_prompt'] ?? '') ?: null,
                    'publish_time'  => $pref['publish_time'] ?? '09:00',
                ]
            );
        }

        return redirect()->route('special-days.index')->with('success', '✅ Özel gün ayarları kaydedildi!');
    }

    /**
     * Update user's city/district.
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'city'     => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
        ]);

        Auth::user()->update([
            'city'     => $request->city,
            'district' => $request->district,
        ]);

        return redirect()->route('special-days.index')->with('success', '📍 Konum güncellendi!');
    }

    /**
     * Toplu aktifleştirme / deaktifleştirme.
     */
    public function bulkToggle(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate',
            'scope'  => 'nullable|in:all,national,religious,international,regional',
        ]);

        $user   = Auth::user();
        $action = $request->action;
        $scope  = $request->scope ?? 'all';

        $query = SpecialDay::where('is_active', true);
        if ($scope !== 'all') {
            $query->where('scope', $scope);
        }

        $days = $query->get();

        foreach ($days as $day) {
            UserSpecialDaySetting::updateOrCreate(
                ['user_id' => $user->id, 'special_day_id' => $day->id],
                ['is_active' => $action === 'activate']
            );
        }

        $count = $days->count();
        $msg   = $action === 'activate'
            ? "{$count} özel gün aktifleştirildi."
            : "{$count} özel gün deaktifleştirildi.";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Tek bir özel günün aktif/pasif durumunu anında kaydet (toggle için AJAX).
     */
    public function toggleDay(Request $request)
    {
        $request->validate([
            'day_id'   => 'required|integer|exists:special_days,id',
            'is_active' => 'required|in:0,1',
        ]);

        $user = Auth::user();
        $dayId = (int) $request->input('day_id');
        $isActive = (bool) (int) $request->input('is_active');

        UserSpecialDaySetting::updateOrCreate(
            ['user_id' => $user->id, 'special_day_id' => $dayId],
            ['is_active' => $isActive]
        );

        return response()->json(['success' => true, 'is_active' => $isActive]);
    }

    /**
     * Belirli bir özel gün için AI prompt önizlemesi.
     */
    public function previewPrompt(Request $request, SpecialDay $day)
    {
        $user   = Auth::user();
        $setting = UserSpecialDaySetting::where('user_id', $user->id)
            ->where('special_day_id', $day->id)
            ->first();

        $prompt = $setting?->custom_prompt ?: $day->default_prompt;
        $type   = $setting?->post_type ?: $day->default_post_type ?? 'story';

        // Değişkenleri doldur
        $prompt = str_replace(
            ['{business_name}', '{city}', '{date}'],
            [$user->business_name ?? 'İşletmem', ucfirst($user->city ?? 'Türkiye'), now()->format('d.m.Y')],
            $prompt ?? ''
        );

        return response()->json([
            'day_name'   => $day->name,
            'prompt'     => $prompt,
            'type'       => $type,
            'icon'       => $day->icon,
        ]);
    }

    /**
     * Test: dry-run — show what would be published for current user (no real share).
     */
    public function testPublish()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'output' => "Giriş yapılmamış. Özel günler testi için giriş yapın.",
            ], 401);
        }
        if (!$this->userHasInstagramConnection($user)) {
            return response()->json([
                'output' => "📅 Tarih: " . now()->format('d.m.Y') . "\n\n⚠️ Instagram hesabınız bağlı değil.\nAyarlar > Instagram üzerinden hesabınızı bağlayın; ardından bu testi tekrar çalıştırın.",
            ]);
        }

        \Artisan::call('special-days:publish', [
            '--dry-run'     => true,
            '--user-id'     => (string) $user->id,
            '--ignore-time' => true,
        ]);
        $output = \Artisan::output();
        return response()->json(['output' => $output]);
    }

    /**
     * Test: actually run special day publish for current user (story/post).
     * POST with optional date (Y-m-d). Uses --user-id and --ignore-time so only
     * this user is processed and publish time is skipped.
     */
    public function runTestPublish(Request $request)
    {
        $user = Auth::user();
        if (!$this->userHasInstagramConnection($user)) {
            return response()->json([
                'success' => false,
                'message' => 'Instagram hesabı bağlı değil. Önce Ayarlar > Instagram üzerinden bağlayın.',
                'output'  => '',
            ], 400);
        }

        $date = $request->input('date');
        $params = [
            '--user-id'     => (string) $user->id,
            '--ignore-time' => true,
        ];
        if ($date) {
            $params['--date'] = $date;
        }

        \Artisan::call('special-days:publish', $params);
        $output = \Artisan::output();

        return response()->json([
            'success' => true,
            'message' => 'Test çalıştırıldı. Çıktıyı aşağıda görebilirsiniz.',
            'output'  => $output,
        ]);
    }

    /**
     * User has Instagram connected via Meta API or private (session cookie) method.
     */
    private function userHasInstagramConnection(User $user): bool
    {
        $hasApi = $user->instagram_access_token && $user->instagram_account_id;
        $hasPrivate = ($user->instagram_login_method === 'private')
            && $user->instagram_private_session
            && $user->instagram_account_id;
        return $hasApi || $hasPrivate;
    }

    private function turkishCities(): array
    {
        return [
            'adana', 'adıyaman', 'afyonkarahisar', 'ağrı', 'amasya', 'ankara', 'antalya', 'artvin',
            'aydın', 'balıkesir', 'bilecik', 'bingöl', 'bitlis', 'bolu', 'burdur', 'bursa',
            'çanakkale', 'çankırı', 'çorum', 'denizli', 'diyarbakır', 'edirne', 'elazığ', 'erzincan',
            'erzurum', 'eskişehir', 'gaziantep', 'giresun', 'gümüşhane', 'hakkari', 'hatay', 'isparta',
            'mersin', 'istanbul', 'izmir', 'kars', 'kastamonu', 'kayseri', 'kırklareli', 'kırşehir',
            'kocaeli', 'konya', 'kütahya', 'malatya', 'manisa', 'kahramanmaraş', 'mardin', 'muğla',
            'muş', 'nevşehir', 'niğde', 'ordu', 'rize', 'sakarya', 'samsun', 'siirt', 'sinop',
            'sivas', 'tekirdağ', 'tokat', 'trabzon', 'tunceli', 'şanlıurfa', 'uşak', 'van',
            'yozgat', 'zonguldak', 'aksaray', 'bayburt', 'karaman', 'kırıkkale', 'batman', 'şırnak',
            'bartın', 'ardahan', 'iğdır', 'yalova', 'karabük', 'kilis', 'osmaniye', 'düzce',
        ];
    }
}

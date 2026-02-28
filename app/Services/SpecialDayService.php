<?php

namespace App\Services;

use App\Models\SpecialDay;
use App\Models\User;
use App\Models\UserSpecialDaySetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SpecialDayService
{
    /**
     * Get all special days that occur today for the given user.
     * Includes national/international days + user's city/district days.
     */
    public function getTodaysSpecialDays(User $user, ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();
        $city     = strtolower($user->city ?? '');
        $district = strtolower($user->district ?? '');

        $allDays = SpecialDay::where('is_active', true)->get();
        $todaysDays = [];

        foreach ($allDays as $day) {
            if ($day->occursOn($date, $city, $district)) {
                $todaysDays[] = $day;
            }
        }

        return $todaysDays;
    }

    /**
     * Get user's active settings for a special day.
     * Returns the setting or a default if not configured.
     */
    public function getUserSetting(User $user, SpecialDay $day): array
    {
        $setting = UserSpecialDaySetting::where('user_id', $user->id)
            ->where('special_day_id', $day->id)
            ->first();

        if ($setting && !$setting->is_active) {
            return ['active' => false];
        }

        return [
            'active'       => true,
            'post_type'    => $setting?->post_type    ?? $day->default_post_type,
            'prompt'       => $setting?->custom_prompt ?? $day->default_prompt,
            'hashtags'     => $day->default_hashtags ?? '',
            'publish_time' => $setting?->publish_time ?? '09:00',
        ];
    }

    /**
     * Build a rich AI prompt for the special day.
     */
    public function buildPrompt(SpecialDay $day, ?string $customPrompt = null): string
    {
        $base = $customPrompt ?: $day->default_prompt;

        // Append quality modifiers
        return $base . ' Yüksek kalite, profesyonel Instagram story formatı (9:16), 4K, photorealistic, vibrant colors.';
    }

    /**
     * Get all special days grouped by scope for the settings page.
     */
    public function getAllGrouped(): array
    {
        $all = SpecialDay::where('is_active', true)->orderBy('scope')->orderBy('month')->orderBy('day')->get();

        return [
            'national'      => $all->where('scope', 'national'),
            'religious'     => $all->where('scope', 'religious'),
            'international' => $all->where('scope', 'international'),
            'regional'      => $all->where('scope', 'regional'),
        ];
    }

    /**
     * Get user settings map: special_day_id => UserSpecialDaySetting
     */
    public function getUserSettingsMap(User $user): array
    {
        return UserSpecialDaySetting::where('user_id', $user->id)
            ->get()
            ->keyBy('special_day_id')
            ->toArray();
    }

    /**
     * Save user's special day preferences (bulk update).
     */
    public function saveUserPreferences(User $user, array $preferences): void
    {
        foreach ($preferences as $dayId => $pref) {
            UserSpecialDaySetting::updateOrCreate(
                ['user_id' => $user->id, 'special_day_id' => $dayId],
                [
                    'is_active'     => $pref['is_active'] ?? false,
                    'post_type'     => $pref['post_type'] ?? 'story',
                    'custom_prompt' => $pref['custom_prompt'] ?? null,
                    'publish_time'  => $pref['publish_time'] ?? '09:00',
                ]
            );
        }
    }
}

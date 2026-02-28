<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialDay extends Model
{
    protected $fillable = [
        'name', 'slug', 'scope', 'date_type',
        'month', 'day', 'week_of_month', 'day_of_week',
        'region', 'region_type',
        'default_prompt', 'default_hashtags', 'icon',
        'default_post_type', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Check if this special day falls on the given date.
     */
    public function occursOn(\Carbon\Carbon $date, ?string $userCity = null, ?string $userDistrict = null): bool
    {
        // Regional check: skip if this day is for a different region
        if ($this->region) {
            $region = mb_strtolower($this->region, 'UTF-8');
            $city   = mb_strtolower($userCity ?? '', 'UTF-8');
            $dist   = mb_strtolower($userDistrict ?? '', 'UTF-8');

            if ($this->region_type === 'district' && $dist !== $region) return false;
            if ($this->region_type === 'city'     && $city !== $region) return false;
        }

        if ($this->date_type === 'fixed') {
            return $date->month === $this->month && $date->day === $this->day;
        }

        if ($this->date_type === 'relative') {
            // e.g. 2nd Sunday of May
            if ($date->month !== $this->month) return false;
            if ($date->dayOfWeek !== $this->day_of_week) return false;
            $weekNum = (int) ceil($date->day / 7);
            return $weekNum === $this->week_of_month;
        }

        if ($this->date_type === 'weekly') {
            // e.g. Every Friday
            return $date->dayOfWeek === $this->day_of_week;
        }

        return false;
    }

    public function userSettings()
    {
        return $this->hasMany(UserSpecialDaySetting::class);
    }
}

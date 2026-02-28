<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WelcomeDmSetting extends Model
{
    protected $fillable = [
        'user_id',
        'is_active',
        'message_template',
        'daily_limit',
        'delay_seconds',
        'known_follower_ids',
        'followers_last_checked_at',
        'total_sent',
        'total_failed',
        'today_sent_date',
        'today_sent_count',
    ];

    protected $casts = [
        'is_active'                  => 'boolean',
        'known_follower_ids'         => 'array',
        'followers_last_checked_at'  => 'datetime',
        'today_sent_date'            => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Bugün gönderilecek DM limiti doldu mu?
     */
    public function isDailyLimitReached(): bool
    {
        if (!$this->today_sent_date || $this->today_sent_date->isToday()) {
            return $this->today_sent_count >= $this->daily_limit;
        }

        return false;
    }

    /**
     * Günlük sayacı sıfırla (yeni gün)
     */
    public function resetDailyCountIfNeeded(): void
    {
        $today = Carbon::today()->toDateString();

        if (!$this->today_sent_date || $this->today_sent_date->toDateString() !== $today) {
            $this->today_sent_count = 0;
            $this->today_sent_date  = $today;
            $this->save();
        }
    }

    /**
     * Mesaj şablonundaki değişkenleri gerçek verilerle doldur.
     * Desteklenen değişkenler: {isim}, {kullanıcı_adı}, {hesap_adı}, {tarih}
     */
    public function renderMessage(array $variables = []): string
    {
        $search  = ['{isim}', '{kullanıcı_adı}', '{hesap_adı}', '{tarih}'];
        $replace = [
            $variables['isim']        ?? '',
            $variables['kullanıcı_adı'] ?? '',
            $variables['hesap_adı']   ?? '',
            $variables['tarih']       ?? Carbon::now()->format('d.m.Y'),
        ];

        return str_replace($search, $replace, $this->message_template);
    }
}

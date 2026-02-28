<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DmLog extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_ig_id',
        'recipient_username',
        'recipient_name',
        'recipient_avatar',
        'message',
        'status',
        'error_message',
        'ig_message_id',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}

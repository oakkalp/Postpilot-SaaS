<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_id',
        'provider',
        'provider_payment_id',
        'provider_subscription_id',
        'provider_customer_id',
        'amount',
        'currency',
        'billing_cycle',
        'status',
        'paid_at',
        'expires_at',
        'refunded_at',
        'invoice_url',
        'invoice_pdf',
        'invoice_number',
        'metadata',
        'meta',
        'notes',
    ];

    protected $casts = [
        'paid_at'      => 'datetime',
        'expires_at'   => 'datetime',
        'refunded_at'  => 'datetime',
        'metadata'     => 'array',
        'meta'         => 'array',
    ];

    /**
     * Fatura oluşturulurken otomatik numara üret.
     */
    protected static function booted(): void
    {
        static::creating(function ($payment) {
            if (empty($payment->invoice_number)) {
                $payment->invoice_number = 'INV-' . date('Y') . '-' . str_pad(
                    (static::whereYear('created_at', date('Y'))->count() + 1),
                    5, '0', STR_PAD_LEFT
                );
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    /** Tutar formatlanmış */
    public function getAmountFormattedAttribute(): string
    {
        $currency = strtoupper($this->currency ?? 'TRY');
        $symbol   = $currency === 'TRY' ? '₺' : ($currency === 'USD' ? '$' : $currency . ' ');
        // amount zaten tam değerdeyse (kuruş değil) direkt kullan
        $value = $this->amount > 10000 && str_contains((string)$this->amount, '.')  === false
            ? $this->amount / 100
            : $this->amount;
        return $symbol . number_format($value, 2, ',', '.');
    }

    /** Fatura URL'i: önce harici URL, yoksa iç route */
    public function getInvoiceLinkAttribute(): string
    {
        if (!empty($this->invoice_url)) {
            return $this->invoice_url;
        }
        return route('invoice.show', $this->id);
    }
}

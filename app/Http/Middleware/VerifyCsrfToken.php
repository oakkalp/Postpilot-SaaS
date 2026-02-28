<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'auth/apple/callback',       // Apple POST ile callback gönderir, CSRF token içermez
        'billing/iyzico/callback',   // İyzico ödeme sonrası POST callback
        'billing/webhook',           // Stripe webhook
    ];
}

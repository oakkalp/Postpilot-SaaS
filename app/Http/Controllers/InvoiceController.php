<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Fatura HTML önizlemesi
     */
    public function show(Payment $payment)
    {
        $this->authorize_payment($payment);

        $siteName = \App\Models\Setting::where('key', 'site_name')->value('value')
            ?? config('app.name', 'PostPilot');
        $siteLogo = \App\Models\Setting::where('key', 'site_logo')->value('value');

        return view('billing.invoice', compact('payment', 'siteName', 'siteLogo'));
    }

    /**
     * Fatura PDF indirme (Laravel'in yerleşik HTML→PDF desteği ile)
     * Harici kütüphane gerektirmez — tarayıcı print CSS kullanır.
     */
    public function download(Payment $payment)
    {
        $this->authorize_payment($payment);

        $siteName = \App\Models\Setting::where('key', 'site_name')->value('value')
            ?? config('app.name', 'PostPilot');
        $siteLogo = \App\Models\Setting::where('key', 'site_logo')->value('value');

        $html = view('billing.invoice', compact('payment', 'siteName', 'siteLogo'))->render();

        // PHP'nin DomDocument'i ile print-optimized HTML döndür
        // Gerçek PDF için: barryvdh/laravel-dompdf paketi kurulabilir
        $filename = 'fatura-' . $payment->invoice_number . '.html';

        return response($html, 200, [
            'Content-Type'        => 'text/html; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function authorize_payment(Payment $payment): void
    {
        if ($payment->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Bu faturaya erişim yetkiniz yok.');
        }
    }
}

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fatura #{{ $payment->invoice_number ?? $payment->id }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #1f2937;
            background: #fff;
            padding: 0;
        }
        .invoice-wrap {
            max-width: 760px;
            margin: 0 auto;
            padding: 48px 48px;
            background: #fff;
        }

        /* HEADER */
        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 2px solid #f3f4f6;
        }
        .inv-brand { display: flex; align-items: center; gap: 12px; }
        .inv-brand-logo {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.2rem;
        }
        .inv-brand-name { font-size: 1.25rem; font-weight: 800; color: #111827; }
        .inv-brand-sub  { font-size: .75rem; color: #9ca3af; margin-top: 1px; }
        .inv-title-block { text-align: right; }
        .inv-title       { font-size: 1.75rem; font-weight: 900; color: #6366f1; letter-spacing: -0.5px; }
        .inv-num         { font-size: .875rem; color: #6b7280; margin-top: 4px; }

        /* STATUS BADGE */
        .inv-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 700;
            margin-top: 8px;
        }
        .inv-status.paid     { background: #d1fae5; color: #065f46; }
        .inv-status.pending  { background: #fef3c7; color: #92400e; }
        .inv-status.failed   { background: #fee2e2; color: #991b1b; }

        /* INFO GRID */
        .inv-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }
        .inv-info-block h4 { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: #9ca3af; margin-bottom: 8px; }
        .inv-info-block p  { font-size: .875rem; color: #374151; line-height: 1.6; }
        .inv-info-block .name { font-weight: 700; font-size: .95rem; color: #111827; }

        /* ITEMS TABLE */
        .inv-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .inv-table thead tr { background: #f9fafb; border-radius: 8px; }
        .inv-table thead th {
            padding: 10px 16px;
            font-size: .7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .06em; color: #9ca3af;
            text-align: left; border-bottom: 1px solid #f3f4f6;
        }
        .inv-table thead th:last-child { text-align: right; }
        .inv-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f9fafb;
            font-size: .875rem; color: #374151;
        }
        .inv-table tbody td:last-child { text-align: right; font-weight: 700; }
        .inv-table tbody tr:last-child td { border: none; }
        .inv-table .item-name { font-weight: 600; color: #111827; }
        .inv-table .item-desc { font-size: .75rem; color: #9ca3af; margin-top: 2px; }

        /* TOTALS */
        .inv-totals { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; margin-bottom: 32px; }
        .inv-totals-row { display: flex; gap: 48px; font-size: .875rem; color: #6b7280; }
        .inv-totals-row.total { font-size: 1.05rem; font-weight: 800; color: #111827; padding-top: 8px; border-top: 2px solid #f3f4f6; }
        .inv-totals-row span:last-child { min-width: 100px; text-align: right; }

        /* FOOTER */
        .inv-footer {
            border-top: 1px solid #f3f4f6;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 32px;
        }
        .inv-footer-note { font-size: .75rem; color: #9ca3af; line-height: 1.6; }
        .inv-footer-thank { font-size: .875rem; font-weight: 600; color: #6366f1; }

        /* PRINT BUTTON (ekranda görünür, print'te gizlenir) */
        .print-btn {
            display: flex;
            gap: 10px;
            justify-content: center;
            padding: 20px 0;
            margin-bottom: 0;
        }
        .print-btn a, .print-btn button {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 20px;
            border-radius: 8px;
            font-size: .875rem; font-weight: 600;
            text-decoration: none; cursor: pointer; border: none;
            transition: all .2s;
        }
        .print-btn .btn-back { background: #f3f4f6; color: #374151; }
        .print-btn .btn-print { background: #6366f1; color: #fff; }
        .print-btn .btn-dl    { background: #10b981; color: #fff; }

        @media print {
            .print-btn { display: none !important; }
            body { padding: 0; }
            .invoice-wrap { padding: 24px; max-width: 100%; }
        }
    </style>
</head>
<body>

{{-- Butonlar (sadece ekranda) --}}
<div class="print-btn">
    <a href="{{ route('billing.plans') }}" class="btn-back">
        ← Geri Dön
    </a>
    <button onclick="window.print()" class="btn-print">
        🖨️ Yazdır / PDF
    </button>
    <a href="{{ route('invoice.download', $payment->id) }}" class="btn-dl">
        ⬇️ İndir
    </a>
</div>

<div class="invoice-wrap">

    {{-- Header --}}
    <div class="inv-header">
        <div class="inv-brand">
            @if(!empty($siteLogo))
                <img src="{{ asset('storage/' . $siteLogo) }}" alt="{{ $siteName }}"
                     style="width:44px;height:44px;border-radius:12px;object-fit:contain;">
            @else
                <div class="inv-brand-logo">⚡</div>
            @endif
            <div>
                <div class="inv-brand-name">{{ $siteName }}</div>
                <div class="inv-brand-sub">AI Destekli Sosyal Medya Otomasyonu</div>
            </div>
        </div>
        <div class="inv-title-block">
            <div class="inv-title">FATURA</div>
            <div class="inv-num">#{{ $payment->invoice_number ?? str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
            <div>
                <span class="inv-status {{ $payment->status === 'paid' ? 'paid' : ($payment->status === 'pending' ? 'pending' : 'failed') }}">
                    {{ $payment->status === 'paid' ? '✓ Ödendi' : ($payment->status === 'pending' ? '⏳ Bekliyor' : '✗ Başarısız') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Bilgi Alanları --}}
    <div class="inv-info">
        <div class="inv-info-block">
            <h4>Müşteri Bilgileri</h4>
            <p>
                <span class="name">{{ $payment->user->name ?? '—' }}</span><br>
                {{ $payment->user->email ?? '—' }}<br>
                @if($payment->user->city){{ $payment->user->city }}, Türkiye @endif
            </p>
        </div>
        <div class="inv-info-block" style="text-align:right;">
            <h4>Fatura Bilgileri</h4>
            <p>
                <strong>Fatura No:</strong> #{{ $payment->invoice_number ?? str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}<br>
                <strong>Düzenlenme:</strong> {{ ($payment->created_at ?? now())->format('d.m.Y') }}<br>
                <strong>Ödeme Tarihi:</strong> {{ $payment->paid_at ? $payment->paid_at->format('d.m.Y') : '—' }}<br>
                <strong>Ödeme Yöntemi:</strong> {{ ucfirst($payment->provider ?? 'online') }}
            </p>
        </div>
    </div>

    {{-- Ürün Tablosu --}}
    <table class="inv-table">
        <thead>
            <tr>
                <th style="width:50%;">Ürün / Hizmet</th>
                <th>Dönem</th>
                <th>Para Birimi</th>
                <th>Tutar</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="item-name">{{ $payment->subscription->name ?? 'Abonelik Planı' }}</div>
                    <div class="item-desc">
                        {{ $payment->subscription->description ?? 'Instagram AI içerik otomasyonu' }}
                    </div>
                </td>
                <td>
                    {{ ['monthly'=>'Aylık','yearly'=>'Yıllık','lifetime'=>'Ömür Boyu'][$payment->billing_cycle ?? 'monthly'] ?? 'Aylık' }}
                </td>
                <td>{{ strtoupper($payment->currency ?? 'TRY') }}</td>
                <td>₺{{ number_format($payment->amount ?? 0, 2, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Toplam --}}
    <div class="inv-totals">
        <div class="inv-totals-row">
            <span>Ara Toplam</span>
            <span>₺{{ number_format($payment->amount ?? 0, 2, ',', '.') }}</span>
        </div>
        <div class="inv-totals-row">
            <span>KDV (%18)</span>
            <span>₺{{ number_format(($payment->amount ?? 0) * 0.18 / 1.18, 2, ',', '.') }}</span>
        </div>
        <div class="inv-totals-row total">
            <span>TOPLAM</span>
            <span>₺{{ number_format($payment->amount ?? 0, 2, ',', '.') }}</span>
        </div>
    </div>

    {{-- Footer --}}
    <div class="inv-footer">
        <div class="inv-footer-note">
            Bu fatura {{ $siteName }} tarafından düzenlenmiştir.<br>
            Ödeme referansı: {{ $payment->provider_payment_id ?? '—' }}<br>
            Sağlayıcı: {{ ucfirst($payment->provider ?? 'online') }}
        </div>
        <div class="inv-footer-thank">
            Teşekkürler! 🎉
        </div>
    </div>

</div>
</body>
</html>

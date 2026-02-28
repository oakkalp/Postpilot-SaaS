@extends('layouts.dashboard')
@section('title', 'Ödeme — İyzico')

@section('content')
<div class="container" style="max-width:680px;">

    <div class="text-center mb-4">
        <h2 class="fw-bold">
            <i class="fa-solid fa-credit-card text-primary me-2"></i>
            Güvenli Ödeme
        </h2>
        @php
            $displayPrice = match($billingCycle) {
                'yearly'   => $plan->price_yearly  ?? round($plan->price * 10, 0),
                'lifetime' => $plan->price_lifetime ?? round($plan->price * 24, 0),
                default    => $plan->price,
            };
            $cycleLabel = ['monthly'=>'Aylık','yearly'=>'Yıllık','lifetime'=>'Ömür Boyu'][$billingCycle] ?? $billingCycle;
        @endphp
        <p class="text-muted small">
            {{ $plan->name }} — <strong>₺{{ number_format($displayPrice, 0, ',', '.') }}</strong>
            ({{ $cycleLabel }})
        </p>
    </div>

    {{-- Güven simgeleri --}}
    <div class="d-flex justify-content-center gap-4 mb-4">
        <div class="text-center text-muted small">
            <i class="fa-solid fa-lock text-success d-block fs-5 mb-1"></i>
            256-bit SSL
        </div>
        <div class="text-center text-muted small">
            <i class="fa-solid fa-shield-halved text-primary d-block fs-5 mb-1"></i>
            3D Secure
        </div>
        <div class="text-center text-muted small">
            <i class="fa-solid fa-rotate-left text-warning d-block fs-5 mb-1"></i>
            İade Garantisi
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            {{-- İyzico Checkout Form --}}
            @if($checkoutFormContent)
                {!! $checkoutFormContent !!}
            @elseif($paymentPageUrl)
                <div class="text-center py-5">
                    <p class="text-muted mb-3">Ödeme sayfasına yönlendiriliyorsunuz...</p>
                    <a href="{{ $paymentPageUrl }}" class="btn btn-primary btn-lg px-5">
                        <i class="fa-solid fa-external-link me-2"></i>Ödeme Sayfasına Git
                    </a>
                </div>
            @else
                <div class="alert alert-danger m-3">
                    Ödeme formu yüklenemedi. Lütfen tekrar deneyin.
                </div>
            @endif
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('billing.plans') }}" class="text-muted small">
            <i class="fa-solid fa-arrow-left me-1"></i>Paket seçimine dön
        </a>
    </div>

    {{-- İyzico Logo --}}
    <div class="text-center mt-4 opacity-50">
        <img src="https://www.iyzico.com/assets/images/iyzico_logo_white.svg"
             alt="İyzico" height="28" style="filter:invert(1) opacity(.4);"
             onerror="this.style.display='none'">
        <div class="text-muted small mt-1">Güvenli ödeme altyapısı</div>
    </div>
</div>
@endsection

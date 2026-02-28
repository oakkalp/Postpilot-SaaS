@extends('layouts.dashboard')
@section('title', 'İki Faktörlü Doğrulama')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1><i class="fa-solid fa-shield-halved me-2 text-primary"></i>İki Faktörlü Doğrulama (2FA)</h1>
        <p class="text-secondary">Hesabınızı ekstra güvenlik katmanıyla koruyun.</p>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">

@if(session('success'))
<div class="alert alert-success d-flex gap-2 align-items-center mb-4">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

@if($user->two_factor_enabled)
{{-- 2FA AKTIF --}}
<div class="card-dark p-4 mb-4" style="border:1px solid rgba(16,185,129,.3);border-radius:var(--radius);">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div style="width:48px;height:48px;background:rgba(16,185,129,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;">
            <i class="fa-solid fa-shield-check text-success fa-lg"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-0">2FA Aktif</h5>
            <div class="text-secondary small">{{ $user->two_factor_confirmed_at ? 'Etkinleştirildi: '.$user->two_factor_confirmed_at->format('d.m.Y H:i') : '' }}</div>
        </div>
        <span class="badge ms-auto" style="background:rgba(16,185,129,.15);color:var(--success);font-size:.8rem;">✅ Korumalı</span>
    </div>
    <p class="text-secondary small mb-4">
        Her giriş sırasında Google Authenticator uygulamasından 6 haneli kodu girmeniz gerekecektir.
    </p>

    {{-- Kurtarma kodları göster --}}
    @if(session('show_recovery') && !empty($recoveryCodes))
    <div class="p-3 mb-4 rounded-3"
         style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.2);">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fa-solid fa-key text-warning"></i>
            <strong class="small">Kurtarma Kodlarınız — Güvenli Bir Yere Kaydedin!</strong>
        </div>
        <p class="text-secondary small mb-3">Bu kodları kaybederseniz ve telefonunuza erişemezseniz hesabınıza giremezsiniz.</p>
        <div class="row g-2">
            @foreach($recoveryCodes as $code)
            <div class="col-6">
                <code class="d-block p-2 rounded text-center"
                      style="background:var(--body-bg);border:1px solid var(--border);font-size:.85rem;letter-spacing:.05em;">
                    {{ $code }}
                </code>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="d-flex gap-2 flex-wrap">
        {{-- Yeni kurtarma kodları --}}
        <form action="{{ route('two-factor.regenerate') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="password" id="regen_pass">
            <button type="button" class="btn btn-outline-warning btn-sm"
                    onclick="promptPassword('regen_pass', this.form)">
                <i class="fa-solid fa-rotate me-1"></i>Kurtarma Kodları Yenile
            </button>
        </form>
        {{-- Deaktifleştir --}}
        <form action="{{ route('two-factor.disable') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="password" id="disable_pass">
            <button type="button" class="btn btn-outline-danger btn-sm"
                    onclick="promptPassword('disable_pass', this.form)">
                <i class="fa-solid fa-shield-xmark me-1"></i>2FA'yı Deaktifleştir
            </button>
        </form>
    </div>
</div>

@else
{{-- 2FA KURULUM --}}
<div class="card-dark p-4" style="border:1px solid var(--border);border-radius:var(--radius);">
    <h5 class="fw-bold mb-1">2FA'yı Kur</h5>
    <p class="text-secondary small mb-4">
        Google Authenticator, Authy veya başka bir TOTP uygulamasını kullanarak hesabınızı güvenli hale getirin.
    </p>

    <div class="row g-4">
        {{-- QR Code --}}
        <div class="col-md-5 text-center">
            <div class="mb-2 fw-semibold small">1. QR kodu tarayın</div>
            <div class="p-3 d-inline-block rounded-3" style="background:#fff;">
                <img src="{{ $qrUrl }}" alt="QR Kod" style="width:160px;height:160px;"
                     onerror="this.src='';this.alt='QR yüklenemedi';">
            </div>
            <div class="mt-2 text-secondary small">
                veya manuel girin:
                <code class="d-block mt-1 p-2 rounded" style="background:var(--body-bg);font-size:.8rem;letter-spacing:.15em;">
                    {{ $secret }}
                </code>
            </div>
        </div>

        {{-- Verify --}}
        <div class="col-md-7">
            <div class="mb-3 fw-semibold small">2. Uygulamadaki 6 haneli kodu girin</div>
            <form action="{{ route('two-factor.enable') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="text" name="code" class="form-control text-center fw-bold"
                           style="font-size:1.5rem;letter-spacing:.3em;max-width:200px;"
                           placeholder="000000" maxlength="6" autocomplete="one-time-code"
                           inputmode="numeric">
                    @error('code')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-gradient">
                    <i class="fa-solid fa-check me-1"></i>Doğrula ve Aktifleştir
                </button>
            </form>

            <div class="mt-4 p-3 rounded-3 small"
                 style="background:rgba(99,102,241,.06);border:1px solid rgba(99,102,241,.12);">
                <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-info me-1 text-primary"></i>Nasıl Kurulur?</div>
                <ol class="mb-0 ps-3 text-secondary" style="line-height:1.8;">
                    <li><a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2" target="_blank" class="text-primary">Google Authenticator</a>'ı indirin</li>
                    <li>"+" → "QR kodu tara" seçeneğini kullanın</li>
                    <li>Gösterilen 6 haneli kodu buraya girin</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endif

</div>
</div>
@endsection

@push('scripts')
<script>
function promptPassword(fieldId, form) {
    const pw = prompt('Güvenlik için şifrenizi girin:');
    if (!pw) return;
    document.getElementById(fieldId).value = pw;
    form.submit();
}
</script>
@endpush

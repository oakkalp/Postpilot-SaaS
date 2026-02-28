<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>İki Faktörlü Doğrulama — {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body { font-family:'Inter',sans-serif; background:#0f172a; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .auth-box { background:#1e293b; border:1px solid rgba(255,255,255,.08); border-radius:16px; padding:40px; width:100%; max-width:400px; }
        .code-input { font-size:2rem; letter-spacing:.4em; text-align:center; font-weight:700; background:rgba(255,255,255,.05); border:1px solid rgba(255,255,255,.1); color:#f1f5f9; border-radius:10px; padding:12px; width:100%; }
        .code-input:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.2); }
        .btn-gradient { background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; border:none; border-radius:10px; padding:12px 24px; font-weight:600; width:100%; font-size:.95rem; cursor:pointer; }
        .btn-gradient:hover { opacity:.9; }
    </style>
</head>
<body>
<div class="auth-box">
    <div class="text-center mb-4">
        <div style="font-size:2.5rem;margin-bottom:8px;">🔐</div>
        <h2 style="color:#f1f5f9;font-size:1.25rem;font-weight:700;margin-bottom:4px;">İki Faktörlü Doğrulama</h2>
        <p style="color:#64748b;font-size:.875rem;">Google Authenticator uygulamanızdaki 6 haneli kodu girin.</p>
    </div>

    @if($errors->any())
    <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);border-radius:8px;padding:10px 14px;color:#f87171;font-size:.85rem;margin-bottom:16px;">
        <i class="fa-solid fa-circle-xmark me-2"></i>{{ $errors->first() }}
    </div>
    @endif

    <form action="{{ route('two-factor.verify') }}" method="POST">
        @csrf
        <div class="mb-4">
            <input type="text" name="code" class="code-input" placeholder="000 000"
                   maxlength="10" autocomplete="one-time-code" inputmode="numeric" autofocus>
        </div>
        <button type="submit" class="btn-gradient">
            <i class="fa-solid fa-arrow-right me-2"></i>Doğrula ve Giriş Yap
        </button>
    </form>

    <div class="text-center mt-4" style="color:#64748b;font-size:.8rem;">
        <i class="fa-solid fa-key me-1"></i>
        Telefona erişemiyorsanız <a href="#" onclick="toggleRecovery()" style="color:#6366f1;">kurtarma kodu</a> kullanın.
    </div>

    <div id="recoveryBox" style="display:none;margin-top:16px;">
        <form action="{{ route('two-factor.verify') }}" method="POST">
            @csrf
            <input type="text" name="code" class="code-input" style="font-size:1rem;letter-spacing:.05em;"
                   placeholder="xxxxx-xxxxx">
            <button type="submit" class="btn-gradient mt-3">Kurtarma Koduyla Giriş</button>
        </form>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault();document.getElementById('logout-form').submit();"
           style="color:#64748b;font-size:.8rem;text-decoration:none;">
            <i class="fa-solid fa-arrow-left me-1"></i>Geri Dön
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</div>

<script>
function toggleRecovery() {
    const box = document.getElementById('recoveryBox');
    box.style.display = box.style.display === 'none' ? 'block' : 'none';
}
</script>
</body>
</html>

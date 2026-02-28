<?php $__env->startSection('title', 'Giriş Yap — ' . config('app.name')); ?>

<?php $__env->startSection('head'); ?>
<style>
    :root {
        --primary: #6366f1;
        --secondary: #8b5cf6;
        --accent: #ec4899;
        --dark: #0f172a;
        --dark2: #1e293b;
        --dark3: #334155;
        --border: rgba(255,255,255,0.08);
        --muted: #94a3b8;
    }
    body { margin: 0; }
    .auth-layout {
        display: flex;
        width: 100%;
        min-height: 100vh;
    }
    /* Left Panel */
    .auth-left {
        flex: 1;
        background: linear-gradient(135deg, var(--dark) 0%, #1a0a2e 100%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 48px;
        position: relative;
        overflow: hidden;
    }
    .auth-left::before {
        content: '';
        position: absolute;
        top: -200px; right: -200px;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(99,102,241,.2), transparent 70%);
        pointer-events: none;
    }
    .auth-left::after {
        content: '';
        position: absolute;
        bottom: -100px; left: -100px;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(236,72,153,.1), transparent 70%);
        pointer-events: none;
    }
    .auth-brand {
        display: flex; align-items: center; gap: 12px;
        text-decoration: none;
        position: relative; z-index: 1;
    }
    .auth-brand .icon {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; color: #fff;
    }
    .auth-brand .name {
        font-size: 1.25rem; font-weight: 800;
        background: linear-gradient(135deg, #e2e8f0, #94a3b8);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .auth-left-content {
        position: relative; z-index: 1;
    }
    .auth-left-content h2 {
        font-size: 2rem; font-weight: 800; line-height: 1.25;
        margin-bottom: 16px; color: #f1f5f9;
    }
    .auth-left-content h2 span {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .auth-left-content p { color: var(--muted); font-size: .9rem; line-height: 1.7; max-width: 340px; }
    .auth-features { margin-top: 32px; display: flex; flex-direction: column; gap: 12px; }
    .auth-feature {
        display: flex; align-items: center; gap: 12px;
        background: rgba(255,255,255,.04);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px 16px;
    }
    .auth-feature-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .auth-feature-text { font-size: .8rem; }
    .auth-feature-text .title { font-weight: 600; color: #e2e8f0; }
    .auth-feature-text .sub { color: var(--muted); font-size: .75rem; }
    .auth-left-footer { color: #475569; font-size: .78rem; position: relative; z-index: 1; }

    /* Right Panel */
    .auth-right {
        width: 480px;
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 48px;
    }
    .auth-right-header { margin-bottom: 32px; }
    .auth-right-header h3 { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
    .auth-right-header p { font-size: .875rem; color: #64748b; }

    /* Form */
    .form-label { font-size: .8rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control {
        background: #f8fafc; border: 1px solid #e2e8f0;
        border-radius: 10px; padding: 11px 14px;
        font-size: .875rem; color: #0f172a;
        transition: border-color .2s, box-shadow .2s;
    }
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(99,102,241,.1);
        background: #fff; outline: none;
    }
    .form-control.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: .78rem; }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: #fff; border: none;
        border-radius: 10px; font-size: .9rem; font-weight: 700;
        cursor: pointer; transition: all .2s;
    }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(99,102,241,.3); }

    .divider {
        display: flex; align-items: center; gap: 12px;
        margin: 20px 0;
        color: #94a3b8; font-size: .8rem;
    }
    .divider::before, .divider::after {
        content: ''; flex: 1; height: 1px; background: #e2e8f0;
    }

    .btn-google {
        width: 100%;
        padding: 11px;
        background: #fff; border: 1.5px solid #e2e8f0;
        border-radius: 10px; font-size: .875rem; font-weight: 600;
        color: #374151; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: all .2s; text-decoration: none;
    }
    .btn-google:hover { border-color: #6366f1; background: #fafafa; color: #374151; }
    .btn-google .google-icon {
        width: 18px; height: 18px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><path fill="%23FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="%23FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="%234CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="%231976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg>') no-repeat center/contain;
    }

    .btn-apple {
        width: 100%; padding: 11px;
        background: #000; border: 1.5px solid #000;
        border-radius: 10px; font-size: .875rem; font-weight: 600;
        color: #fff; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: all .2s; text-decoration: none; margin-top: 10px;
    }
    .btn-apple:hover { background: #1a1a1a; color: #fff; }
    .btn-apple-icon { font-size: 1.1rem; }
    .auth-footer-link { font-size: .825rem; color: #64748b; margin-top: 20px; text-align: center; }
    .auth-footer-link a { color: var(--primary); font-weight: 600; text-decoration: none; }
    .auth-footer-link a:hover { text-decoration: underline; }

    @media (max-width: 768px) {
        .auth-left { display: none; }
        .auth-right { width: 100%; padding: 32px 24px; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-layout">
    <!-- Left: Brand Panel -->
    <div class="auth-left">
        <a href="<?php echo e(url('/')); ?>" class="auth-brand">
            <?php if(!empty($siteLogo)): ?>
                <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="<?php echo e($siteName ?? 'PostPilot'); ?>"
                     style="height:40px;width:40px;object-fit:contain;border-radius:10px;">
            <?php else: ?>
                <img src="<?php echo e(asset('images/postpilot-logo.svg')); ?>" alt="PostPilot"
                     style="height:40px;width:40px;object-fit:contain;border-radius:10px;">
            <?php endif; ?>
            <span class="name"><?php echo e($siteName ?? config('app.name', 'PostPilot')); ?></span>
        </a>

        <div class="auth-left-content">
            <h2>Fotoğrafınızı yükleyin,<br><span>AI gerisini halletsin</span></h2>
            <p>Instagram için profesyonel içerik üretmek artık dakikalar alıyor. AI görsel düzenler, caption yazar, hashtag ekler ve paylaşır.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="auth-feature-icon" style="background:rgba(99,102,241,.12);">
                        <i class="fa-solid fa-wand-magic-sparkles" style="color:#a5b4fc;"></i>
                    </div>
                    <div class="auth-feature-text">
                        <div class="title">AI Görsel Düzenleme</div>
                        <div class="sub">Midjourney ile stüdyo kalitesi</div>
                    </div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon" style="background:rgba(16,185,129,.12);">
                        <i class="fa-brands fa-instagram" style="color:#6ee7b7;"></i>
                    </div>
                    <div class="auth-feature-text">
                        <div class="title">Otomatik Paylaşım</div>
                        <div class="sub">Instagram'a tek tıkla</div>
                    </div>
                </div>
                <div class="auth-feature">
                    <div class="auth-feature-icon" style="background:rgba(245,158,11,.12);">
                        <i class="fa-solid fa-rotate" style="color:#fcd34d;"></i>
                    </div>
                    <div class="auth-feature-text">
                        <div class="title">Otomatik Failover</div>
                        <div class="sub">4 AI sağlayıcı kesintisiz çalışır</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-left-footer">
            &copy; <?php echo e(date('Y')); ?> <?php echo e($siteName ?? config('app.name', 'PostPilot')); ?>

        </div>
    </div>

    <!-- Right: Login Form -->
    <div class="auth-right">
        <div class="auth-right-header">
            <h3>Hoş geldiniz 👋</h3>
            <p>Hesabınıza giriş yapın</p>
        </div>

        <?php if($googleEnabled ?? true): ?>
        <a href="<?php echo e(route('auth.google')); ?>" class="btn-google">
            <span class="google-icon"></span>
            Google ile Devam Et
        </a>
        <?php endif; ?>

        <?php if($appleEnabled ?? false): ?>
        <a href="<?php echo e(route('auth.apple')); ?>" class="btn-apple">
            <i class="fab fa-apple btn-apple-icon"></i>
            Apple ile Devam Et
        </a>
        <?php endif; ?>

        <?php if(($googleEnabled ?? true) || ($appleEnabled ?? false)): ?>
        <div class="divider">ya da e-posta ile</div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label" for="email">E-posta Adresi</label>
                <input id="email" type="email"
                       class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       name="email" value="<?php echo e(old('email')); ?>"
                       placeholder="ornek@sirket.com"
                       required autocomplete="email" autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><strong><?php echo e($message); ?></strong></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0" for="password">Şifre</label>
                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" style="font-size:.78rem;color:var(--primary);text-decoration:none;">Şifremi unuttum</a>
                    <?php endif; ?>
                </div>
                <input id="password" type="password"
                       class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       name="password"
                       placeholder="••••••••"
                       required autocomplete="current-password">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><strong><?php echo e($message); ?></strong></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-4">
                <label style="display:flex;align-items:center;gap:8px;font-size:.8rem;color:#64748b;cursor:pointer;">
                    <input type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>

                           style="width:16px;height:16px;accent-color:var(--primary);">
                    Beni hatırla
                </label>
            </div>

            <button type="submit" class="btn-login">Giriş Yap</button>
        </form>

        <div class="auth-footer-link">
            Hesabınız yok mu? <a href="<?php echo e(route('register')); ?>">Ücretsiz kayıt olun</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/auth/login.blade.php ENDPATH**/ ?>
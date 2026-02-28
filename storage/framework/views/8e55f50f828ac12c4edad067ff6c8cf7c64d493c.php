
<?php $__env->startSection('title', 'Sistem Ayarları'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Sistem Ayarları</h1>
        <p>Uygulama adı, sosyal giriş API anahtarları ve içerik AI servisleri</p>
    </div>
    <a href="<?php echo e(route('admin.settings')); ?>" class="btn btn-outline-primary btn-sm">
        <i class="fa-solid fa-robot me-1"></i> Görsel AI Servisleri
    </a>
</div>

<div class="row g-3">

    <!-- SOL: Genel Ayarlar -->
    <div class="col-lg-4">

        <!-- Marka & Logo -->
        <div class="card mb-3" style="border:1px solid rgba(99,102,241,0.3);">
            <div class="card-header" style="background:linear-gradient(135deg,rgba(99,102,241,0.12),rgba(139,92,246,0.08));">
                <h6 class="mb-0"><i class="fa-solid fa-palette me-2 text-primary"></i>Marka & Logo</h6>
            </div>
            <div class="card-body">
                
                <div class="text-center mb-3">
                    <?php if(!empty($settings['site_logo'])): ?>
                        <img src="<?php echo e(asset('storage/' . $settings['site_logo'])); ?>"
                             alt="Mevcut Logo" id="logoPreview"
                             style="height:80px;max-width:200px;object-fit:contain;border-radius:12px;background:rgba(99,102,241,0.08);padding:8px;">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/postpilot-logo.svg')); ?>"
                             alt="Default Logo" id="logoPreview"
                             style="height:80px;max-width:200px;object-fit:contain;border-radius:12px;background:rgba(99,102,241,0.08);padding:8px;">
                    <?php endif; ?>
                    <div class="mt-1" style="font-size:.7rem;color:var(--text-secondary);">
                        <?php if(!empty($settings['site_logo'])): ?>
                            <span class="badge bg-success">Özel Logo Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Varsayılan Logo</span>
                        <?php endif; ?>
                    </div>
                </div>

                
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>" class="mb-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <label class="form-label fw-semibold" style="font-size:.78rem;">Site Adı</label>
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" name="site_name"
                               value="<?php echo e($settings['site_name'] ?? config('app.name', 'PostPilot')); ?>"
                               placeholder="PostPilot">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa-solid fa-save"></i>
                        </button>
                    </div>
                </form>

                
                <form method="POST" action="<?php echo e(route('admin.system_settings.logo.upload')); ?>"
                      enctype="multipart/form-data" id="logoUploadForm">
                    <?php echo csrf_field(); ?>
                    <label class="form-label fw-semibold" style="font-size:.78rem;">Logo Yükle</label>
                    <div class="mb-2">
                        <input type="file" class="form-control form-control-sm" name="site_logo"
                               id="logoInput" accept="image/*"
                               onchange="previewLogo(this)">
                        <div class="form-text" style="font-size:.68rem;">PNG, SVG, JPG — Maks. 2MB. Önerilen: 200×200px</div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i>Logo Yükle
                    </button>
                </form>

                
                <?php if(!empty($settings['site_logo'])): ?>
                <form method="POST" action="<?php echo e(route('admin.system_settings.logo.delete')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                            onclick="return confirm('Logoyu sil ve varsayılana dön?')">
                        <i class="fa-solid fa-trash me-1"></i>Logoyu Sil (Varsayılana Dön)
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Genel Ayarlar -->
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="fa-solid fa-sliders me-2 text-primary"></i>Genel Ayarlar</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.8rem;">Aylık Ücretsiz Gönderi Limiti</label>
                        <input type="number" class="form-control" name="free_monthly_post_limit" min="0" max="1000"
                               value="<?php echo e($settings['free_monthly_post_limit'] ?? 3); ?>">
                        <div class="form-text" style="font-size:.72rem;">Free plan kullanıcıları her ay bu kadar gönderi yapabilir.</div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fa-solid fa-save me-1"></i> Kaydet
                    </button>
                </form>
            </div>
        </div>

        <!-- Sosyal Giriş Toggle -->
        <div class="card mb-3">
            <div class="card-header">
                <h6><i class="fa-solid fa-toggle-on me-2 text-success"></i>Sosyal Giriş Ayarları</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>" id="toggle-form">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                        <div>
                            <div class="fw-semibold" style="font-size:.8rem;"><i class="fab fa-google text-danger me-2"></i>Google Giriş</div>
                            <div class="text-secondary" style="font-size:.72rem;">Login/Register'da Google butonu</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input toggle-save" type="checkbox" name="google_login_enabled"
                                   id="googleToggle" value="1" style="width:2.5rem;height:1.25rem;cursor:pointer;"
                                   <?php echo e(($settings['google_login_enabled'] ?? '1') === '1' ? 'checked' : ''); ?>>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2">
                        <div>
                            <div class="fw-semibold" style="font-size:.8rem;"><i class="fab fa-apple me-2"></i>Apple Giriş</div>
                            <div class="text-secondary" style="font-size:.72rem;">Login/Register'da Apple butonu</div>
                        </div>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input toggle-save" type="checkbox" name="apple_login_enabled"
                                   id="appleToggle" value="1" style="width:2.5rem;height:1.25rem;cursor:pointer;"
                                   <?php echo e(($settings['apple_login_enabled'] ?? '0') === '1' ? 'checked' : ''); ?>>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100 mt-3">
                        <i class="fa-solid fa-save me-1"></i> Kaydet
                    </button>
                </form>
            </div>
        </div>

        <!-- İçerik AI: Groq & Grok (metin / prompt iyileştirme) -->
        <div class="card mb-3" style="border:1px solid rgba(245,158,11,0.35);">
            <div class="card-header" style="background:linear-gradient(135deg,rgba(245,158,11,0.1),rgba(217,119,6,0.06));">
                <h6 class="mb-0"><i class="fa-solid fa-wand-magic-sparkles me-2 text-primary"></i>İçerik AI — Metin (Groq & Grok)</h6>
            </div>
            <div class="card-body">
                <p class="text-secondary mb-3" style="font-size:.78rem;">
                    Caption, hashtag ve prompt iyileştirme („AI ile Güçlendir”) için kullanılır. Sadece açık (aktif) olan ve anahtarı girilmiş servisler sırayla kullanılır; kullanıcı seçemez.
                </p>
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="mb-3 p-2 rounded" style="background:rgba(0,0,0,.03);border:1px solid var(--border);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold" style="font-size:.8rem;">Groq</span>
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="content_ai_groq_enabled" value="0">
                                <input class="form-check-input" type="checkbox" name="content_ai_groq_enabled" value="1"
                                       id="content_ai_groq_enabled" <?php echo e(($settings['content_ai_groq_enabled'] ?? '1') === '1' ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="content_ai_groq_enabled" style="font-size:.78rem;">Aktif</label>
                            </div>
                        </div>
                        <label class="form-label mb-0" style="font-size:.75rem;">Groq API Key</label>
                        <input type="password" class="form-control form-control-sm mt-1" name="groq_api_key"
                               placeholder="<?php echo e(!empty($settings['groq_api_key']) ? 'Yeni anahtar girmek için tıklayın' : 'gsk_xxxxxxxxxxxxxxxx'); ?>"
                               autocomplete="off">
                        <div class="form-text" style="font-size:.72rem;">
                            <?php echo e(!empty($settings['groq_api_key']) ? '•••••••• Anahtar kayıtlı.' : '<a href="https://console.groq.com" target="_blank" rel="noopener">Groq Console</a>'); ?>

                        </div>
                    </div>
                    <div class="mb-3 p-2 rounded" style="background:rgba(0,0,0,.03);border:1px solid var(--border);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold" style="font-size:.8rem;">Grok (xAI)</span>
                            <div class="form-check form-switch mb-0">
                                <input type="hidden" name="content_ai_grok_enabled" value="0">
                                <input class="form-check-input" type="checkbox" name="content_ai_grok_enabled" value="1"
                                       id="content_ai_grok_enabled" <?php echo e(($settings['content_ai_grok_enabled'] ?? '1') === '1' ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="content_ai_grok_enabled" style="font-size:.78rem;">Aktif</label>
                            </div>
                        </div>
                        <label class="form-label mb-0" style="font-size:.75rem;">Grok API Key</label>
                        <input type="password" class="form-control form-control-sm mt-1" name="grok_api_key"
                               placeholder="<?php echo e(!empty($settings['grok_api_key']) ? 'Yeni anahtar girmek için tıklayın' : 'xai-xxxxxxxxxxxxxxxxxxxxxxxx'); ?>"
                               autocomplete="off">
                        <div class="form-text" style="font-size:.72rem;">
                            <?php echo e(!empty($settings['grok_api_key']) ? '•••••••• Anahtar kayıtlı.' : '<a href="https://console.x.ai" target="_blank" rel="noopener">xAI Console</a>'); ?>

                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100">
                        <i class="fa-solid fa-save me-1"></i> İçerik AI Anahtarlarını Kaydet
                    </button>
                </form>
            </div>
        </div>

        <!-- Durum Bilgisi -->
        <div class="card">
            <div class="card-header">
                <h6><i class="fa-solid fa-circle-info me-2 text-info"></i>Durum</h6>
            </div>
            <div class="card-body">
                <?php
                    $googleOk = !empty($settings['google_client_id'] ?? null);
                    $appleOk  = !empty($settings['apple_client_id'] ?? null);
                ?>
                <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid var(--border);">
                    <div style="font-size:.8rem;"><i class="fab fa-google me-2 text-danger"></i>Google Giriş</div>
                    <?php if($googleOk): ?>
                        <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Yapılandırıldı</span>
                    <?php else: ?>
                        <span class="badge bg-warning-subtle text-warning" style="font-size:.7rem;">Eksik</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-items-center justify-content-between py-2">
                    <div style="font-size:.8rem;"><i class="fab fa-apple me-2"></i>Apple Giriş</div>
                    <?php if($appleOk): ?>
                        <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Yapılandırıldı</span>
                    <?php else: ?>
                        <span class="badge bg-warning-subtle text-warning" style="font-size:.7rem;">Eksik</span>
                    <?php endif; ?>
                </div>
                <div class="mt-3 p-2 rounded" style="background:rgba(99,102,241,.05);border:1px solid rgba(99,102,241,.15);font-size:.75rem;color:var(--text-secondary);">
                    <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                    API anahtarlarını kaydettikten sonra sayfayı yenileyin.
                </div>
            </div>
        </div>
    </div>

    <!-- SAĞ: OAuth Ayarları -->
    <div class="col-lg-8">

        <!-- Google OAuth -->
        <div class="card mb-3">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;background:#fff;border-radius:8px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                        <svg width="16" height="16" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/><path fill="#FF3D00" d="m6.306 14.691 6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/><path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/><path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/></svg>
                    </div>
                    <h6 class="mb-0">Google OAuth Ayarları</h6>
                </div>
                <a href="https://console.cloud.google.com/apis/credentials" target="_blank"
                   class="btn btn-sm btn-link p-0 text-secondary" style="font-size:.75rem;">
                    <i class="fa-solid fa-external-link-alt me-1"></i>Google Console
                </a>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 rounded" style="background:rgba(99,102,241,.04);border:1px solid rgba(99,102,241,.12);font-size:.78rem;color:var(--text-secondary);">
                    <strong>Nasıl alınır:</strong><br>
                    1. <a href="https://console.cloud.google.com" target="_blank">Google Cloud Console</a> → APIs & Services → Credentials<br>
                    2. Create Credentials → OAuth Client ID → Web Application<br>
                    3. Authorized redirect URIs: <code><?php echo e(url('/auth/google/callback')); ?></code>
                </div>
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Client ID</label>
                            <input type="text" class="form-control" name="google_client_id"
                                   value="<?php echo e($settings['google_client_id'] ?? ''); ?>"
                                   placeholder="xxxx.apps.googleusercontent.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Client Secret</label>
                            <input type="password" class="form-control" name="google_client_secret"
                                   value="<?php echo e($settings['google_client_secret'] ?? ''); ?>"
                                   placeholder="GOCSPX-xxxxx">
                            <div class="form-text" style="font-size:.72rem;">Kayıtlı değer: <?php echo e(!empty($settings['google_client_secret']) ? '••••••••' . substr($settings['google_client_secret'], -4) : 'Girilmemiş'); ?></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Redirect URL <span class="text-secondary fw-normal">(opsiyonel)</span></label>
                            <input type="text" class="form-control" name="google_redirect"
                                   value="<?php echo e($settings['google_redirect'] ?? url('/auth/google/callback')); ?>"
                                   placeholder="<?php echo e(url('/auth/google/callback')); ?>">
                        </div>
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-save me-1"></i> Google Ayarlarını Kaydet
                        </button>
                        <?php if($googleOk): ?>
                        <a href="<?php echo e(route('auth.google')); ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-vial me-1"></i> Test Et
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Apple OAuth -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;background:#000;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <i class="fab fa-apple" style="color:#fff;font-size:.9rem;"></i>
                    </div>
                    <h6 class="mb-0">Apple Sign In Ayarları</h6>
                </div>
                <a href="https://developer.apple.com/account/resources/identifiers/list/serviceId" target="_blank"
                   class="btn btn-sm btn-link p-0 text-secondary" style="font-size:.75rem;">
                    <i class="fa-solid fa-external-link-alt me-1"></i>Apple Developer
                </a>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 rounded" style="background:rgba(0,0,0,.03);border:1px solid rgba(0,0,0,.08);font-size:.78rem;color:var(--text-secondary);">
                    <strong>Nasıl alınır:</strong><br>
                    1. <a href="https://developer.apple.com" target="_blank">Apple Developer</a> → Certificates, Identifiers &amp; Profiles<br>
                    2. <strong>Identifiers</strong> → Service IDs → Yeni oluştur → Sign In with Apple aktif et<br>
                    3. <strong>Keys</strong> → Yeni key → Sign In with Apple aktif et → .p8 dosyasını indir<br>
                    4. Callback URL: <code><?php echo e(url('/auth/apple/callback')); ?></code><br>
                    <span class="text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i>Apple Sign In için Apple Developer Program üyeliği gereklidir ($99/yıl).</span>
                </div>
                <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Service ID (Client ID)</label>
                            <input type="text" class="form-control" name="apple_client_id"
                                   value="<?php echo e($settings['apple_client_id'] ?? ''); ?>"
                                   placeholder="com.sirketiniz.app.signin">
                            <div class="form-text" style="font-size:.72rem;">Identifier → Service ID değeri</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Team ID</label>
                            <input type="text" class="form-control" name="apple_team_id"
                                   value="<?php echo e($settings['apple_team_id'] ?? ''); ?>"
                                   placeholder="XXXXXXXXXX (10 karakter)">
                            <div class="form-text" style="font-size:.72rem;">Apple Developer → Membership bilgisi</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Key ID</label>
                            <input type="text" class="form-control" name="apple_key_id"
                                   value="<?php echo e($settings['apple_key_id'] ?? ''); ?>"
                                   placeholder="XXXXXXXXXX (10 karakter)">
                            <div class="form-text" style="font-size:.72rem;">Keys bölümündeki Key ID</div>
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-end">
                            <div class="p-2 rounded text-center" style="background:rgba(0,0,0,.03);border:1px dashed rgba(0,0,0,.1);font-size:.72rem;color:var(--text-secondary);">
                                <i class="fa-solid fa-key mb-1 d-block"></i>
                                Private key aşağıya girin (.p8 dosyası içeriği)
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Private Key <span class="text-secondary fw-normal">(.p8 dosyası içeriği)</span></label>
                            <textarea class="form-control" name="apple_private_key" rows="5"
                                      placeholder="-----BEGIN PRIVATE KEY-----&#10;MIGHAgEAMBMGByqGSM49AgEGCCqGSM49AwEHBG0wawIBAQQg...&#10;-----END PRIVATE KEY-----"
                                      style="font-family:monospace;font-size:.75rem;"><?php echo e($settings['apple_private_key'] ?? ''); ?></textarea>
                            <div class="form-text" style="font-size:.72rem;">
                                İndirdiğiniz .p8 dosyasını Notepad ile açın ve içeriğini buraya yapıştırın.
                                <?php echo e(!empty($settings['apple_private_key']) ? '✅ Kayıtlı private key mevcut.' : ''); ?>

                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-dark btn-sm">
                            <i class="fab fa-apple me-1"></i> Apple Ayarlarını Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- İçerik AI Servisleri Linki -->
<div class="card mt-3">
    <div class="card-body d-flex align-items-center justify-content-between">
        <div>
            <div class="fw-semibold" style="font-size:.875rem;"><i class="fa-solid fa-robot me-2 text-primary"></i>Görsel AI Servisleri</div>
            <div class="text-secondary" style="font-size:.78rem;">Midjourney, Gemini, Grok, OpenAI API anahtarları ve öncelik sıralaması</div>
        </div>
        <a href="<?php echo e(route('admin.settings')); ?>" class="btn btn-outline-primary btn-sm">
            Yönet <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('logoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/system_settings.blade.php ENDPATH**/ ?>
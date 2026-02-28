<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $sub = Auth::user()->subscription;
    $genLimit  = $sub ? ($sub->ai_generation_limit ?? 10) : 10;
    $editLimit = $sub ? ($sub->ai_edit_limit ?? 5) : 5;
    $genUsage  = Auth::user()->ai_usage_generations ?? 0;
    $editUsage = Auth::user()->ai_usage_edits ?? 0;
    $genPerc   = $genLimit > 0 ? min(100, round(($genUsage / $genLimit) * 100)) : 0;
    $editPerc  = $editLimit > 0 ? min(100, round(($editUsage / $editLimit) * 100)) : 0;
    $totalPosts     = Auth::user()->posts()->count();
    $scheduledPosts = Auth::user()->posts()->where('status', 'scheduled')->count();
    $postedCount    = Auth::user()->posts()->where('status', 'posted')->count();
    $draftCount     = Auth::user()->posts()->where('status', 'draft')->count();
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Hesabınızın genel durumu ve AI kullanım istatistikleri</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('posts.bulk_create')); ?>" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-layer-group me-1"></i> AI Fabrikası
        </a>
        <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-gradient btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Yeni İçerik
        </a>
    </div>
</div>

<!-- Instagram bağlı değilse uyarı banner -->
<?php if(!Auth::user()->instagram_account_id): ?>
<div class="mb-4 p-3 d-flex align-items-center gap-3 flex-wrap"
     style="background: linear-gradient(135deg,rgba(236,72,153,0.08),rgba(99,102,241,0.08)); border-radius: var(--radius); border: 1px solid rgba(236,72,153,0.2);">
    <div style="width:40px;height:40px;background:rgba(236,72,153,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fa-brands fa-instagram" style="color: #ec4899; font-size: 1.2rem;"></i>
    </div>
    <div class="flex-grow-1">
        <div class="fw-semibold" style="font-size: .875rem;">Instagram hesabınız bağlı değil</div>
        <div class="text-secondary" style="font-size: .8rem;">İçeriklerinizi doğrudan Instagram'da paylaşmak için hesabınızı bağlayın.</div>
    </div>
    <div class="d-flex gap-2 flex-shrink-0 flex-wrap">
        
        <a href="<?php echo e(route('instagram.connect')); ?>" class="btn btn-sm"
           style="background:rgba(236,72,153,0.1);color:#ec4899;border:1px solid rgba(236,72,153,0.3);"
           title="Business/Profesyonel hesaplar için — Meta Graph API">
            <i class="fa-brands fa-meta me-1"></i> API ile Bağla
        </a>
        
        <button class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#igPrivateLoginModal"
                style="background:rgba(99,102,241,0.1);color:#6366f1;border:1px solid rgba(99,102,241,0.3);"
                title="Kişisel/Creator hesaplar için — kullanıcı adı ve şifre ile">
            <i class="fa-solid fa-user-lock me-1"></i> Kullanıcı/Şifre ile Bağla
        </button>
    </div>
</div>


<div class="modal fade" id="igPrivateLoginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:linear-gradient(135deg,rgba(236,72,153,0.06),rgba(99,102,241,0.06));border-bottom:1px solid var(--border);">
                <h6 class="modal-title fw-bold">
                    <i class="fa-brands fa-instagram me-2" style="color:#ec4899;"></i>
                    Instagram — Kişisel Hesap Bağlantısı
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                
                <ul class="nav nav-tabs px-3 pt-3" id="igLoginTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-password">
                            <i class="fa-solid fa-key me-1"></i> Kullanıcı Adı &amp; Şifre
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-cookie">
                            <i class="fa-solid fa-cookie-bite me-1"></i> Session Cookie
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-4">
                    
                    <div class="tab-pane fade show active" id="tab-password">
                        <form method="POST" action="<?php echo e(route('instagram.private_login')); ?>" id="igPwdFormDash">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="login_method" value="password">
                            <div class="alert alert-info py-2 px-3 small mb-3">
                                <i class="bi bi-shield-check me-1"></i>
                                Şifreniz RSA+AES ile şifrelenerek Instagram sunucusuna iletilir. Sistemimizde <strong>saklanmaz</strong>.
                                2FA aktifse Session Cookie yöntemini deneyin.
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Instagram Kullanıcı Adı</label>
                                <div class="input-group">
                                    <span class="input-group-text">@</span>
                                    <input type="text" class="form-control" name="ig_username"
                                        placeholder="kullanici_adi" autocomplete="username" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Şifre</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" name="ig_password"
                                        id="igPwdDash" autocomplete="current-password"
                                        placeholder="Instagram şifreniz" minlength="4" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleIgPwdDash">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-gradient w-100" id="igPwdBtnDash">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Bağlan
                            </button>
                        </form>
                    </div>

                    
                    <div class="tab-pane fade" id="tab-cookie">
                        <form method="POST" action="<?php echo e(route('instagram.private_login')); ?>" id="igCookieFormDash">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="login_method" value="cookie">
                            <div class="p-2 rounded small mb-3" style="background:#fff3cd;border:1px solid #ffc107;">
                                <div class="fw-semibold mb-1"><i class="bi bi-info-circle-fill text-warning me-1"></i>Cookie nasıl bulunur? (Chrome/Edge)</div>
                                <ol class="ps-3 mb-0" style="font-size:.72rem;">
                                    <li><a href="https://instagram.com" target="_blank">instagram.com</a>'a tarayıcıdan giriş yapın</li>
                                    <li><kbd>F12</kbd> → <strong>Application</strong> → <strong>Cookies</strong> → <code>instagram.com</code></li>
                                    <li><code>sessionid</code> değerini tamamını kopyalayın</li>
                                    <li><code>ds_user_id</code> değerini kopyalayın (sayısal ID)</li>
                                </ol>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kullanıcı Adı</label>
                                <div class="input-group">
                                    <span class="input-group-text">@</span>
                                    <input type="text" class="form-control" name="ig_username" placeholder="kullanici_adi" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Hesap ID <span class="text-muted fw-normal">(ds_user_id)</span></label>
                                <input type="text" class="form-control font-monospace" name="ig_account_id" placeholder="12345678901" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Session ID</label>
                                <div class="input-group">
                                    <input type="password" class="form-control font-monospace" name="ig_sessionid"
                                        id="igPassDash" placeholder="12345678901%3A..." required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleIgPassDash">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning w-100" id="igPrivateBtnDash">
                                <i class="fa-solid fa-cookie-bite me-1"></i> Cookie ile Bağlan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fa-solid fa-images"></i></div>
            <div class="stat-value"><?php echo e($totalPosts); ?></div>
            <div class="stat-label">Toplam Gönderi</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fa-brands fa-instagram"></i></div>
            <div class="stat-value"><?php echo e($postedCount); ?></div>
            <div class="stat-label">Paylaşılan</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-value"><?php echo e($scheduledPosts); ?></div>
            <div class="stat-label">Zamanlanmış</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="fa-solid fa-file-pen"></i></div>
            <div class="stat-value"><?php echo e($draftCount); ?></div>
            <div class="stat-label">Taslak</div>
        </div>
    </div>
</div>

<!-- AI Kullanım + Strateji + Son Aktivite -->
<div class="row g-3 mb-4">

    <!-- AI Kullanım -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fa-solid fa-microchip me-2 text-primary"></i>AI Kullanımı</h6>
                <span class="badge" style="background:rgba(99,102,241,0.1);color:var(--primary);font-size:.7rem;">
                    <?php echo e($sub ? $sub->name : 'Free Plan'); ?>

                </span>
            </div>
            <div class="card-body">
                <!-- Görsel Düzenleme -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-semibold" style="font-size:.875rem;">Görsel Düzenleme</div>
                            <div class="text-secondary" style="font-size:.75rem;">AI img2img işlemleri</div>
                        </div>
                        <span class="fw-bold" style="font-size:.875rem;"><?php echo e($editUsage); ?><span class="text-secondary fw-normal">/<?php echo e($editLimit); ?></span></span>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar <?php echo e($editPerc >= 90 ? 'gradient-danger' : ($editPerc >= 60 ? 'gradient-warning' : 'gradient-primary')); ?>"
                             style="width: <?php echo e($editPerc); ?>%"></div>
                    </div>
                    <?php if($editPerc >= 90): ?>
                        <div class="mt-1 text-danger" style="font-size:.75rem;"><i class="fa-solid fa-circle-exclamation me-1"></i>Limit dolmak üzere</div>
                    <?php endif; ?>
                </div>

                <!-- Caption Üretimi -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="fw-semibold" style="font-size:.875rem;">Caption Üretimi</div>
                            <div class="text-secondary" style="font-size:.75rem;">Metin & hashtag işlemleri</div>
                        </div>
                        <span class="fw-bold" style="font-size:.875rem;"><?php echo e($genUsage); ?><span class="text-secondary fw-normal">/<?php echo e($genLimit); ?></span></span>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar <?php echo e($genPerc >= 90 ? 'gradient-danger' : ($genPerc >= 60 ? 'gradient-warning' : 'gradient-success')); ?>"
                             style="width: <?php echo e($genPerc); ?>%"></div>
                    </div>
                </div>

                <?php if(!$sub): ?>
                <div class="mt-3 p-3 text-center" style="background: linear-gradient(135deg,rgba(99,102,241,0.06),rgba(139,92,246,0.06)); border-radius: 10px; border: 1px dashed rgba(99,102,241,0.2);">
                    <i class="fa-solid fa-crown text-warning mb-2 d-block" style="font-size: 1.25rem;"></i>
                    <div class="fw-semibold" style="font-size:.8rem;">Paketi Yükselt</div>
                    <div class="text-secondary mb-2" style="font-size:.75rem;">Daha fazla AI işlemi için</div>
                    <a href="#" class="btn btn-gradient btn-sm w-100">Paketleri Gör</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- AI Strateji / Özel Günler -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fa-solid fa-brain me-2 text-warning"></i>AI Strateji</h6>
                <a href="<?php echo e(route('special-days.index')); ?>" class="btn btn-sm btn-link p-0 text-secondary" style="font-size:.75rem;">Tümü →</a>
            </div>
            <div class="card-body">
                <?php if($upcomingSpecialDays->count() > 0): ?>
                    <p class="text-secondary mb-3" style="font-size:.8rem;">
                        <i class="fa-solid fa-calendar-days me-1"></i>
                        Önümüzdeki 7 günde <?php echo e($upcomingSpecialDays->count()); ?> özel gün var.
                    </p>
                    <?php $__currentLoopData = $upcomingSpecialDays->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex align-items-center justify-content-between mb-2 p-2"
                         style="background: var(--body-bg); border-radius: 8px; border: 1px solid var(--border);">
                        <div>
                            <div class="fw-semibold" style="font-size:.8rem;"><?php echo e($day->name); ?></div>
                            <div class="text-secondary" style="font-size:.72rem;">
                                <?php echo e($day->default_post_type === 'story' ? '📲 Story' : '📸 Post'); ?> önerisi
                            </div>
                        </div>
                        <a href="<?php echo e(route('posts.create_advanced', ['prompt' => $day->default_prompt ?? '', 'day_id' => $day->id])); ?>"
                           class="btn btn-sm btn-gradient" style="padding: 4px 10px; font-size: .75rem;">
                            <i class="fa-solid fa-magic"></i>
                        </a>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fa-solid fa-calendar-check fa-2x mb-3" style="color: var(--border);"></i>
                        <div class="text-secondary" style="font-size:.8rem;">Bu hafta özel gün yok.</div>
                        <div class="text-secondary mb-3" style="font-size:.75rem;">Genel içeriklerle devam edebilirsiniz.</div>
                    </div>
                <?php endif; ?>
                <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-primary btn-sm w-100 mt-2">
                    <i class="fa-solid fa-plus me-1"></i> Hemen Başla
                </a>
            </div>
        </div>
    </div>

    <!-- Son Aktivite -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fa-solid fa-clock-rotate-left me-2 text-info"></i>Son Aktivite</h6>
                <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-sm btn-link p-0 text-secondary" style="font-size:.75rem;">Tümü →</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = Auth::user()->posts()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 px-3 py-2" style="border-bottom: 1px solid var(--border);">
                    <?php
                        $imgSrc = $post->ai_generated_image
                            ? (filter_var($post->ai_generated_image, FILTER_VALIDATE_URL)
                                ? $post->ai_generated_image
                                : asset('storage/' . $post->ai_generated_image))
                            : ($post->original_image ? asset('storage/' . $post->original_image) : null);
                    ?>
                    <?php if($imgSrc): ?>
                        <img src="<?php echo e($imgSrc); ?>" alt="" class="rounded"
                             style="width:40px;height:40px;object-fit:cover;flex-shrink:0;">
                    <?php else: ?>
                        <div class="rounded d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:var(--body-bg);color:var(--text-secondary);font-size:.75rem;">
                            <i class="fa-solid fa-image"></i>
                        </div>
                    <?php endif; ?>
                    <div class="flex-1 overflow-hidden">
                        <div class="text-truncate fw-medium" style="font-size:.8rem;max-width:140px;">
                            <?php echo e($post->caption ? Str::limit($post->caption, 35) : 'Başlıksız'); ?>

                        </div>
                        <div class="text-secondary" style="font-size:.7rem;"><?php echo e($post->created_at->diffForHumans()); ?></div>
                    </div>
                    <span class="badge-status <?php echo e($post->status); ?>"><?php echo e(ucfirst($post->status)); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-inbox fa-2x mb-3" style="color: var(--border);"></i>
                    <div class="text-secondary" style="font-size:.875rem;">Henüz gönderi yok</div>
                    <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-primary btn-sm mt-2">İlk Gönderiyi Oluştur</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Charts -->
<div class="row g-3 mb-4">
    <!-- 30 Günlük Aktivite Grafiği -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0"><i class="fa-solid fa-chart-line me-2 text-primary"></i>Son 30 Gün Aktivitesi</h6>
                <div class="d-flex gap-3 small text-secondary">
                    <span><span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:#6366f1;"></span>Toplam</span>
                    <span><span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:#10b981;"></span>Yayınlanan</span>
                </div>
            </div>
            <div class="card-body" style="height: 240px; position: relative;">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tip Dağılımı + Özet İstatistikler -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="fa-solid fa-chart-pie me-2 text-warning"></i>İçerik Dağılımı</h6>
            </div>
            <div class="card-body d-flex flex-column align-items-center">
                <div style="width: 160px; height: 160px; position: relative;">
                    <canvas id="typeChart"></canvas>
                </div>
                <div class="mt-3 w-100">
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="small text-secondary"><span class="d-inline-block me-1 rounded-1" style="width:10px;height:10px;background:#6366f1;"></span>Post</span>
                        <span class="small fw-semibold"><?php echo e($analyticsData['typeBreakdown']['post'] ?? 0); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="small text-secondary"><span class="d-inline-block me-1 rounded-1" style="width:10px;height:10px;background:#10b981;"></span>Story</span>
                        <span class="small fw-semibold"><?php echo e($analyticsData['typeBreakdown']['story'] ?? 0); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="small text-secondary"><span class="d-inline-block me-1 rounded-1" style="width:10px;height:10px;background:#f59e0b;"></span>Reel</span>
                        <span class="small fw-semibold"><?php echo e($analyticsData['typeBreakdown']['reel'] ?? 0); ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="small text-secondary"><span class="d-inline-block me-1 rounded-1" style="width:10px;height:10px;background:#ec4899;"></span>Carousel</span>
                        <span class="small fw-semibold"><?php echo e($analyticsData['typeBreakdown']['carousel'] ?? 0); ?></span>
                    </div>
                </div>
                <div class="mt-3 w-100 pt-3" style="border-top: 1px solid var(--border);">
                    <div class="d-flex justify-content-between">
                        <div class="text-center">
                            <div class="fw-bold" style="font-size:1.25rem; color:var(--success);"><?php echo e($analyticsData['publishedThisMonth']); ?></div>
                            <div class="text-secondary" style="font-size:.7rem;">Bu ay yayınlandı</div>
                        </div>
                        <div class="text-center">
                            <div class="fw-bold" style="font-size:1.25rem; color:var(--primary);"><?php echo e($analyticsData['avgPerDay']); ?></div>
                            <div class="text-secondary" style="font-size:.7rem;">Ort. günlük gönderi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hızlı Aksiyon Kartları -->
<div class="row g-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6><i class="fa-solid fa-rocket me-2 text-primary"></i>Hızlı İşlemler</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <a href="<?php echo e(route('posts.create_advanced')); ?>" class="text-decoration-none">
                            <div class="p-3 text-center rounded-3 h-100"
                                 style="background: linear-gradient(135deg,rgba(99,102,241,0.06),rgba(139,92,246,0.06)); border: 1px solid rgba(99,102,241,0.15); transition: all .2s;"
                                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                                <div class="mb-2" style="font-size:1.75rem;">✨</div>
                                <div class="fw-semibold" style="font-size:.8rem; color: var(--primary);">Fotoğraf Düzenle</div>
                                <div class="text-secondary mt-1" style="font-size:.72rem;">AI ile profesyonel görsel</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="<?php echo e(route('posts.bulk_create')); ?>" class="text-decoration-none">
                            <div class="p-3 text-center rounded-3 h-100"
                                 style="background: linear-gradient(135deg,rgba(16,185,129,0.06),rgba(52,211,153,0.06)); border: 1px solid rgba(16,185,129,0.15); transition: all .2s;"
                                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                                <div class="mb-2" style="font-size:1.75rem;">🏭</div>
                                <div class="fw-semibold" style="font-size:.8rem; color: var(--success);">AI Fabrikası</div>
                                <div class="text-secondary mt-1" style="font-size:.72rem;">Toplu görsel işleme</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="<?php echo e(route('posts.index')); ?>" class="text-decoration-none">
                            <div class="p-3 text-center rounded-3 h-100"
                                 style="background: linear-gradient(135deg,rgba(245,158,11,0.06),rgba(251,191,36,0.06)); border: 1px solid rgba(245,158,11,0.15); transition: all .2s;"
                                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                                <div class="mb-2" style="font-size:1.75rem;">📱</div>
                                <div class="fw-semibold" style="font-size:.8rem; color: var(--warning);">Gönderilerimi Yönet</div>
                                <div class="text-secondary mt-1" style="font-size:.72rem;">Paylaş, zamanla, sil</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="<?php echo e(route('user.settings')); ?>" class="text-decoration-none">
                            <div class="p-3 text-center rounded-3 h-100"
                                 style="background: linear-gradient(135deg,rgba(236,72,153,0.06),rgba(244,114,182,0.06)); border: 1px solid rgba(236,72,153,0.15); transition: all .2s;"
                                 onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                                <div class="mb-2" style="font-size:1.75rem;">⚙️</div>
                                <div class="fw-semibold" style="font-size:.8rem; color: #ec4899;">Marka Ayarları</div>
                                <div class="text-secondary mt-1" style="font-size:.72rem;">Logo, işletme bilgileri</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
    const labels    = <?php echo json_encode($analyticsData['labels'], 15, 512) ?>;
    const totals    = <?php echo json_encode($analyticsData['totals'], 15, 512) ?>;
    const published = <?php echo json_encode($analyticsData['published'], 15, 512) ?>;

    // Activity Line Chart
    const actCtx = document.getElementById('activityChart')?.getContext('2d');
    if (actCtx) {
        new Chart(actCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Toplam',
                        data: totals,
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,0.08)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Yayınlanan',
                        data: published,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.05)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15,15,20,0.9)',
                        titleColor: '#fff',
                        bodyColor: '#aaa',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: {
                            color: '#666',
                            font: { size: 10 },
                            maxTicksLimit: 10,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: {
                            color: '#666',
                            font: { size: 10 },
                            stepSize: 1,
                        }
                    }
                }
            }
        });
    }

    // Type Doughnut Chart
    const typeCtx = document.getElementById('typeChart')?.getContext('2d');
    const typeData = <?php echo json_encode(array_values($analyticsData['typeBreakdown'] ?? []), 15, 512) ?>;
    const typeLabels = <?php echo json_encode(array_keys($analyticsData['typeBreakdown'] ?? []), 15, 512) ?>;
    if (typeCtx) {
        const hasData = typeData.reduce((a, b) => a + b, 0) > 0;
        new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: typeLabels.length ? typeLabels : ['Veri Yok'],
                datasets: [{
                    data: hasData ? typeData : [1],
                    backgroundColor: hasData
                        ? ['#6366f1','#10b981','#f59e0b','#ec4899','#3b82f6']
                        : ['rgba(255,255,255,0.05)'],
                    borderColor: 'transparent',
                    borderWidth: 0,
                }]
            },
            options: {
                cutout: '72%',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: hasData }
                }
            }
        });
    }
})();

// Dashboard modal — Cookie session toggle
document.getElementById('toggleIgPassDash')?.addEventListener('click', function () {
    const inp  = document.getElementById('igPassDash');
    const icon = this.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
    else { inp.type = 'password'; icon.className = 'fa-solid fa-eye'; }
});

// Dashboard modal — Şifre toggle
document.getElementById('toggleIgPwdDash')?.addEventListener('click', function () {
    const inp  = document.getElementById('igPwdDash');
    const icon = this.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
    else { inp.type = 'password'; icon.className = 'fa-solid fa-eye'; }
});

// Loading state — cookie form
document.getElementById('igCookieFormDash')?.addEventListener('submit', function () {
    const btn = document.getElementById('igPrivateBtnDash');
    if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Bağlanıyor...'; }
});

// Loading state — şifre form
document.getElementById('igPwdFormDash')?.addEventListener('submit', function () {
    const btn = document.getElementById('igPwdBtnDash');
    if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Bağlanıyor...'; }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/home.blade.php ENDPATH**/ ?>
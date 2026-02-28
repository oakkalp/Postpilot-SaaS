

<?php $__env->startSection('content'); ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Profil &amp; Ayarlar</h1>
</div>

<div class="row">
    <div class="col-xl-4 col-md-5 mb-4">
        <!-- Profile Card -->
        <div class="card shadow mb-4">
            <div class="card-body text-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 3rem;">
                    <?php echo e(substr($user->name, 0, 1)); ?>

                </div>
                <h5 class="font-weight-bold text-dark"><?php echo e($user->name); ?></h5>
                <p class="text-muted mb-1"><?php echo e($user->email); ?></p>
                <span class="badge bg-success"><?php echo e($user->subscription->name ?? 'Ücretsiz Plan'); ?></span>
                
                <hr class="my-4">
                
                <div class="d-flex justify-content-between text-start small">
                    <span><i class="fas fa-file-alt me-1"></i> Toplam Post</span>
                    <span class="font-weight-bold"><?php echo e($user->posts()->count()); ?></span>
                </div>
                <div class="d-flex justify-content-between text-start small mt-2">
                    <span><i class="fas fa-calendar-alt me-1"></i> Kayıt Tarihi</span>
                    <span class="font-weight-bold"><?php echo e($user->created_at->format('d M Y')); ?></span>
                </div>
            </div>
        </div>
        
        <!-- Subscription Status -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Abonelik Durumu</h6>
            </div>
            <div class="card-body">
                <?php if($user->subscription): ?>
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon-circle bg-success text-white p-3 rounded-circle me-3">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <div class="small text-gray-500">Plan</div>
                            <div class="h6 font-weight-bold text-gray-800"><?php echo e($user->subscription->name); ?></div>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 5px;">
                        <?php
                            $usage = $user->posts()->whereMonth('created_at', now()->month)->count();
                            $limit = $user->subscription->post_limit;
                            $percent = $limit > 0 ? ($usage / $limit) * 100 : 0;
                        ?>
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo e($percent); ?>%"></div>
                    </div>
                    <small class="text-muted"><?php echo e($usage); ?> / <?php echo e($limit); ?> bu ay kullanıldı</small>
                <?php else: ?>
                    <p class="mb-0">Aktif abonelik yok.</p>
                    <a href="<?php echo e(route('billing.plans')); ?>" class="btn btn-sm btn-primary mt-2">Pakete Geç</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-md-7">
        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Hesap Ayarları</h6>
                <ul class="nav nav-pills card-header-pills" id="settingsTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active btn-sm" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-sm" id="instagram-tab" data-bs-toggle="tab" href="#instagram" role="tab">Instagram</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-sm" id="ai-keys-tab" data-bs-toggle="tab" href="#ai-keys" role="tab" id="ai-keys-nav">
                            <i class="fa-solid fa-key me-1"></i> AI Anahtarlarım
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-sm" id="daily-content-tab" data-bs-toggle="tab" href="#daily-content" role="tab">
                            <i class="fas fa-calendar-day me-1"></i> Günlük İçerik
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="settingsTabContent">
                    
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <form method="POST" action="<?php echo e(route('user.settings.update')); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            
                            <h5 class="mb-3 text-gray-800">Kişisel Bilgiler</h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small font-weight-bold">Ad Soyad</label>
                                    <input type="text" class="form-control" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small font-weight-bold">E-posta Adresi</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                                </div>
                            </div>

                            <hr class="my-4">
                            
                            <h5 class="mb-3 text-gray-800">Güvenlik</h5>
                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">Yeni Şifre (boş bırakılırsa değişmez)</label>
                                <input type="password" class="form-control" name="password" autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label class="form-label small font-weight-bold">Yeni Şifre (Tekrar)</label>
                                <input type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
                            </div>
                            
                            
                            <hr class="my-4">
                            <h5 class="mb-3 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-primary"></i>İki Faktörlü Doğrulama (2FA)
                            </h5>
                            <div class="p-3 rounded-3 d-flex align-items-center gap-3 mb-1"
                                 style="background:<?php echo e($user->two_factor_enabled ? 'rgba(16,185,129,.06)' : 'rgba(100,116,139,.06)'); ?>;border:1px solid <?php echo e($user->two_factor_enabled ? 'rgba(16,185,129,.2)' : 'var(--border)'); ?>;">
                                <div>
                                    <?php if($user->two_factor_enabled): ?>
                                        <span class="badge" style="background:rgba(16,185,129,.15);color:var(--success);">
                                            <i class="fa-solid fa-check me-1"></i>Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background:rgba(100,116,139,.15);color:var(--text-secondary);">Kapalı</span>
                                    <?php endif; ?>
                                    <div class="small text-secondary mt-1">
                                        <?php echo e($user->two_factor_enabled ? 'Hesabınız 2FA ile korunuyor.' : 'Hesabınızı daha güvenli hale getirin.'); ?>

                                    </div>
                                </div>
                                <a href="<?php echo e(route('two-factor.setup')); ?>" class="btn btn-sm ms-auto <?php echo e($user->two_factor_enabled ? 'btn-outline-success' : 'btn-gradient'); ?>">
                                    <i class="fa-solid fa-<?php echo e($user->two_factor_enabled ? 'gear' : 'shield-plus'); ?> me-1"></i>
                                    <?php echo e($user->two_factor_enabled ? 'Yönet' : '2FA Kur'); ?>

                                </a>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3 d-flex align-items-center gap-2"><i class="fas fa-briefcase text-primary"></i>İşletme Bilgileri</h5>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label class="form-label small font-weight-bold">İşletme / Firma Adı</label>
                                    <input type="text" class="form-control" name="business_name" value="<?php echo e(old('business_name', $user->business_name)); ?>" placeholder="Örn: Çağ Bilişim">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">Hangi hizmetleri sunuyorsunuz?</label>
                                <textarea class="form-control" name="business_description" rows="3" placeholder="Örn: Enerji sistemleri, elektrik arıza, bakım ve onarım hizmetleri vermekteyiz."><?php echo e(old('business_description', $user->business_description)); ?></textarea>
                                <div class="form-text text-muted">Bu bilgiler, paylaşımlarınız için SEO uyumlu açıklama ve hashtag üretiminde kullanılacaktır.</div>
                            </div>
                            
                            <hr class="my-4">

                            <h5 class="mb-3 text-gray-800"><i class="fas fa-stamp me-2 text-primary"></i>İşletme Logosu</h5>
                            <div class="mb-4">
                                <?php if($user->logo_path): ?>
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <img src="<?php echo e(asset('storage/' . $user->logo_path)); ?>" alt="Logo" style="height: 60px; border-radius: 8px; border: 1px solid #ddd; padding: 6px; background: #f8f9fa;">
                                        <div>
                                            <p class="mb-1 small text-muted">Mevcut logo</p>
                                            <label class="form-check-label small text-danger">
                                                <input type="checkbox" name="remove_logo" value="1" class="form-check-input me-1">
                                                Logoyu kaldır
                                            </label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <label class="form-label small font-weight-bold"><?php echo e($user->logo_path ? 'Logoyu Değiştir' : 'Logo Yükle'); ?></label>
                                <input type="file" class="form-control" name="logo" accept="image/*" id="logo-input">
                                <div class="form-text text-muted">PNG/JPG/SVG, max 2MB. AI ile oluşturulan görsellerin üzerine eklenir.</div>
                                <div id="logo-preview-wrapper" class="mt-2 d-none">
                                    <img id="logo-preview" src="" alt="Preview" style="height: 50px; border-radius: 6px; border: 1px solid #ddd; padding: 4px;">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Değişiklikleri Kaydet
                            </button>
                        </form>
                    </div>

                    <!-- AI Keys Tab -->
                    <div class="tab-pane fade" id="ai-keys" role="tabpanel">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h5 class="mb-1">AI API Anahtarlarım</h5>
                                <p class="text-muted mb-0" style="font-size:.8rem;">
                                    Kendi AI servis anahtarlarınızı ekleyerek sistem limitlerinden bağımsız üretim yapabilirsiniz.
                                </p>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addKeyModal">
                                <i class="fa-solid fa-plus me-1"></i> Ekle
                            </button>
                        </div>

                        <?php if($userAiKeys->isEmpty()): ?>
                        <div class="text-center py-4">
                            <i class="fa-solid fa-key fa-2x text-muted mb-3" style="opacity:.4;"></i>
                            <p class="text-muted mb-3" style="font-size:.875rem;">Henüz API anahtarı eklemediniz.</p>
                        </div>
                        <?php else: ?>
                        <div id="aiKeysList">
                            <?php $__currentLoopData = $userAiKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2 ai-key-row"
                                 id="key-row-<?php echo e($key->id); ?>"
                                 style="background:var(--body-bg);border:1px solid var(--border);border-radius:var(--radius);">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width:36px;height:36px;border-radius:8px;background:<?php echo e($supportedProviders[$key->provider_name]['color'] ?? '#6366f1'); ?>20;display:flex;align-items:center;justify-content:center;">
                                        <i class="<?php echo e($supportedProviders[$key->provider_name]['icon'] ?? 'fa-solid fa-robot'); ?>"
                                           style="color:<?php echo e($supportedProviders[$key->provider_name]['color'] ?? '#6366f1'); ?>;font-size:.875rem;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.875rem;"><?php echo e($key->label); ?></div>
                                        <div class="text-muted" style="font-size:.72rem;">
                                            <?php echo e($supportedProviders[$key->provider_name]['name'] ?? $key->provider_name); ?> ·
                                            <code><?php echo e($key->masked_key); ?></code>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input toggle-key" type="checkbox"
                                               <?php echo e($key->is_active ? 'checked' : ''); ?>

                                               data-key-id="<?php echo e($key->id); ?>"
                                               style="cursor:pointer;">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-key"
                                            data-key-id="<?php echo e($key->id); ?>"
                                            style="padding:3px 8px;font-size:.75rem;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        <div class="mt-3 p-3 rounded" style="background:var(--primary-soft);border:1px solid rgba(99,102,241,.2);font-size:.78rem;color:var(--primary);">
                            <i class="fa-solid fa-shield-halved me-1"></i>
                            API anahtarlarınız şifreli olarak saklanır. Sistem, kendi anahtarınız varsa onu öncelikli kullanır.
                        </div>
                    </div>

                    <!-- Günlük İçerik Tab -->
                    <div class="tab-pane fade" id="daily-content" role="tabpanel">
                        <h5 class="mb-2 text-gray-800"><i class="fas fa-calendar-day me-2 text-primary"></i>Her gün aynı konuda paylaşım</h5>
                        <p class="text-muted small mb-4">
                            Bir konu veya obje yazın (örn. köpeğim, golden retriever, güneş enerjisi paneli). İsterseniz referans görsel yükleyin. Her gün belirlediğiniz saatte AI bu konuda <strong>benzersiz ve yaratıcı</strong> bir post veya story üretip Instagram'a atar.
                        </p>
                        <form method="POST" action="<?php echo e(route('user.settings.daily_content')); ?>" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">Konu / Konsept</label>
                                <textarea class="form-control" name="topic_prompt" rows="3" placeholder="Örn: Golden retriever köpeğimle ilgili eğlenceli ve sıcak içerik. Veya: Güneş enerjisi, elektrik paneli, işimle alakalı bilgilendirici ve takipçilerin ilgisini çekecek paylaşımlar."><?php echo e(old('topic_prompt', $dailyTheme?->topic_prompt ?? '')); ?></textarea>
                                <div class="form-text text-muted">Her gün bu konuda farklı bir görsel ve caption üretilir.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">Referans görsel <span class="text-muted">(isteğe bağlı)</span></label>
                                <p class="small text-muted mb-1">Köpeğiniz, bir nesne veya kişi fotoğrafı yükleyebilirsiniz. AI görseldeki <strong>özneyi inceleyip aynı özneyi</strong> her gün farklı senaryolarda üretir: koşarken, yatarken, farklı açıdan, farklı ortamda (arka plan değiştirmek değil; yeni sahne). Boş bırakırsanız sadece konu metni kullanılır.</p>
                                <?php if($dailyTheme && !empty($dailyTheme->reference_image_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($dailyTheme->reference_image_path)): ?>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="<?php echo e(asset('storage/' . $dailyTheme->reference_image_path)); ?>" alt="Referans" style="max-height:80px;border-radius:8px;border:1px solid #ddd;">
                                        <label class="form-check-label small text-danger mb-0">
                                            <input type="checkbox" name="remove_reference" value="1" class="form-check-input me-1"> Referans görseli kaldır
                                        </label>
                                    </div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="reference_image" accept="image/jpeg,image/png,image/jpg,image/webp">
                                <div class="form-text text-muted">JPG/PNG/WebP, max 5MB.</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small font-weight-bold">Her gün paylaşım saati</label>
                                    <input type="time" class="form-control" name="post_time" value="<?php echo e(old('post_time', $dailyTheme?->post_time ?? '09:00')); ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small font-weight-bold">Tür</label>
                                    <select class="form-select" name="post_type">
                                        <option value="story" <?php echo e(($dailyTheme?->post_type ?? 'story') === 'story' ? 'selected' : ''); ?>>📱 Story</option>
                                        <option value="post"  <?php echo e(($dailyTheme?->post_type ?? 'story') === 'post' ? 'selected' : ''); ?>>🖼️ Post</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end mb-3 mb-md-0">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" <?php echo e(($dailyTheme?->is_active ?? false) ? 'checked' : ''); ?>>
                                        <label class="form-check-label small font-weight-bold">Aktif</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Günlük içerik ayarını kaydet
                            </button>
                        </form>
                        <hr class="my-4">
                        <p class="small text-muted mb-2">Otomatik saat gelmeden test etmek için:</p>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="dailyContentRunNowBtn">
                            <i class="fas fa-bolt me-1"></i>Şimdi paylaş (test)
                        </button>
                        <div id="dailyContentRunResult" class="mt-2 small" style="display:none;"></div>
                        <pre id="dailyContentRunOutput" class="bg-dark text-light p-2 rounded small mt-2 mb-0" style="max-height:200px;overflow:auto;display:none;font-size:0.7rem;white-space:pre-wrap;"></pre>
                    </div>

                    <!-- Instagram Tab -->
                    <div class="tab-pane fade" id="instagram" role="tabpanel">

                        <div class="text-center mb-4">
                            <i class="bi bi-instagram" style="font-size:2.5rem;background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"></i>
                            <h5 class="mt-2 fw-bold">Instagram Bağlantısı</h5>
                            <p class="text-muted small">Hesabınızı bağlayarak otomatik paylaşım özelliklerini etkinleştirin.</p>
                        </div>

                        <?php if(session('success') && str_contains(session('success'), 'Instagram')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        <?php if(session('error') && str_contains(session('error'), 'nstagram')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if($user->instagram_account_id): ?>
                        
                        <div class="card border-0 shadow-sm mb-3" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0"
                                         style="width:44px;height:44px;">
                                        <i class="bi bi-check-lg fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-success">Hesap Bağlı</div>
                                        <div class="small text-muted">
                                            <?php if($user->instagram_username): ?>
                                                <i class="bi bi-at"></i><?php echo e($user->instagram_username); ?>

                                                &nbsp;·&nbsp;
                                            <?php endif; ?>
                                            ID: <?php echo e($user->instagram_account_id); ?>

                                            &nbsp;·&nbsp;
                                            <?php if($user->instagram_login_method === 'private'): ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-person-fill me-1"></i>Kullanıcı adı/Şifre</span>
                                            <?php elseif($user->instagram_login_method === 'api'): ?>
                                                <span class="badge bg-primary"><i class="bi bi-graph-up me-1"></i>Meta Graph API</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Manuel</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <form action="<?php echo e(route('instagram.disconnect')); ?>" method="POST" class="ms-auto">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Instagram bağlantısını kaldırmak istediğinize emin misiniz?')">
                                            <i class="bi bi-x-lg me-1"></i>Bağlantıyı Kes
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <?php if($user->instagram_login_method === 'private'): ?>
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <i class="bi bi-info-circle me-1"></i>
                            <?php if($user->instagram_username): ?>
                                <strong>{{ $user->instagram_username }}</strong> hesabıyla bağlısınız.
                            <?php else: ?>
                                Private API yöntemiyle bağlısınız.
                            <?php endif; ?>
                            Session süresi dolarsa yeniden bağlanmanız gerekebilir.
                            <button type="button" class="btn btn-sm btn-outline-primary ms-2 py-0 px-2" id="checkSessionBtn">
                                <i class="bi bi-arrow-clockwise me-1"></i>Kontrol Et
                            </button>
                            <span id="sessionStatus" class="ms-2"></span>
                        </div>
                        <?php endif; ?>

                        <?php else: ?>
                        

                        
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-primary"
                                         style="width:44px;height:44px;background:rgba(13,110,253,.08);">
                                        <i class="bi bi-graph-up fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold mb-1">Meta Graph API <span class="badge bg-success ms-1" style="font-size:.65rem;">Önerilen</span></div>
                                        <div class="text-muted small mb-2">
                                            Profesyonel / Business hesaplar için. Analytics, insights ve tam API erişimi.
                                            Facebook sayfanıza bağlı Instagram Business hesabı gerektirir.
                                        </div>
                                        <a href="<?php echo e(route('instagram.connect')); ?>" class="btn btn-primary btn-sm px-3">
                                            <i class="bi bi-box-arrow-up-right me-1"></i> Meta ile Bağlan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:44px;height:44px;background:rgba(111,66,193,.1);color:#6f42c1;">
                                        <i class="bi bi-person-lock fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold mb-1">
                                            Kullanıcı Adı &amp; Şifre ile Bağlan
                                            <span class="badge ms-1" style="font-size:.65rem;background:#6f42c1;">Kişisel hesaplar</span>
                                        </div>
                                        <div class="text-muted small mb-2">
                                            Instagram kullanıcı adı ve şifrenizi girerek doğrudan bağlanın.
                                            Şifreniz RSA+AES şifrelenerek Instagram sunucusuna iletilir, sistemimizde saklanmaz.
                                        </div>
                                        <button class="btn btn-sm px-3" type="button"
                                            style="background:#6f42c1;color:#fff;"
                                            data-bs-toggle="collapse" data-bs-target="#passwordLoginForm">
                                            <i class="bi bi-key me-1"></i> Şifre ile Bağlan
                                        </button>

                                        <div class="collapse mt-3" id="passwordLoginForm">
                                            <div class="p-3 rounded-3" style="background:rgba(111,66,193,.04);border:1px solid rgba(111,66,193,.2);">
                                                <form method="POST" action="<?php echo e(route('instagram.private_login')); ?>" id="pwdLoginForm">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="login_method" value="password">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Instagram Kullanıcı Adı</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">@</span>
                                                            <input type="text" class="form-control" name="ig_username"
                                                                placeholder="kullanici_adi" autocomplete="username"
                                                                value="<?php echo e(old('ig_username')); ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Şifre</label>
                                                        <div class="input-group">
                                                            <input type="password" class="form-control" name="ig_password"
                                                                id="igPwdInput" autocomplete="current-password"
                                                                placeholder="Instagram şifreniz" minlength="4" required>
                                                            <button class="btn btn-outline-secondary" type="button" id="toggleIgPwd">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                        <div class="form-text text-muted small">
                                                            <i class="bi bi-shield-check me-1 text-success"></i>
                                                            Şifreniz RSA+AES ile şifrelenerek Instagram'a iletilir. Sistemimizde şifreniz saklanmaz.
                                                        </div>
                                                    </div>
                                                    <div class="alert alert-info py-2 px-3 small mb-3">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        2FA veya güvenlik doğrulaması aktifse bu yöntem çalışmayabilir.
                                                        O durumda <strong>Session Cookie</strong> yöntemini deneyin.
                                                    </div>
                                                    <button type="submit" class="btn w-100 text-white" id="pwdLoginBtn"
                                                        style="background:#6f42c1;">
                                                        <i class="bi bi-box-arrow-in-right me-1"></i> Instagram'a Bağlan
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-warning"
                                         style="width:44px;height:44px;background:rgba(255,193,7,.1);">
                                        <i class="bi bi-cookie fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold mb-1">
                                            Session Cookie ile Bağlan
                                            <span class="badge bg-warning text-dark ms-1" style="font-size:.65rem;">Kişisel hesaplar</span>
                                        </div>
                                        <div class="text-muted small mb-2">
                                            Business hesabı olmayan kişisel veya creator hesaplar için.
                                            Tarayıcından Instagram'a giriş yapıp <code>sessionid</code> cookie'sini kopyalarsınız.
                                        </div>
                                        <button class="btn btn-warning btn-sm px-3" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#sessionLoginForm">
                                            <i class="bi bi-cookie me-1"></i> Cookie ile Bağlan
                                        </button>

                                        <div class="collapse mt-3" id="sessionLoginForm">
                                            <div class="p-3 rounded-3" style="background:rgba(255,193,7,.06);border:1px solid rgba(255,193,7,.2);">

                                                
                                                <div class="mb-3 p-3 rounded-3" style="background:#fff3cd;border:1px solid #ffc107;">
                                                    <div class="fw-semibold small mb-2"><i class="bi bi-info-circle-fill text-warning me-1"></i>Cookie nasıl bulunur? (Chrome / Edge)</div>
                                                    <ol class="ps-3 mb-1 small">
                                                        <li class="mb-1"><a href="https://www.instagram.com" target="_blank" class="fw-semibold">instagram.com</a>'a tarayıcıdan giriş yapın.</li>
                                                        <li class="mb-1"><kbd>F12</kbd> → <strong>Application</strong> sekmesi → sol menüde <strong>Storage → Cookies</strong> → <code>https://www.instagram.com</code></li>
                                                        <li class="mb-1">Listede <strong><code>sessionid</code></strong> satırını bulun → <em>Value</em> sütunundaki uzun metni tamamını kopyalayın.<br>
                                                            <span class="text-muted" style="font-size:.7rem;">Örnek: <code>7776000%3AXXXXXXXXXXXXXXXXX%3A30%3A...</code></span>
                                                        </li>
                                                        <li><strong><code>ds_user_id</code></strong> satırını bulun → değerini kopyalayın (genellikle 10-15 haneli sayı).</li>
                                                    </ol>
                                                    <div class="small text-muted mt-1">
                                                        <i class="bi bi-lightbulb me-1"></i>
                                                        Firefox'ta: <kbd>F12</kbd> → <strong>Storage</strong> sekmesi → <strong>Cookies</strong>
                                                    </div>
                                                </div>

                                                <form method="POST" action="<?php echo e(route('instagram.private_login')); ?>" id="privateLoginFormEl">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="login_method" value="cookie">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Instagram Kullanıcı Adı</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text">@</span>
                                                            <input type="text" class="form-control" name="ig_username"
                                                                placeholder="kullanici_adi" autocomplete="off"
                                                                value="<?php echo e(old('ig_username')); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">
                                                            Hesap ID (ds_user_id)
                                                            <span class="text-muted fw-normal">— cookie'den kopyalayın</span>
                                                        </label>
                                                        <input type="text" class="form-control font-monospace" name="ig_account_id"
                                                            placeholder="12345678901" value="<?php echo e(old('ig_account_id')); ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">
                                                            Session ID
                                                            <span class="text-muted fw-normal">— cookie'den kopyalayın</span>
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="password" class="form-control font-monospace" name="ig_sessionid"
                                                                id="igSessionInput" placeholder="12345678901%3A..." autocomplete="off">
                                                            <button class="btn btn-outline-secondary" type="button" id="toggleIgSession">
                                                                <i class="bi bi-eye"></i>
                                                            </button>
                                                        </div>
                                                        <div class="form-text text-muted small">Session ID şifreli olarak saklanır, şifreniz sisteme girilmez.</div>
                                                    </div>
                                                    <button type="submit" class="btn btn-warning w-100" id="privateLoginBtn">
                                                        <i class="bi bi-link-45deg me-1"></i> Bağlan
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-secondary"
                                         style="width:44px;height:44px;background:rgba(108,117,125,.08);">
                                        <i class="bi bi-code-slash fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold mb-1">Manuel Yapılandırma <span class="badge bg-secondary ms-1" style="font-size:.65rem;">Gelişmiş</span></div>
                                        <div class="text-muted small mb-2">
                                            Meta Graph API Explorer'dan elde ettiğiniz hesap ID ve token'ı doğrudan girin.
                                        </div>
                                        <button class="btn btn-outline-secondary btn-sm" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#manualConfig">
                                            <i class="bi bi-gear me-1"></i> Manuel Yapılandır
                                        </button>

                                        <div class="collapse mt-3" id="manualConfig">
                                            <div class="p-3 rounded-3" style="background:var(--bs-light, #f8f9fa);border:1px solid var(--border);">
                                                <form method="POST" action="<?php echo e(route('user.settings.instagram.manual')); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Instagram Business Account ID</label>
                                                        <input type="text" name="instagram_user_id" class="form-control" placeholder="1784140..." required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Access Token</label>
                                                        <textarea name="instagram_access_token" class="form-control font-monospace" rows="3" placeholder="EAA..." required style="font-size:.75rem;"></textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-secondary w-100">
                                                        <i class="bi bi-save me-1"></i> Kaydet
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<!-- Add AI Key Modal -->
<div class="modal fade" id="addKeyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title fw-bold" style="font-size:1rem;">
                    <i class="fa-solid fa-key me-2 text-primary"></i>AI API Anahtarı Ekle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.8rem;">Servis</label>
                    <select class="form-select" id="newKeyProvider" style="font-size:.875rem;">
                        <?php $__currentLoopData = $supportedProviders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>"><?php echo e($info['name']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.8rem;">API Anahtarı</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="newKeyValue" placeholder="sk-..." style="font-size:.875rem;">
                        <button type="button" class="btn btn-outline-secondary" id="toggleKeyVisibility" style="font-size:.8rem;">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.8rem;">Etiket (İsteğe Bağlı)</label>
                    <input type="text" class="form-control" id="newKeyLabel" placeholder="Örn: Ana OpenAI Hesabım" style="font-size:.875rem;">
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                <button type="button" class="btn btn-primary" id="saveKeyBtn">
                    <i class="fa-solid fa-save me-1"></i> Kaydet
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// API Key Modal
document.getElementById('toggleKeyVisibility')?.addEventListener('click', function() {
    const inp = document.getElementById('newKeyValue');
    const icon = this.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
    else { inp.type = 'password'; icon.className = 'fa-solid fa-eye'; }
});

document.getElementById('saveKeyBtn')?.addEventListener('click', async function() {
    const provider = document.getElementById('newKeyProvider').value;
    const apiKey   = document.getElementById('newKeyValue').value;
    const label    = document.getElementById('newKeyLabel').value;

    if (!apiKey.trim()) { showToast('API anahtarı boş olamaz.', 'warning'); return; }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Kaydediliyor...';

    try {
        const resp = await fetch('<?php echo e(route("user.ai_keys.store")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ provider_name: provider, api_key: apiKey, label }),
        });
        const data = await resp.json();
        if (data.success) {
            showToast('API anahtarı eklendi!', 'success');
            (window.bootstrap || bootstrap).Modal.getInstance(document.getElementById('addKeyModal'))?.hide();
            setTimeout(() => location.reload(), 800);
        } else {
            showToast('Hata oluştu.', 'error');
        }
    } finally {
        this.disabled = false;
        this.innerHTML = '<i class="fa-solid fa-save me-1"></i> Kaydet';
    }
});

// Toggle key active (POST kullanıyoruz — IIS PATCH iletmeyebiliyor)
document.querySelectorAll('.toggle-key').forEach(sw => {
    sw.addEventListener('change', async function() {
        const id = this.dataset.keyId;
        try {
            const resp = await fetch(`/settings/ai-keys/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            });
            const data = await resp.json().catch(() => ({}));
            if (resp.ok && data.success) {
                showToast(this.checked ? 'Anahtar aktifleştirildi.' : 'Anahtar devre dışı bırakıldı.', 'info');
            } else {
                this.checked = !this.checked;
                showToast('İşlem yapılamadı. Sayfayı yenileyip tekrar deneyin.', 'error');
            }
        } catch (e) {
            this.checked = !this.checked;
            showToast('Ağ hatası. Sayfayı yenileyip tekrar deneyin.', 'error');
        }
    });
});

// Delete key (POST kullanıyoruz — IIS DELETE iletmeyebiliyor)
document.querySelectorAll('.delete-key').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.keyId;
        showConfirm('API Anahtarını Sil', 'Bu anahtarı silmek istediğinize emin misiniz?', async () => {
            try {
                const resp = await fetch(`/settings/ai-keys/${id}/delete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({}),
                });
                const data = await resp.json().catch(() => ({}));
                if (resp.ok && data.success) {
                    document.getElementById(`key-row-${id}`)?.remove();
                    showToast('Anahtar silindi.', 'success');
                } else {
                    showToast('Silinemedi. Sayfayı yenileyip tekrar deneyin.', 'error');
                }
            } catch (e) {
                showToast('Ağ hatası. Sayfayı yenileyip tekrar deneyin.', 'error');
            }
        }, 'danger');
    });
});

// URL hash navigation to AI Keys tab
if (window.location.hash === '#ai-keys') {
    const tab = document.querySelector('[href="#ai-keys"]');
    if (tab) new bootstrap.Tab(tab).show();
}

// Instagram session ID göster/gizle
document.getElementById('toggleIgSession')?.addEventListener('click', function () {
    const inp  = document.getElementById('igSessionInput');
    const icon = this.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; icon.className = 'bi bi-eye'; }
});

// Instagram şifre göster/gizle
document.getElementById('toggleIgPwd')?.addEventListener('click', function () {
    const inp  = document.getElementById('igPwdInput');
    const icon = this.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; icon.className = 'bi bi-eye'; }
});

// Şifre login formu gönderme — loading state
document.getElementById('pwdLoginForm')?.addEventListener('submit', function () {
    const btn  = document.getElementById('pwdLoginBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Bağlanıyor...';
});

// Instagram private login — yükleniyor göstergesi
document.getElementById('privateLoginFormEl')?.addEventListener('submit', function () {
    const btn = document.getElementById('privateLoginBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Bağlanıyor...';
    }
});

// Session kontrol et
document.getElementById('checkSessionBtn')?.addEventListener('click', async function () {
    const statusEl = document.getElementById('sessionStatus');
    this.disabled = true;
    statusEl.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    try {
        const res  = await fetch('<?php echo e(route("instagram.check_session")); ?>', {
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, Accept: 'application/json' }
        });
        const data = await res.json();
        if (data.valid === true) {
            statusEl.innerHTML = '<span class="badge bg-success"><i class="bi bi-check-lg me-1"></i>Aktif ve geçerli ✓</span>';
        } else if (data.unreachable) {
            statusEl.innerHTML = '<span class="badge bg-secondary" title="' + (data.error || '') + '"><i class="bi bi-question-circle me-1"></i>Doğrulanamadı — bağlantı kısıtlaması</span>';
        } else if (data.valid === false) {
            statusEl.innerHTML = '<span class="badge bg-danger"><i class="bi bi-x-lg me-1"></i>Oturum geçersiz — yeniden bağlanın</span>';
        } else {
            statusEl.innerHTML = '<span class="badge bg-secondary"><i class="bi bi-question-circle me-1"></i>Durum bilinmiyor</span>';
        }
    } catch {
        statusEl.innerHTML = '<span class="badge bg-warning text-dark"><i class="bi bi-wifi-off me-1"></i>Ağ hatası</span>';
    } finally {
        this.disabled = false;
    }
});

document.getElementById('logo-input')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('logo-preview').src = e.target.result;
            document.getElementById('logo-preview-wrapper').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
});

// Günlük içerik: Şimdi paylaş (test)
document.getElementById('dailyContentRunNowBtn')?.addEventListener('click', async function() {
    const btn = this;
    const resultEl = document.getElementById('dailyContentRunResult');
    const outputEl = document.getElementById('dailyContentRunOutput');
    btn.disabled = true;
    resultEl.style.display = 'block';
    resultEl.innerHTML = '<span class="text-muted">Çalıştırılıyor… AI görsel üretiyor, birkaç saniye sürebilir.</span>';
    outputEl.style.display = 'none';
    try {
        const resp = await fetch('<?php echo e(route("user.settings.daily_content.run_now")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
        });
        const data = await resp.json();
        resultEl.innerHTML = data.success
            ? '<span class="text-success">' + (data.message || 'Tamamlandı.') + '</span>'
            : '<span class="text-danger">' + (data.message || 'Hata.') + '</span>';
        if (data.output) {
            outputEl.textContent = data.output;
            outputEl.style.display = 'block';
        }
    } catch (e) {
        resultEl.innerHTML = '<span class="text-danger">İstek hatası: ' + e.message + '</span>';
    }
    btn.disabled = false;
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/settings/index.blade.php ENDPATH**/ ?>
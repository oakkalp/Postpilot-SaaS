
<?php $__env->startSection('title', 'Paketi Düzenle — ' . $subscription->name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Paketi Düzenle</h1>
        <p><?php echo e($subscription->name); ?> paketini güncelle</p>
    </div>
    <a href="<?php echo e(route('admin.subscriptions.index')); ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Geri
    </a>
</div>

<?php if($errors->any()): ?>
<div class="alert alert-danger">
    <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <form method="POST" action="<?php echo e(route('admin.subscriptions.update', $subscription->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-tag me-2 text-primary"></i>Paket Bilgileri</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Paket Adı *</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?php echo e(old('name', $subscription->name)); ?>"
                                   placeholder="Örn: Starter, Pro, Premium" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Paket Tipi *</label>
                            <select name="plan_type" class="form-select" style="font-size:.875rem;" required>
                                <?php $__currentLoopData = ['free'=>'Ücretsiz','own_key'=>'Kendi AI API Anahtarı','system_ai'=>'Sistem AI Servisleri','premium'=>'Premium (Hepsi)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('plan_type', $subscription->plan_type) === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Fiyat (₺)</label>
                            <input type="number" step="0.01" name="price" class="form-control"
                                   value="<?php echo e(old('price', $subscription->price)); ?>" min="0">
                            <div class="form-text" style="font-size:.7rem;">0 = Ücretsiz plan</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Süre (Gün)</label>
                            <input type="number" name="duration_days" class="form-control"
                                   value="<?php echo e(old('duration_days', $subscription->duration_days)); ?>" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Faturalama Döngüsü</label>
                            <select name="billing_cycle" class="form-select" style="font-size:.875rem;">
                                <?php $__currentLoopData = ['monthly'=>'Aylık','yearly'=>'Yıllık','lifetime'=>'Ömür Boyu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('billing_cycle', $subscription->billing_cycle) === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Sıra</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?php echo e(old('sort_order', $subscription->sort_order ?? 0)); ?>" min="0">
                            <div class="form-text" style="font-size:.7rem;">Düşük = Önce göster</div>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="isActive"
                                       <?php echo e(old('is_active', $subscription->is_active ?? true) ? 'checked' : ''); ?>>
                                <label class="form-check-label fw-semibold" for="isActive" style="font-size:.8rem;">Paketi Aktif Et</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-gauge me-2 text-primary"></i>İçerik Limitleri (Aylık)</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Post Limiti</label>
                            <input type="number" name="post_limit" class="form-control"
                                   value="<?php echo e(old('post_limit', $subscription->post_limit)); ?>" min="0">
                            <div class="form-text" style="font-size:.7rem;">0 = limitsiz</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Story Limiti</label>
                            <input type="number" name="story_limit" class="form-control"
                                   value="<?php echo e(old('story_limit', $subscription->story_limit)); ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Reels Limiti</label>
                            <input type="number" name="reel_limit" class="form-control"
                                   value="<?php echo e(old('reel_limit', $subscription->reel_limit ?? 0)); ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Carousel Limiti</label>
                            <input type="number" name="carousel_limit" class="form-control"
                                   value="<?php echo e(old('carousel_limit', $subscription->carousel_limit ?? 0)); ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">AI Text Üretme Limiti</label>
                            <input type="number" name="ai_generation_limit" class="form-control"
                                   value="<?php echo e(old('ai_generation_limit', $subscription->ai_generation_limit ?? 50)); ?>" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">AI Görsel Düzenleme Limiti</label>
                            <input type="number" name="ai_edit_limit" class="form-control"
                                   value="<?php echo e(old('ai_edit_limit', $subscription->ai_edit_limit ?? 20)); ?>" min="0">
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card mb-4 border-primary border-opacity-25">
                <div class="card-header" style="background:rgba(13,110,253,.06);">
                    <h6 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-toggle-on me-2"></i>Ek Özellikler</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Bu pakete dahil edilecek ek özellikleri seçin.</p>
                    <div class="row g-3">
                        
                        <div class="col-md-6">
                            <label class="d-flex align-items-start gap-3 p-3 rounded-3 border cursor-pointer"
                                style="cursor:pointer;transition:background .15s;"
                                onmouseover="this.style.background='rgba(13,110,253,.05)'"
                                onmouseout="this.style.background=''">
                                <input type="checkbox" name="has_welcome_dm" id="hasWelcomeDm" class="form-check-input mt-1"
                                    <?php echo e(old('has_welcome_dm', $subscription->has_welcome_dm ?? false) ? 'checked' : ''); ?>>
                                <div>
                                    <div class="fw-semibold" style="font-size:.875rem;">
                                        <i class="bi bi-chat-heart-fill text-primary me-1"></i>
                                        Karşılama DM Otomasyonu
                                    </div>
                                    <div class="text-muted" style="font-size:.75rem;">
                                        Yeni takipçilere otomatik kişiselleştirilmiş karşılama mesajı gönderme özelliği.
                                        Kullanıcı kendi mesaj şablonunu düzenleyebilir.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-robot me-2 text-primary"></i>İzin Verilen AI Servisleri</h6>
                </div>
                <div class="card-body">
                    <p class="text-secondary mb-3" style="font-size:.78rem;">Boş bırakılırsa tüm aktif sağlayıcılar kullanılabilir.</p>
                    <?php $allowedProviders = $subscription->allowed_ai_providers ?? []; ?>
                    <div class="row g-2">
                        <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-6">
                            <label class="d-flex align-items-center gap-2 p-2 rounded"
                                   style="border:1px solid var(--border);cursor:pointer;">
                                <input type="checkbox" name="allowed_ai_providers[]"
                                       value="<?php echo e($provider->id); ?>"
                                       <?php echo e(in_array($provider->id, (array)$allowedProviders) ? 'checked' : ''); ?>>
                                <span style="font-size:.8rem;font-weight:600;"><?php echo e($provider->name); ?></span>
                                <span class="text-secondary" style="font-size:.7rem;"><?php echo e($provider->provider_type); ?></span>
                            </label>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($providers->isEmpty()): ?>
                            <p class="text-muted small">Henüz AI sağlayıcısı tanımlanmamış.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-star me-2 text-primary"></i>Özellikler (Fiyatlandırma sayfası için)</h6>
                </div>
                <div class="card-body">
                    <div id="featuresList">
                        <?php $features = old('features', $subscription->features ?? []); ?>
                        <?php $__empty_1 = true; $__currentLoopData = (array)$features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="input-group mb-2 feature-row">
                            <input type="text" class="form-control" name="features[]"
                                   value="<?php echo e($feature); ?>" placeholder="Örn: 10 gönderi/ay" style="font-size:.875rem;">
                            <button type="button" class="btn btn-outline-danger remove-feature" style="font-size:.8rem;">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="input-group mb-2 feature-row">
                            <input type="text" class="form-control" name="features[]"
                                   placeholder="Örn: 10 gönderi/ay" style="font-size:.875rem;">
                            <button type="button" class="btn btn-outline-danger remove-feature" style="font-size:.8rem;">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="addFeature">
                        <i class="fa-solid fa-plus me-1"></i> Özellik Ekle
                    </button>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-gradient flex-grow-1">
                    <i class="fa-solid fa-save me-1"></i> Paketi Güncelle
                </button>
                <a href="<?php echo e(route('admin.subscriptions.index')); ?>" class="btn btn-outline-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('addFeature').addEventListener('click', function() {
    const row = document.createElement('div');
    row.className = 'input-group mb-2 feature-row';
    row.innerHTML = `<input type="text" class="form-control" name="features[]" placeholder="Özellik" style="font-size:.875rem;">
        <button type="button" class="btn btn-outline-danger remove-feature" style="font-size:.8rem;"><i class="fa-solid fa-minus"></i></button>`;
    document.getElementById('featuresList').appendChild(row);
    row.querySelector('.remove-feature').addEventListener('click', () => row.remove());
});
document.querySelectorAll('.remove-feature').forEach(b => b.addEventListener('click', () => b.closest('.feature-row').remove()));
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/subscriptions/edit.blade.php ENDPATH**/ ?>
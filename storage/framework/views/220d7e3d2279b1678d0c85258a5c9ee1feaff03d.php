
<?php $__env->startSection('title', 'Paket Yönetimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Paket Yönetimi</h1>
        <p>Abonelik planlarını, fiyatlandırmayı ve limitleri yönetin</p>
    </div>
    <a href="<?php echo e(route('admin.subscriptions.create')); ?>" class="btn btn-gradient btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Yeni Paket
    </a>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success mb-3"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<!-- Plan Tipleri Açıklama -->
<div class="row g-3 mb-4">
    <?php $__currentLoopData = [
        ['free',      'Ücretsiz Plan', 'Temel özellikler, admin\'den belirlenen aylık limit',     '#10b981', 'fa-gift'],
        ['own_key',   'Kendi API',     'Kullanıcı kendi AI API anahtarını ekler, aylık gönderi limiti tanımlanır', '#6366f1', 'fa-key'],
        ['system_ai', 'Sistem AI',     'Sistemin AI servislerini kullanır, paket bazlı ücretlendirme',             '#f59e0b', 'fa-robot'],
        ['premium',   'Premium',       'Tüm özellikler + kendi AI key + sistem AI + video/reels',  '#ef4444', 'fa-crown'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$type, $name, $desc, $color, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-3">
        <div class="card" style="border-left:3px solid <?php echo e($color); ?>;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="fa-solid <?php echo e($icon); ?>" style="color:<?php echo e($color); ?>;font-size:.875rem;"></i>
                    <span class="fw-bold" style="font-size:.8rem;"><?php echo e($name); ?></span>
                </div>
                <p class="text-secondary mb-0" style="font-size:.72rem;"><?php echo e($desc); ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<!-- Paketler Tablosu -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0" style="font-size:.8rem;">
                <thead style="background:var(--body-bg);">
                    <tr>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Paket</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Tip</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Fiyat</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Post</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Story</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Reel</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Süre</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Kullanıcı</th>
                        <th style="padding:12px 16px;font-size:.72rem;text-transform:uppercase;letter-spacing:.05em;color:var(--text-secondary);">Durum</th>
                        <th style="padding:12px 16px;font-size:.72rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $typeColors = ['free'=>'#10b981','own_key'=>'#6366f1','system_ai'=>'#f59e0b','premium'=>'#ef4444'];
                        $typeLabels = ['free'=>'Ücretsiz','own_key'=>'Kendi API','system_ai'=>'Sistem AI','premium'=>'Premium'];
                        $color = $typeColors[$sub->plan_type ?? 'system_ai'] ?? '#6366f1';
                        $userCount = $sub->users()->count();
                    ?>
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:14px 16px;">
                            <div class="fw-bold" style="font-size:.875rem;"><?php echo e($sub->name); ?></div>
                            <?php if($sub->features): ?>
                            <div class="text-secondary" style="font-size:.7rem;"><?php echo e(implode(' · ', array_slice($sub->features, 0, 2))); ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding:14px 16px;">
                            <span style="background:<?php echo e($color); ?>20;color:<?php echo e($color); ?>;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600;">
                                <?php echo e($typeLabels[$sub->plan_type ?? ''] ?? $sub->plan_type); ?>

                            </span>
                        </td>
                        <td style="padding:14px 16px;">
                            <span class="fw-semibold"><?php echo e($sub->formatted_price); ?></span>
                            <?php if($sub->billing_cycle === 'yearly'): ?>
                            <span class="badge bg-success ms-1" style="font-size:.6rem;">YILLIK</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold"><?php echo e($sub->post_limit ?: '∞'); ?></span>
                            <div class="text-secondary" style="font-size:.65rem;">/ay</div>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold"><?php echo e($sub->story_limit ?: '∞'); ?></span>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold"><?php echo e($sub->reel_limit ?: '∞'); ?></span>
                        </td>
                        <td style="padding:14px 16px;">
                            <?php echo e($sub->duration_days); ?> gün
                            <div class="text-secondary" style="font-size:.7rem;"><?php echo e($sub->billing_cycle === 'yearly' ? '365 gün' : '30 gün'); ?></div>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold" style="color:var(--primary);"><?php echo e($userCount); ?></span>
                        </td>
                        <td style="padding:14px 16px;">
                            <?php if($sub->is_active): ?>
                            <span style="color:#10b981;font-size:.75rem;"><i class="fa-solid fa-circle-dot me-1"></i>Aktif</span>
                            <?php else: ?>
                            <span style="color:var(--text-secondary);font-size:.75rem;"><i class="fa-solid fa-circle-dot me-1"></i>Pasif</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:14px 16px;">
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('admin.subscriptions.edit', $sub->id)); ?>"
                                   class="btn btn-sm btn-outline-primary" style="padding:4px 10px;font-size:.75rem;">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <?php if($userCount === 0): ?>
                                <form action="<?php echo e(route('admin.subscriptions.destroy', $sub->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="padding:4px 10px;font-size:.75rem;"
                                            data-confirm="Bu paketi silmek istediğinize emin misiniz?"
                                            data-confirm-title="Paketi Sil" data-confirm-type="danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="btn btn-sm btn-outline-secondary disabled" style="padding:4px 10px;font-size:.75rem;" title="<?php echo e($userCount); ?> aktif kullanıcı var">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            Henüz paket oluşturulmadı.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Free Plan Hızlı Ayar -->
<div class="card mt-4">
    <div class="card-header d-flex align-items-center gap-2">
        <i class="fa-solid fa-sliders text-primary"></i>
        <h6 class="fw-bold mb-0">Ücretsiz Plan Hızlı Ayarı</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="<?php echo e(route('admin.system_settings.update')); ?>" class="row g-3 align-items-end">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Aylık Ücretsiz Gönderi Limiti</label>
                <input type="number" class="form-control" name="free_monthly_post_limit" min="0"
                       value="<?php echo e(\App\Models\Setting::where('key','free_monthly_post_limit')->value('value') ?? 3); ?>">
                <div class="form-text" style="font-size:.72rem;">Bu rakam, paketin olmayan tüm kullanıcılara uygulanır.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Aylık Ücretsiz Story Limiti</label>
                <input type="number" class="form-control" name="free_monthly_story_limit" min="0"
                       value="<?php echo e(\App\Models\Setting::where('key','free_monthly_story_limit')->value('value') ?? 3); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-save me-1"></i> Kaydet
                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/subscriptions/index.blade.php ENDPATH**/ ?>
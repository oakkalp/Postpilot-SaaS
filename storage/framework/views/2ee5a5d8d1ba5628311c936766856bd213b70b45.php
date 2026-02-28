<?php $__env->startSection('title', 'Paketler & Fiyatlandırma'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">


<div class="d-flex align-items-start justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">
            <i class="fa-solid fa-crown text-warning me-2"></i>Paketler & Fiyatlandırma
        </h1>
        <p class="text-muted mb-0">İşletmenize uygun paketi seçin, anında aktifleştirilir.</p>
    </div>
    <?php if($currentPlan): ?>
    <div class="d-flex align-items-center gap-2 mt-1">
        <span class="badge fs-6 py-2 px-3 bg-success bg-opacity-10 text-success border border-success border-opacity-25">
            <i class="fa-solid fa-check-circle me-1"></i>Aktif: <?php echo e($currentPlan->name); ?>

        </span>
    </div>
    <?php endif; ?>
</div>

<?php if(session('success')): ?>
<div class="alert alert-success d-flex align-items-center gap-2 mb-4">
    <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

</div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
    <i class="fa-solid fa-circle-xmark"></i> <?php echo e(session('error')); ?>

</div>
<?php endif; ?>


<div class="d-flex justify-content-center mb-5">
    <div class="d-inline-flex rounded-3 p-1 border bg-light gap-1">
        <button class="btn btn-sm rounded-2 cycle-btn active px-4" data-cycle="monthly">
            <i class="fa-solid fa-calendar-day me-1"></i>Aylık
        </button>
        <button class="btn btn-sm rounded-2 cycle-btn px-4" data-cycle="yearly">
            <i class="fa-solid fa-calendar me-1"></i>Yıllık
            <span class="badge ms-1 bg-success bg-opacity-15 text-success" style="font-size:.65rem;">%20 İndirim</span>
        </button>
        <button class="btn btn-sm rounded-2 cycle-btn px-4" data-cycle="lifetime">
            <i class="fa-solid fa-infinity me-1"></i>Ömür Boyu
            <span class="badge ms-1 bg-warning bg-opacity-15 text-warning" style="font-size:.65rem;">En İyi Değer</span>
        </button>
    </div>
</div>

<style>
.cycle-btn { color: #6b7280; background: transparent; border: none; transition: all .2s; }
.cycle-btn.active { background: #fff; color: #111827; box-shadow: 0 1px 4px rgba(0,0,0,.12); }

.plan-card {
    border-radius: 16px;
    border: 1.5px solid #e5e7eb;
    background: #fff;
    padding: 28px 24px;
    transition: all .25s;
    position: relative;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.plan-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,.1); }
.plan-card.featured {
    border-color: var(--bs-primary, #6366f1);
    box-shadow: 0 0 0 3px rgba(99,102,241,.12);
}
.plan-card.is-current { border-color: #10b981; }
.plan-price-num { font-size: 2.8rem; font-weight: 800; line-height: 1; letter-spacing: -1px; }
.plan-price-currency { font-size: 1.3rem; font-weight: 700; vertical-align: top; margin-top: 6px; display: inline-block; }
.plan-price-period { font-size: .8rem; font-weight: 400; color: #9ca3af; }
.plan-feature-item { display: flex; align-items: flex-start; gap: 10px; padding: 5px 0; font-size: .875rem; }
.plan-feature-item .fi { width: 18px; text-align: center; flex-shrink: 0; margin-top: 1px; }
.price-monthly, .price-yearly, .price-lifetime { display: none; }
.price-monthly.active, .price-yearly.active, .price-lifetime.active { display: block; }
</style>


<?php if($plans->isEmpty()): ?>
<div class="text-center py-5 text-muted">
    <i class="fa-solid fa-box-open fs-1 d-block mb-3 opacity-25"></i>
    <p>Henüz aktif paket tanımlanmamış.</p>
    <a href="<?php echo e(route('admin.subscriptions.create')); ?>" class="btn btn-primary">Paket Oluştur</a>
</div>
<?php else: ?>
<div class="row g-4 mb-5 justify-content-center">
    <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $isCurrent  = $currentPlan && $currentPlan->id === $plan->id;
        // En pahalı ücretli plan "önerilen" olarak işaretle (ya da admin sort_order=1 olanı)
        $isFeatured = !$isCurrent && $plan->sort_order == 1 && $plan->price > 0;

        $priceMonthly  = (float)($plan->price ?? 0);
        $priceYearly   = (float)($plan->price_yearly ?? round($priceMonthly * 10, 2));
        $priceLifetime = (float)($plan->price_lifetime ?? round($priceMonthly * 24, 2));

        // Paket özellikleri — DB'den gelen features array + sistem özellikleri
        $dbFeatures  = (array)($plan->features ?? []);
        $planType    = $plan->plan_type ?? 'free';
    ?>
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="plan-card <?php echo e($isFeatured ? 'featured' : ''); ?> <?php echo e($isCurrent ? 'is-current' : ''); ?>">

            
            <?php if($isCurrent): ?>
            <span class="badge bg-success position-absolute top-0 end-0 m-3" style="font-size:.7rem;">
                <i class="fa-solid fa-check me-1"></i>Aktif Planınız
            </span>
            <?php elseif($isFeatured): ?>
            <span class="badge bg-primary position-absolute top-0 end-0 m-3" style="font-size:.7rem;">
                ⭐ Önerilen
            </span>
            <?php endif; ?>

            
            <h4 class="fw-bold mb-1" style="font-size:1.15rem;"><?php echo e($plan->name); ?></h4>
            <p class="text-muted small mb-3" style="min-height:2.4em;">
                <?php echo e($plan->description ?: ($priceMonthly == 0 ? 'Temel özelliklerle ücretsiz başlayın.' : ucfirst($planType) . ' plan')); ?>

            </p>

            
            <div class="mb-3">
                
                <div class="price-monthly active">
                    <?php if($priceMonthly == 0): ?>
                        <div class="plan-price-num text-success">Ücretsiz</div>
                        <div class="plan-price-period">sonsuza kadar</div>
                    <?php else: ?>
                        <div class="plan-price-num">
                            <span class="plan-price-currency">₺</span><?php echo e(number_format($priceMonthly, 0, ',', '.')); ?>

                        </div>
                        <div class="plan-price-period">/ay</div>
                    <?php endif; ?>
                </div>
                
                <div class="price-yearly">
                    <div class="plan-price-num">
                        <span class="plan-price-currency">₺</span><?php echo e(number_format($priceYearly, 0, ',', '.')); ?>

                    </div>
                    <div class="plan-price-period">/yıl</div>
                    <?php if($priceMonthly > 0): ?>
                    <div class="text-success small mt-1">
                        <i class="fa-solid fa-tag me-1"></i>
                        ₺<?php echo e(number_format(($priceMonthly * 12) - $priceYearly, 0, ',', '.')); ?> tasarruf
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="price-lifetime">
                    <div class="plan-price-num">
                        <span class="plan-price-currency">₺</span><?php echo e(number_format($priceLifetime, 0, ',', '.')); ?>

                    </div>
                    <div class="plan-price-period">tek seferlik</div>
                    <div class="text-warning small mt-1">
                        <i class="fa-solid fa-infinity me-1"></i>Ömür boyu erişim
                    </div>
                </div>
            </div>

            <hr class="my-3">

            
            <div class="mb-4 flex-grow-1">

                
                <?php $postLimit = $plan->post_limit ?? 0; ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-image text-primary"></i></span>
                    <span>
                        <?php if($postLimit == 0 || $postLimit >= 9999): ?>
                            <strong>Sınırsız</strong> gönderi/ay
                        <?php else: ?>
                            <strong><?php echo e($postLimit); ?></strong> gönderi/ay
                        <?php endif; ?>
                    </span>
                </div>

                
                <?php if(($plan->story_limit ?? 0) > 0): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-circle-dot text-info"></i></span>
                    <span>
                        <?php if($plan->story_limit >= 9999): ?>
                            <strong>Sınırsız</strong> story
                        <?php else: ?>
                            <strong><?php echo e($plan->story_limit); ?></strong> story/ay
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>

                
                <?php if(($plan->reel_limit ?? 0) > 0): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-film text-danger"></i></span>
                    <span>
                        <?php if($plan->reel_limit >= 9999): ?>
                            <strong>Sınırsız</strong> Reels
                        <?php else: ?>
                            <strong><?php echo e($plan->reel_limit); ?></strong> Reels/ay
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>

                
                <?php if(($plan->carousel_limit ?? 0) > 0): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-layer-group text-warning"></i></span>
                    <span>
                        <?php if($plan->carousel_limit >= 9999): ?>
                            <strong>Sınırsız</strong> Carousel
                        <?php else: ?>
                            <strong><?php echo e($plan->carousel_limit); ?></strong> Carousel/ay
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>

                
                <?php if(($plan->ai_generation_limit ?? 0) > 0): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-wand-magic-sparkles text-purple" style="color:#8b5cf6;"></i></span>
                    <span>
                        <?php if($plan->ai_generation_limit >= 9999): ?>
                            <strong>Sınırsız</strong> AI Görsel Üretimi
                        <?php else: ?>
                            <strong><?php echo e($plan->ai_generation_limit); ?></strong> AI Görsel Üretimi
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>

                
                <?php if(($plan->ai_edit_limit ?? 0) > 0): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-paintbrush" style="color:#ec4899;"></i></span>
                    <span>
                        <?php if($plan->ai_edit_limit >= 9999): ?>
                            <strong>Sınırsız</strong> AI Görsel Düzenleme
                        <?php else: ?>
                            <strong><?php echo e($plan->ai_edit_limit); ?></strong> AI Görsel Düzenleme
                        <?php endif; ?>
                    </span>
                </div>
                <?php endif; ?>

                
                <?php if(in_array($planType, ['own_key', 'premium'])): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-key text-success"></i></span>
                    <span>Kendi AI API Key'i kullan</span>
                </div>
                <?php endif; ?>

                
                <?php if(in_array($planType, ['system_ai', 'premium'])): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-robot text-primary"></i></span>
                    <span>Sistem AI (Grok, GPT-4, Gemini)</span>
                </div>
                <?php endif; ?>

                
                <?php if($plan->has_welcome_dm): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="bi bi-chat-heart-fill text-primary"></i></span>
                    <span><strong>Karşılama DM</strong> Otomasyonu</span>
                </div>
                <?php endif; ?>

                
                <?php $__currentLoopData = $dbFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(!empty(trim($feat))): ?>
                <div class="plan-feature-item">
                    <span class="fi"><i class="fa-solid fa-check text-success"></i></span>
                    <span><?php echo e($feat); ?></span>
                </div>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

            
            <?php if($isCurrent): ?>
                <button class="btn btn-outline-success w-100 mt-auto" disabled>
                    <i class="fa-solid fa-check me-1"></i>Aktif Planınız
                </button>
            <?php elseif($priceMonthly == 0): ?>
                <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-primary w-100 mt-auto">
                    Ücretsiz Başla
                </a>
            <?php else: ?>
                
                <?php if(config('services.iyzico.api_key')): ?>
                    <button class="btn <?php echo e($isFeatured ? 'btn-primary' : 'btn-outline-primary'); ?> w-100 mt-auto iyzico-btn"
                            data-plan-id="<?php echo e($plan->id); ?>"
                            data-plan-name="<?php echo e($plan->name); ?>">
                        <i class="fa-solid fa-credit-card me-1"></i>
                        <span class="btn-text-monthly">Aylık Başla</span>
                        <span class="btn-text-yearly d-none">Yıllık Başla</span>
                        <span class="btn-text-lifetime d-none">Şimdi Al</span>
                    </button>
                <?php else: ?>
                    <button class="btn <?php echo e($isFeatured ? 'btn-primary' : 'btn-outline-primary'); ?> w-100 mt-auto checkout-btn"
                            data-plan-id="<?php echo e($plan->id); ?>"
                            data-plan-name="<?php echo e($plan->name); ?>">
                        <i class="fa-solid fa-credit-card me-1"></i>
                        <span class="btn-text-monthly">Aylık Başla</span>
                        <span class="btn-text-yearly d-none">Yıllık Başla</span>
                        <span class="btn-text-lifetime d-none">Şimdi Al</span>
                    </button>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>


<?php if($payments->count() > 0): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom py-3">
        <h6 class="mb-0 fw-semibold">
            <i class="fa-solid fa-receipt me-2 text-primary"></i>Ödeme Geçmişi
        </h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0" style="font-size:.875rem;">
            <thead>
                <tr class="text-muted" style="font-size:.78rem;">
                    <th class="px-3 py-2">Paket</th>
                    <th class="py-2">Tutar</th>
                    <th class="py-2">Dönem</th>
                    <th class="py-2">Durum</th>
                    <th class="py-2">Tarih</th>
                    <th class="py-2">Fatura</th>
                </tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="px-3 py-2 fw-medium"><?php echo e($pay->subscription->name ?? '—'); ?></td>
                <td class="py-2"><?php echo e($pay->amount_formatted ?? ('₺' . number_format($pay->amount, 2, ',', '.'))); ?></td>
                <td class="py-2 text-capitalize"><?php echo e($pay->billing_cycle ?? '—'); ?></td>
                <td class="py-2">
                    <span class="badge rounded-pill
                        <?php echo e($pay->status === 'paid' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger'); ?>">
                        <?php echo e($pay->status === 'paid' ? 'Ödendi' : ucfirst($pay->status)); ?>

                    </span>
                </td>
                <td class="py-2 text-muted small"><?php echo e($pay->paid_at ? $pay->paid_at->format('d.m.Y') : '—'); ?></td>
                <td class="py-2">
                    <a href="<?php echo e(route('invoice.show', $pay->id)); ?>" target="_blank"
                        class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:.75rem;">
                        <i class="fa-solid fa-file-invoice me-1"></i>Fatura
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>


<form id="checkoutForm" action="" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="billing_cycle" id="checkoutCycle" value="monthly">
</form>


<form id="iyzicoForm" action="" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="billing_cycle" id="iyzicoCycle" value="monthly">
</form>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    let activeCycle = 'monthly';

    // Cycle toggle
    document.querySelectorAll('.cycle-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            activeCycle = this.dataset.cycle;
            document.querySelectorAll('.cycle-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            document.querySelectorAll('.price-monthly, .price-yearly, .price-lifetime')
                .forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.price-' + activeCycle)
                .forEach(el => el.classList.add('active'));

            document.querySelectorAll('.btn-text-monthly, .btn-text-yearly, .btn-text-lifetime')
                .forEach(el => el.classList.add('d-none'));
            document.querySelectorAll('.btn-text-' + activeCycle)
                .forEach(el => el.classList.remove('d-none'));
        });
    });

    // Stripe Checkout
    document.querySelectorAll('.checkout-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const planId = this.dataset.planId;
            const form   = document.getElementById('checkoutForm');
            form.action  = '/billing/' + planId + '/checkout';
            document.getElementById('checkoutCycle').value = activeCycle;
            this.disabled = true;
            this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Yönlendiriliyor...';
            form.submit();
        });
    });

    // İyzico Checkout
    document.querySelectorAll('.iyzico-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const planId = this.dataset.planId;
            const form   = document.getElementById('iyzicoForm');
            form.action  = '/billing/' + planId + '/iyzico-checkout';
            document.getElementById('iyzicoCycle').value = activeCycle;
            this.disabled = true;
            this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Yönlendiriliyor...';
            form.submit();
        });
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/billing/plans.blade.php ENDPATH**/ ?>
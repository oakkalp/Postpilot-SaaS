<?php $__env->startSection('title', 'Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header mb-4">
    <div>
        <h1><i class="fa-solid fa-chart-mixed me-2 text-primary"></i>Analytics</h1>
        <p class="text-secondary">Instagram içeriklerinizin performans istatistikleri</p>
    </div>
    <?php if(Auth::user()->instagram_account_id): ?>
    <a href="<?php echo e(route('analytics.refresh')); ?>" class="btn btn-outline-primary btn-sm">
        <i class="fa-solid fa-rotate me-1"></i> Verileri Güncelle
    </a>
    <?php endif; ?>
</div>


<?php if(!Auth::user()->instagram_account_id): ?>
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
    <i class="fa-brands fa-instagram fa-2x" style="color:#f59e0b;"></i>
    <div>
        <strong>Instagram hesabınız bağlı değil.</strong>
        Analytics verilerini görmek için Instagram hesabınızı bağlayın.
        <a href="<?php echo e(route('instagram.connect')); ?>" class="ms-2 btn btn-warning btn-sm">Şimdi Bağla</a>
    </div>
</div>
<?php endif; ?>


<div class="row g-3 mb-4">
    <div class="col-6 col-xl-2">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fa-solid fa-eye"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->total_impressions ?? 0)); ?></div>
            <div class="stat-label">Toplam Gösterim</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->total_reach ?? 0)); ?></div>
            <div class="stat-label">Toplam Erişim</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fa-solid fa-heart"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->total_likes ?? 0)); ?></div>
            <div class="stat-label">Beğeni</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card purple">
            <div class="stat-icon"><i class="fa-solid fa-comment"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->total_comments ?? 0)); ?></div>
            <div class="stat-label">Yorum</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card" style="--stat-color: #ec4899;">
            <div class="stat-icon"><i class="fa-solid fa-bookmark"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->total_saves ?? 0)); ?></div>
            <div class="stat-label">Kaydetme</div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="stat-card" style="--stat-color: #06b6d4;">
            <div class="stat-icon"><i class="fa-solid fa-percent"></i></div>
            <div class="stat-value"><?php echo e(number_format($totals->avg_engagement ?? 0, 1)); ?>%</div>
            <div class="stat-label">Ort. Etkileşim</div>
        </div>
    </div>
</div>


<?php if(!empty($accountInsights)): ?>
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="fa-brands fa-instagram me-2" style="color:#ec4899;"></i>Hesap İstatistikleri (Son 30 Gün)</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <?php $__currentLoopData = $accountInsights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <div class="text-secondary small"><?php echo e(ucwords(str_replace('_', ' ', $key))); ?></div>
                <div class="fw-bold fs-5"><?php echo e(number_format($value)); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="fa-solid fa-chart-area me-2 text-primary"></i>Erişim Trendi (Son 30 Gün)</h6>
            </div>
            <div class="card-body" style="height: 240px; position: relative;">
                <canvas id="reachChart"></canvas>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="fa-solid fa-trophy me-2 text-warning"></i>En İyi Gönderiler</h6>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $topPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $analytic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $post = $analytic->post; ?>
                <?php if($post): ?>
                <div class="d-flex align-items-center gap-3 px-3 py-2"
                     style="border-bottom: 1px solid var(--border);">
                    <?php
                        $imgSrc = $post->ai_generated_image
                            ? (filter_var($post->ai_generated_image, FILTER_VALIDATE_URL)
                                ? $post->ai_generated_image
                                : asset('storage/' . $post->ai_generated_image))
                            : ($post->original_image ? asset('storage/' . $post->original_image) : null);
                    ?>
                    <?php if($imgSrc): ?>
                        <img src="<?php echo e($imgSrc); ?>" class="rounded" style="width:40px;height:40px;object-fit:cover;flex-shrink:0;" alt="">
                    <?php else: ?>
                        <div class="rounded d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:var(--body-bg);">
                            <i class="fa-solid fa-image text-secondary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="flex-1 overflow-hidden">
                        <div class="text-truncate small fw-medium"><?php echo e(Str::limit($post->caption ?? 'Başlıksız', 30)); ?></div>
                        <div class="text-secondary" style="font-size:.72rem;">
                            <i class="fa-solid fa-heart me-1 text-danger"></i><?php echo e($analytic->likes_count); ?>

                            <i class="fa-solid fa-users ms-2 me-1 text-primary"></i><?php echo e(number_format($analytic->reach)); ?>

                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-bold small" style="color:var(--success);"><?php echo e($analytic->engagement_rate); ?>%</div>
                        <div class="text-secondary" style="font-size:.65rem;">etkileşim</div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-5 text-secondary">
                    <i class="fa-solid fa-chart-pie fa-2x mb-2 d-block" style="opacity:.2;"></i>
                    <div class="small">Henüz analytics verisi yok.</div>
                    <?php if(Auth::user()->instagram_account_id): ?>
                    <div class="small mt-1">İçerik yayınlayın, veriler otomatik güncellenir.</div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0"><i class="fa-solid fa-table me-2 text-info"></i>Gönderi Performans Tablosu</h6>
        <span class="text-secondary small">Son <?php echo e($recentAnalytics->count()); ?> gönderi</span>
    </div>
    <div class="card-body p-0">
        <?php if($recentAnalytics->isEmpty()): ?>
        <div class="text-center py-5 text-secondary">
            <i class="fa-solid fa-inbox fa-2x mb-3 d-block" style="opacity:.2;"></i>
            Analytics verisi henüz yok. Gönderiler yayınlandıkça otomatik toplanır.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:.85rem;">
                <thead>
                    <tr style="border-color: var(--border); color: var(--text-secondary); font-size:.75rem;">
                        <th class="px-3 py-2">Gönderi</th>
                        <th class="py-2 text-center">Gösterim</th>
                        <th class="py-2 text-center">Erişim</th>
                        <th class="py-2 text-center"><i class="fa-solid fa-heart text-danger"></i></th>
                        <th class="py-2 text-center"><i class="fa-solid fa-comment text-primary"></i></th>
                        <th class="py-2 text-center"><i class="fa-solid fa-bookmark text-warning"></i></th>
                        <th class="py-2 text-center">Etkileşim</th>
                        <th class="py-2 text-center">Güncelleme</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $recentAnalytics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $p = $a->post; ?>
                <?php if($p): ?>
                <tr style="border-color: var(--border);">
                    <td class="px-3 py-2">
                        <div class="d-flex align-items-center gap-2">
                            <?php
                                $src = $p->ai_generated_image
                                    ? (filter_var($p->ai_generated_image, FILTER_VALIDATE_URL) ? $p->ai_generated_image : asset('storage/'.$p->ai_generated_image))
                                    : ($p->original_image ? asset('storage/'.$p->original_image) : null);
                            ?>
                            <?php if($src): ?>
                                <img src="<?php echo e($src); ?>" class="rounded" style="width:32px;height:32px;object-fit:cover;" alt="">
                            <?php endif; ?>
                            <div>
                                <div class="text-truncate fw-medium" style="max-width:180px;"><?php echo e(Str::limit($p->caption ?? 'Başlıksız', 30)); ?></div>
                                <div class="text-secondary" style="font-size:.7rem;"><?php echo e($p->published_at ? $p->published_at->format('d.m.Y') : '—'); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-2 text-center"><?php echo e(number_format($a->impressions)); ?></td>
                    <td class="py-2 text-center"><?php echo e(number_format($a->reach)); ?></td>
                    <td class="py-2 text-center"><?php echo e(number_format($a->likes_count)); ?></td>
                    <td class="py-2 text-center"><?php echo e(number_format($a->comments_count)); ?></td>
                    <td class="py-2 text-center"><?php echo e(number_format($a->saves_count)); ?></td>
                    <td class="py-2 text-center">
                        <span class="badge"
                              style="background: <?php echo e($a->engagement_rate >= 3 ? 'rgba(16,185,129,0.1)' : 'rgba(100,116,139,0.1)'); ?>;
                                     color: <?php echo e($a->engagement_rate >= 3 ? 'var(--success)' : 'var(--text-secondary)'); ?>;">
                            <?php echo e($a->engagement_rate); ?>%
                        </span>
                    </td>
                    <td class="py-2 text-center text-secondary" style="font-size:.72rem;">
                        <?php echo e($a->fetched_at ? $a->fetched_at->diffForHumans() : '—'); ?>

                    </td>
                </tr>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function() {
    const labels = <?php echo json_encode($reachLabels, 15, 512) ?>;
    const data   = <?php echo json_encode($reachData, 15, 512) ?>;

    const ctx = document.getElementById('reachChart')?.getContext('2d');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Erişim',
                data: data,
                backgroundColor: 'rgba(99,102,241,0.5)',
                borderColor: '#6366f1',
                borderWidth: 1,
                borderRadius: 4,
            }]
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
                    ticks: { color: '#666', font: { size: 10 }, maxTicksLimit: 10 }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.04)' },
                    ticks: { color: '#666', font: { size: 10 } }
                }
            }
        }
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/analytics/index.blade.php ENDPATH**/ ?>
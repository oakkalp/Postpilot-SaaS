
<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('head'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Sistemin genel durumu ve kullanıcı istatistikleri</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-users me-1"></i> Kullanıcılar
        </a>
        <a href="<?php echo e(route('admin.system_settings.index')); ?>" class="btn btn-gradient btn-sm">
            <i class="fa-solid fa-robot me-1"></i> AI Ayarları
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-value"><?php echo e(number_format($totalUsers)); ?></div>
            <div class="stat-label">Toplam Kullanıcı</div>
            <div class="stat-change">
                <span class="text-success"><i class="fa-solid fa-arrow-trend-up me-1"></i>+<?php echo e($recentUsers->count()); ?> bu ay</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fa-solid fa-turkish-lira-sign"></i></div>
            <div class="stat-value"><?php echo e(number_format($revenue, 0, ',', '.')); ?>₺</div>
            <div class="stat-label">Toplam Gelir</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
            <div class="stat-value"><?php echo e($totalSubscriptions); ?></div>
            <div class="stat-label">Aktif Abonelik</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fa-solid fa-images"></i></div>
            <div class="stat-value"><?php echo e(number_format($totalPosts)); ?></div>
            <div class="stat-label">Toplam Gönderi</div>
        </div>
    </div>
</div>

<!-- Charts + Quick Actions -->
<div class="row g-3 mb-4">

    <!-- Kullanıcı Büyüme Grafiği (Placeholder) -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fa-solid fa-chart-line me-2 text-primary"></i>Kullanıcı Aktivitesi</h6>
                <span class="text-secondary" style="font-size:.75rem;">Son 7 gün</span>
            </div>
            <div class="card-body">
                <canvas id="activityChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Hızlı İşlemler -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h6><i class="fa-solid fa-bolt me-2 text-warning"></i>Hızlı İşlemler</h6>
            </div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Kullanıcı Yönetimi
                </a>
                <a href="<?php echo e(route('admin.subscriptions.create')); ?>" class="btn btn-success d-flex align-items-center gap-2">
                    <i class="fa-solid fa-plus-circle"></i> Yeni Paket Oluştur
                </a>
                <a href="<?php echo e(route('admin.system_settings.index')); ?>" class="btn btn-outline-primary d-flex align-items-center gap-2">
                    <i class="fa-solid fa-robot"></i> AI Servis Yapılandır
                </a>
                <a href="<?php echo e(route('admin.logs.index')); ?>" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <i class="fa-solid fa-scroll"></i> Sistem Logları
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Son Kullanıcılar + Sistem Durumu -->
<div class="row g-3">

    <!-- Son Kayıt Olan Kullanıcılar -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6><i class="fa-solid fa-user-clock me-2 text-info"></i>Son Kayıt Olan Kullanıcılar</h6>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-sm btn-link p-0 text-secondary" style="font-size:.75rem;">Tümünü Gör →</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Kullanıcı</th>
                                <th>Rol</th>
                                <th>Paket</th>
                                <th>Kayıt Tarihi</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;color:#fff;flex-shrink:0;">
                                            <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:.8rem;"><?php echo e($user->name); ?></div>
                                            <div class="text-secondary" style="font-size:.72rem;"><?php echo e($user->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if($user->role === 'admin' || $user->role === 'super_admin'): ?>
                                        <span class="badge bg-warning text-dark" style="font-size:.7rem;">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary" style="font-size:.7rem;">Kullanıcı</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($user->subscription): ?>
                                        <span class="badge" style="background:rgba(99,102,241,0.1);color:var(--primary);font-size:.7rem;"><?php echo e($user->subscription->name); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary" style="font-size:.7rem;">Free</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="text-secondary" style="font-size:.78rem;"><?php echo e($user->created_at->diffForHumans()); ?></span></td>
                                <td>
                                    <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="btn btn-sm btn-link p-0 text-secondary">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sistem Durumu -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6><i class="fa-solid fa-server me-2 text-success"></i>Sistem Durumu</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);">
                    <div style="font-size:.8rem;"><i class="fa-solid fa-circle text-success me-2" style="font-size:.55rem;"></i>Laravel API</div>
                    <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Çalışıyor</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);">
                    <div style="font-size:.8rem;"><i class="fa-solid fa-circle text-success me-2" style="font-size:.55rem;"></i>Veritabanı</div>
                    <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Bağlı</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--border);">
                    <div style="font-size:.8rem;"><i class="fa-solid fa-circle text-warning me-2" style="font-size:.55rem;"></i>AI Servisleri</div>
                    <span class="badge bg-warning-subtle text-warning" style="font-size:.7rem;">Yapılandır</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <div style="font-size:.8rem;"><i class="fa-solid fa-circle text-success me-2" style="font-size:.55rem;"></i>Depolama</div>
                    <span class="badge bg-success-subtle text-success" style="font-size:.7rem;">Aktif</span>
                </div>

                <div class="mt-3 p-3 text-center rounded-3" style="background: var(--body-bg);">
                    <div class="text-secondary" style="font-size:.72rem;">Sunucu Zamanı</div>
                    <div class="fw-bold" style="font-size:.875rem;"><?php echo e(now()->format('d.m.Y H:i')); ?></div>
                    <div class="text-secondary" style="font-size:.72rem;"><?php echo e(config('app.timezone', 'UTC')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
const ctx = document.getElementById('activityChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(collect(range(6, 0, -1))->map(fn($d) => now()->subDays($d)->format('d M'))) ?>,
        datasets: [{
            label: 'Yeni Kullanıcı',
            data: [2, 4, 3, 6, 5, 8, <?php echo e($recentUsers->count()); ?>],
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,0.08)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#6366f1',
            pointRadius: 4,
        }, {
            label: 'Gönderi',
            data: [5, 8, 6, 10, 9, 12, 15],
            borderColor: '#10b981',
            backgroundColor: 'rgba(16,185,129,0.05)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#10b981',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { font: { size: 11 }, padding: 16 }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: { font: { size: 11 } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 } }
            }
        }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
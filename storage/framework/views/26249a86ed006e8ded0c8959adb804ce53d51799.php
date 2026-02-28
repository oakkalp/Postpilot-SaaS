<header id="topbar">
    <!-- Sidebar Toggle -->
    <button class="topbar-toggle sidebar-toggle-btn" title="Menüyü Aç/Kapat">
        <i class="fa-solid fa-bars"></i>
    </button>

    <!-- Breadcrumb -->
    <div class="topbar-breadcrumb d-none d-md-block">
        <?php if(request()->routeIs('home')): ?>
            <span class="text-secondary small">İyi günler,</span>
            <span class="current-page ms-1"><?php echo e(Auth::user()->name); ?> 👋</span>
        <?php elseif(request()->routeIs('posts.create_advanced')): ?>
            <span class="text-secondary small">İçerik /</span>
            <span class="current-page ms-1">Fotoğraf Düzenle</span>
        <?php elseif(request()->routeIs('posts.create')): ?>
            <span class="text-secondary small">İçerik /</span>
            <span class="current-page ms-1">Yeni Gönderi</span>
        <?php elseif(request()->routeIs('posts.bulk_create')): ?>
            <span class="text-secondary small">İçerik /</span>
            <span class="current-page ms-1">AI Fabrikası</span>
        <?php elseif(request()->routeIs('posts.index')): ?>
            <span class="text-secondary small">Yönetim /</span>
            <span class="current-page ms-1">Gönderilerim</span>
        <?php elseif(request()->routeIs('admin.dashboard')): ?>
            <span class="text-secondary small">Admin /</span>
            <span class="current-page ms-1">Dashboard</span>
        <?php elseif(request()->routeIs('admin.users.*')): ?>
            <span class="text-secondary small">Admin /</span>
            <span class="current-page ms-1">Kullanıcılar</span>
        <?php elseif(request()->routeIs('admin.subscriptions.*')): ?>
            <span class="text-secondary small">Admin /</span>
            <span class="current-page ms-1">Paketler</span>
        <?php elseif(request()->routeIs('admin.system_settings.*')): ?>
            <span class="text-secondary small">Admin /</span>
            <span class="current-page ms-1">AI Ayarları</span>
        <?php else: ?>
            <span class="current-page"><?php echo e(config('app.name')); ?></span>
        <?php endif; ?>
    </div>

    <!-- Topbar Actions -->
    <div class="topbar-actions ms-auto">

        <!-- Quick Create -->
        <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-gradient btn-sm d-none d-md-flex align-items-center gap-2 me-2">
            <i class="fa-solid fa-plus"></i>
            <span>Yeni İçerik</span>
        </a>

        <!-- Dark/Light Mode Toggle -->
        <button id="themeToggleBtn" class="topbar-btn" title="Tema Değiştir" onclick="toggleTheme()">
            <i class="fa-solid fa-moon" id="themeIcon"></i>
        </button>

        <!-- Notifications -->
        <?php
            $notifCount = Auth::user()->unreadNotifications()->count();
        ?>
        <div class="dropdown">
            <button class="topbar-btn position-relative" data-bs-toggle="dropdown" title="Bildirimler">
                <i class="fa-solid fa-bell"></i>
                <?php if($notifCount > 0): ?>
                    <span class="badge-dot" style="background: var(--danger);"></span>
                <?php endif; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border p-0"
                 style="min-width: 320px; border-color: var(--border) !important; border-radius: var(--radius); max-height: 420px; overflow-y: auto;">
                <div class="d-flex align-items-center justify-content-between px-3 py-2"
                     style="border-bottom: 1px solid var(--border);">
                    <span class="fw-semibold" style="font-size:.85rem;">Bildirimler</span>
                    <?php if($notifCount > 0): ?>
                        <form action="<?php echo e(route('notifications.read_all')); ?>" method="POST" class="m-0">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm btn-link text-secondary p-0" style="font-size:.72rem;">Tümünü Okundu İşaretle</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php $__empty_1 = true; $__currentLoopData = Auth::user()->notifications()->latest()->take(8)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $isRead  = $notif->read_at !== null;
                        $icon    = match($notif->data['type'] ?? '') {
                            'post_published' => '✅',
                            'post_failed'    => '❌',
                            'video_ready'    => '🎬',
                            default          => '🔔',
                        };
                    ?>
                    <div class="d-flex align-items-start gap-2 px-3 py-2 notification-item <?php echo e($isRead ? '' : 'unread'); ?>"
                         style="<?php echo e(!$isRead ? 'background: rgba(99,102,241,0.04);' : ''); ?> border-bottom: 1px solid var(--border); cursor:pointer;"
                         onclick="markAndGo('<?php echo e($notif->id); ?>', '<?php echo e(isset($notif->data['post_id']) ? route('posts.show', $notif->data['post_id']) : '#'); ?>')">
                        <span style="font-size: 1.1rem; flex-shrink:0; margin-top:2px;"><?php echo e($icon); ?></span>
                        <div class="flex-1">
                            <div style="font-size:.78rem; color: var(--text-primary); line-height:1.4;">
                                <?php echo e($notif->data['message'] ?? 'Bildirim'); ?>

                            </div>
                            <div class="text-secondary" style="font-size:.7rem;"><?php echo e($notif->created_at->diffForHumans()); ?></div>
                        </div>
                        <?php if(!$isRead): ?>
                            <span class="flex-shrink-0 rounded-circle" style="width:7px;height:7px;background:var(--primary);margin-top:6px;"></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-5 text-secondary" style="font-size:.8rem;">
                        <i class="fa-regular fa-bell-slash fa-2x mb-2 d-block" style="opacity:.3;"></i>
                        Henüz bildirim yok
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Instagram Status -->
        <?php if(!Auth::user()->instagram_account_id): ?>
        <a href="<?php echo e(route('instagram.connect')); ?>" class="topbar-btn" title="Instagram Bağla">
            <i class="fa-brands fa-instagram"></i>
            <span class="badge-dot"></span>
        </a>
        <?php else: ?>
        <a href="<?php echo e(route('instagram.connect')); ?>" class="topbar-btn" title="Instagram Bağlı" style="color: var(--success); border-color: rgba(16,185,129,0.3); background: rgba(16,185,129,0.05);">
            <i class="fa-brands fa-instagram"></i>
        </a>
        <?php endif; ?>

        <!-- User Dropdown -->
        <div class="dropdown">
            <a href="#" class="topbar-user" data-bs-toggle="dropdown">
                <div class="avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></div>
                <span class="uname d-none d-lg-block"><?php echo e(Str::words(Auth::user()->name, 1, '')); ?></span>
                <i class="fa-solid fa-chevron-down fa-xs text-secondary d-none d-lg-block"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border" style="min-width: 220px; border-color: var(--border) !important; border-radius: var(--radius);">
                <li class="px-3 py-2">
                    <div class="fw-semibold" style="font-size: 0.875rem;"><?php echo e(Auth::user()->name); ?></div>
                    <div class="text-secondary" style="font-size: 0.75rem;"><?php echo e(Auth::user()->email); ?></div>
                    <div class="mt-1">
                        <?php if(Auth::user()->subscription): ?>
                            <span class="badge" style="background: rgba(99,102,241,0.1); color: var(--primary); font-size: 0.7rem;">
                                <i class="fa-solid fa-crown me-1"></i><?php echo e(Auth::user()->subscription->name); ?>

                            </span>
                        <?php else: ?>
                            <span class="badge" style="background: rgba(100,116,139,0.1); color: var(--text-secondary); font-size: 0.7rem;">
                                Free Plan
                            </span>
                        <?php endif; ?>
                    </div>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo e(route('user.settings')); ?>" style="font-size: 0.875rem;">
                        <i class="fa-solid fa-gear text-secondary" style="width: 16px;"></i> Ayarlar
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo e(route('posts.index')); ?>" style="font-size: 0.875rem;">
                        <i class="fa-solid fa-images text-secondary" style="width: 16px;"></i> Gönderilerim
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 text-danger"
                       href="<?php echo e(route('logout')); ?>"
                       onclick="event.preventDefault(); document.getElementById('topbar-logout').submit();"
                       style="font-size: 0.875rem;">
                        <i class="fa-solid fa-right-from-bracket" style="width: 16px;"></i> Çıkış Yap
                    </a>
                    <form id="topbar-logout" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                </li>
            </ul>
        </div>
    </div>
</header>
<?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/partials/topbar.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — <?php echo e($siteName ?? config('app.name', 'PostPilot')); ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-width: 260px;
            --sidebar-collapsed: 72px;
            --topbar-h: 64px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --accent: #ec4899;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --body-bg: #f1f5f9;
            --card-bg: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
            --shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,.08), 0 2px 4px -1px rgba(0,0,0,.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
            --radius: 12px;
            --radius-sm: 8px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* ========== SIDEBAR ========== */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: width 0.25s ease, transform 0.25s ease;
            overflow: hidden;
        }

        #sidebar.collapsed { width: var(--sidebar-collapsed); }

        .sidebar-brand {
            display: flex;
            align-items: center;
            padding: 0 20px;
            height: var(--topbar-h);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-text {
            margin-left: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            background: linear-gradient(135deg, #e2e8f0, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            white-space: nowrap;
            transition: opacity 0.2s;
        }
        #sidebar.collapsed .brand-text { opacity: 0; width: 0; margin: 0; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 12px 0;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
        }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.3);
            padding: 16px 20px 6px;
            white-space: nowrap;
            transition: opacity 0.2s;
        }
        #sidebar.collapsed .nav-section-label { opacity: 0; }

        .nav-item-link {
            display: flex;
            align-items: center;
            padding: 10px 16px;
            margin: 2px 8px;
            border-radius: 10px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.18s ease;
            white-space: nowrap;
            position: relative;
        }
        .nav-item-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .nav-item-link.active {
            background: linear-gradient(135deg, rgba(99,102,241,0.25), rgba(139,92,246,0.25));
            color: #fff;
            border: 1px solid rgba(99,102,241,0.3);
        }
        .nav-item-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%; transform: translateY(-50%);
            width: 3px; height: 60%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 0 3px 3px 0;
        }
        .nav-item-link .nav-icon {
            width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .nav-item-link .nav-text {
            margin-left: 12px;
            transition: opacity 0.2s;
        }
        .nav-item-link .nav-badge {
            margin-left: auto;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 700;
        }
        #sidebar.collapsed .nav-text,
        #sidebar.collapsed .nav-badge { opacity: 0; width: 0; overflow: hidden; margin: 0; padding: 0; }

        .sidebar-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.06);
            margin: 8px 16px;
        }

        .sidebar-user {
            padding: 12px 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }
        .sidebar-user .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.875rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar-user .user-info {
            margin-left: 10px;
            overflow: hidden;
            transition: opacity 0.2s, width 0.2s;
        }
        .sidebar-user .user-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #e2e8f0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user .user-role {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
        }
        #sidebar.collapsed .user-info { opacity: 0; width: 0; }

        /* ========== TOPBAR ========== */
        #topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-h);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 24px;
            z-index: 1040;
            transition: left 0.25s ease;
            box-shadow: var(--shadow);
        }
        #topbar.sidebar-collapsed { left: var(--sidebar-collapsed); }

        .topbar-toggle {
            background: none;
            border: none;
            padding: 8px;
            border-radius: 8px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: background 0.15s;
            margin-right: 12px;
        }
        .topbar-toggle:hover { background: var(--body-bg); color: var(--text-primary); }

        .topbar-breadcrumb {
            flex: 1;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }
        .topbar-breadcrumb .current-page {
            font-weight: 600;
            color: var(--text-primary);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-btn {
            position: relative;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--card-bg);
            color: var(--text-secondary);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .topbar-btn:hover { background: var(--body-bg); color: var(--primary); border-color: var(--primary); }

        .topbar-btn .badge-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: var(--danger);
            border-radius: 50%;
            border: 2px solid var(--card-bg);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            color: var(--text-primary);
            background: var(--card-bg);
        }
        .topbar-user:hover { background: var(--body-bg); color: var(--text-primary); border-color: var(--primary); }
        .topbar-user .avatar {
            width: 30px; height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 700; color: #fff;
        }
        .topbar-user .uname {
            font-size: 0.875rem;
            font-weight: 600;
        }

        /* ========== CONTENT ========== */
        #main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-h);
            padding: 28px;
            min-height: calc(100vh - var(--topbar-h));
            transition: margin-left 0.25s ease;
        }
        #main-content.sidebar-collapsed { margin-left: var(--sidebar-collapsed); }

        /* ========== CARDS ========== */
        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .card-header {
            padding: 16px 20px;
            background: transparent;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h5, .card-header h6 { margin: 0; font-weight: 600; }
        .card-body { padding: 20px; }

        /* Stat Cards */
        .stat-card {
            background: var(--card-bg);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 12px;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-card .stat-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .stat-card .stat-change {
            margin-top: 12px;
            font-size: 0.8rem;
        }
        .stat-card.primary .stat-icon { background: rgba(99,102,241,0.1); color: var(--primary); }
        .stat-card.success .stat-icon { background: rgba(16,185,129,0.1); color: var(--success); }
        .stat-card.warning .stat-icon { background: rgba(245,158,11,0.1); color: var(--warning); }
        .stat-card.info .stat-icon { background: rgba(6,182,212,0.1); color: var(--info); }
        .stat-card.danger .stat-icon { background: rgba(239,68,68,0.1); color: var(--danger); }
        .stat-card.purple .stat-icon { background: rgba(139,92,246,0.1); color: var(--secondary); }

        /* Progress */
        .progress { border-radius: 50px; background: var(--body-bg); }
        .progress-bar { border-radius: 50px; }

        /* Gradient progress bars */
        .progress-bar.gradient-primary { background: linear-gradient(90deg, var(--primary), var(--secondary)); }
        .progress-bar.gradient-success { background: linear-gradient(90deg, var(--success), #34d399); }
        .progress-bar.gradient-warning { background: linear-gradient(90deg, var(--warning), #fbbf24); }
        .progress-bar.gradient-danger { background: linear-gradient(90deg, var(--danger), #f87171); }

        /* Tables */
        .table { color: var(--text-primary); }
        .table th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border);
            padding: 10px 16px;
        }
        .table td {
            font-size: 0.875rem;
            padding: 12px 16px;
            border-bottom: 1px solid rgba(226,232,240,0.5);
            vertical-align: middle;
        }
        .table tbody tr:hover td { background: rgba(99,102,241,0.03); }

        /* Badges */
        .badge-status {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-status::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            display: inline-block;
        }
        .badge-status.draft { background: rgba(100,116,139,0.1); color: #64748b; }
        .badge-status.draft::before { background: #94a3b8; }
        .badge-status.approved { background: rgba(16,185,129,0.1); color: var(--success); }
        .badge-status.approved::before { background: var(--success); }
        .badge-status.scheduled { background: rgba(245,158,11,0.1); color: var(--warning); }
        .badge-status.scheduled::before { background: var(--warning); }
        .badge-status.posted { background: rgba(99,102,241,0.1); color: var(--primary); }
        .badge-status.posted::before { background: var(--primary); }

        /* Buttons */
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: #fff;
            font-weight: 600;
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }

        /* Toast notifications */
        #toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .toast-custom {
            min-width: 300px;
            max-width: 380px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: toastIn 0.3s ease;
        }
        .toast-custom.success { border-left: 4px solid var(--success); }
        .toast-custom.error { border-left: 4px solid var(--danger); }
        .toast-custom.warning { border-left: 4px solid var(--warning); }
        .toast-custom.info { border-left: 4px solid var(--info); }
        .toast-custom .toast-icon { font-size: 1.1rem; margin-top: 1px; flex-shrink: 0; }
        .toast-custom.success .toast-icon { color: var(--success); }
        .toast-custom.error .toast-icon { color: var(--danger); }
        .toast-custom.warning .toast-icon { color: var(--warning); }
        .toast-custom.info .toast-icon { color: var(--info); }
        .toast-custom .toast-body { flex: 1; font-size: 0.875rem; color: var(--text-primary); }
        .toast-custom .toast-title { font-weight: 600; font-size: 0.875rem; margin-bottom: 2px; }
        .toast-custom .toast-close {
            background: none; border: none; color: var(--text-secondary);
            cursor: pointer; font-size: 1rem; padding: 0; line-height: 1;
        }
        @keyframes  toastIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Confirm modal */
        .modal-confirm .modal-header { border-bottom: none; padding-bottom: 0; }
        .modal-confirm .modal-footer { border-top: none; padding-top: 0; }
        .modal-confirm .confirm-icon {
            width: 64px; height: 64px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem;
            margin: 0 auto 16px;
        }
        .modal-confirm .confirm-icon.danger { background: rgba(239,68,68,0.1); color: var(--danger); }
        .modal-confirm .confirm-icon.warning { background: rgba(245,158,11,0.1); color: var(--warning); }
        .modal-confirm .confirm-icon.info { background: rgba(99,102,241,0.1); color: var(--primary); }

        /* Page header */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: 1.375rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }
        .page-header p {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin: 2px 0 0;
        }

        /* Mobile */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.mobile-open {
                transform: translateX(0);
                width: var(--sidebar-width) !important;
            }
            #topbar { left: 0 !important; }
            #main-content { margin-left: 0 !important; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1049;
            }
            .sidebar-overlay.active { display: block; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ===== DARK MODE ===== */
        [data-theme="dark"] {
            --body-bg: #0f172a;
            --card-bg: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border: rgba(255,255,255,0.08);
            --shadow: 0 1px 3px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.4);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.4);
        }
        [data-theme="dark"] #sidebar { --sidebar-bg: #020817; }
        [data-theme="dark"] ::-webkit-scrollbar-thumb { background: #334155; }
        [data-theme="dark"] .card-dark { background: #1e293b; }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #0f172a;
            border-color: rgba(255,255,255,0.1);
            color: #f1f5f9;
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: #0f172a;
            color: #f1f5f9;
            border-color: var(--primary);
        }
        [data-theme="dark"] .dropdown-menu {
            background: #1e293b !important;
            color: #f1f5f9;
        }
        [data-theme="dark"] .dropdown-item { color: #e2e8f0; }
        [data-theme="dark"] .dropdown-item:hover { background: rgba(255,255,255,0.06); }
        [data-theme="dark"] .modal-content {
            background: #1e293b;
            color: #f1f5f9;
        }
        [data-theme="dark"] .btn-close { filter: invert(1); }
        [data-theme="dark"] table { color: #e2e8f0; }
        [data-theme="dark"] .table > :not(caption) > * > * { border-color: rgba(255,255,255,0.07); }
    </style>

    <?php echo $__env->yieldContent('head'); ?>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <?php echo $__env->make('partials.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Topbar -->
    <?php echo $__env->make('partials.topbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Main Content -->
    <div id="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Toast Container -->
    <div id="toast-container"></div>

    <!-- ═══════════════ AI İçerik İyileştirme Modal ═══════════════ -->
    <div class="modal fade" id="aiEnhanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border);">
                <div class="modal-header" style="border-bottom:1px solid var(--border);padding:16px 20px;">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" style="font-size:1rem;">
                            <i class="fa-solid fa-wand-magic-sparkles me-2" style="color:var(--primary);"></i>
                            AI ile İçerik İyileştir
                        </h5>
                        <div class="text-secondary" style="font-size:.72rem;" id="enhanceSubtitle">Caption, hashtag veya prompt'unuzu AI ile güçlendirin</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" style="padding:20px;">
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold mb-1" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">AI Servis</label>
                            <div class="form-control form-control-sm d-flex align-items-center" style="font-size:.8rem;background:var(--body-bg);">
                                <i class="fa-solid fa-bolt me-2 text-warning"></i>
                                <span>Otomatik</span>
                                <small class="text-secondary ms-2" style="font-size:.7rem;">(Admin panelde aktif edilen Groq/Grok kullanılır)</small>
                            </div>
                            <input type="hidden" id="enhanceService" value="auto">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">Ton</label>
                            <select class="form-select form-select-sm" id="enhanceTone" style="font-size:.8rem;">
                                <option value="professional">Profesyonel</option>
                                <option value="friendly">Samimi</option>
                                <option value="sales">Satış Odaklı</option>
                                <option value="inspirational">İlham Verici</option>
                                <option value="funny">Eğlenceli</option>
                                <option value="minimal">Sade/Minimal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">Dil</label>
                            <select class="form-select form-select-sm" id="enhanceLang" style="font-size:.8rem;">
                                <option value="tr">Türkçe</option>
                                <option value="en">İngilizce</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold mb-1" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">Ek Bağlam (İsteğe Bağlı)</label>
                        <input type="text" class="form-control form-control-sm" id="enhanceContext"
                               placeholder="Örn: Kafe tanıtımı, hedef kitle 25-35 yaş kadınlar"
                               style="font-size:.8rem;">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">Mevcut İçerik</label>
                            <textarea class="form-control" id="enhanceOriginalText" rows="8"
                                      style="font-size:.8rem;resize:none;background:var(--body-bg);border-color:var(--border);"></textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-semibold mb-0" style="font-size:.72rem;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.05em;">İyileştirilmiş Versiyon</label>
                                <button type="button" id="copyEnhancedBtn" class="d-none btn btn-sm"
                                        style="font-size:.65rem;padding:2px 8px;background:var(--primary-soft);color:var(--primary);border:none;border-radius:4px;">
                                    <i class="fa-solid fa-copy me-1"></i>Kopyala
                                </button>
                            </div>
                            <div id="enhancedResultBox"
                                 style="min-height:185px;max-height:220px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 12px;font-size:.8rem;line-height:1.7;background:var(--body-bg);white-space:pre-wrap;overflow-y:auto;">
                                <div id="enhancePlaceholder" class="text-secondary text-center" style="padding-top:50px;">
                                    <i class="fa-solid fa-wand-magic-sparkles fa-2x mb-2 d-block" style="opacity:.2;"></i>
                                    <div style="font-size:.75rem;">AI iyileştirmesi burada görünecek</div>
                                </div>
                                <div id="enhanceLoading" class="text-center d-none" style="padding-top:50px;">
                                    <div class="spinner-border text-primary mb-2" style="width:1.5rem;height:1.5rem;"></div>
                                    <div class="text-secondary" style="font-size:.75rem;">AI işliyor, lütfen bekleyin...</div>
                                </div>
                                <div id="enhancedText" class="d-none"></div>
                            </div>
                        </div>
                    </div>

                    <div id="enhanceNoAccess" class="mt-3 p-3 rounded d-none"
                         style="background:rgba(239,68,68,.06);border:1px solid rgba(239,68,68,.2);font-size:.8rem;color:#dc2626;">
                        <i class="fa-solid fa-lock me-2"></i>
                        <strong>Bu özellik ücretli paketlere özeldir.</strong>
                        Sistem AI'nı kullanmak için Sistem AI veya Premium pakete geçin.
                        Kendi AI API anahtarınız varsa <a href="<?php echo e(route('user.settings')); ?>#ai-keys" style="color:#dc2626;">Ayarlar'dan ekleyin</a>.
                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid var(--border);padding:12px 20px;gap:8px;">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" id="runEnhanceBtn"
                            style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:8px;padding:7px 20px;font-size:.8rem;font-weight:600;cursor:pointer;">
                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> İyileştir
                    </button>
                    <button type="button" class="btn btn-success btn-sm d-none" id="acceptEnhancedBtn">
                        <i class="fa-solid fa-check me-1"></i> Kabul Et ve Uygula
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Confirm Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content modal-confirm">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center px-4 pb-2">
                    <div class="confirm-icon danger" id="confirmIcon">
                        <i class="fa-solid fa-triangle-exclamation" id="confirmIconClass"></i>
                    </div>
                    <h5 class="fw-bold mb-1" id="confirmTitle">Emin misiniz?</h5>
                    <p class="text-secondary small mb-0" id="confirmMessage">Bu işlemi geri alamazsınız.</p>
                </div>
                <div class="modal-footer justify-content-center gap-2 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                    <button type="button" class="btn btn-danger" id="confirmBtn">Evet, Devam Et</button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo e(asset('js/app.js')); ?>"></script>

    
    <script>
    (function() {
        if (typeof window.bootstrap === 'undefined') {
            var s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js';
            s.crossOrigin = 'anonymous';
            document.head.appendChild(s);
        }
    })();
    </script>

    <script>
    // ============ SIDEBAR TOGGLE ============
    const sidebar = document.getElementById('sidebar');
    const topbar = document.getElementById('topbar');
    const mainContent = document.getElementById('main-content');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function isMobile() { return window.innerWidth <= 768; }

    document.querySelectorAll('.sidebar-toggle-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (isMobile()) {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('active');
            } else {
                sidebar.classList.toggle('collapsed');
                topbar.classList.toggle('sidebar-collapsed');
                mainContent.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        });
    });

    sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.remove('mobile-open');
        sidebarOverlay.classList.remove('active');
    });

    // Restore sidebar state
    if (!isMobile() && localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
        topbar.classList.add('sidebar-collapsed');
        mainContent.classList.add('sidebar-collapsed');
    }

    // ============ TOAST SYSTEM ============
    function showToast(message, type = 'info', title = null, duration = 4000) {
        const icons = { success: 'fa-circle-check', error: 'fa-circle-xmark', warning: 'fa-triangle-exclamation', info: 'fa-circle-info' };
        const titles = { success: 'Başarılı', error: 'Hata', warning: 'Uyarı', info: 'Bilgi' };
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast-custom ${type}`;
        toast.innerHTML = `
            <div class="toast-icon"><i class="fa-solid ${icons[type] || icons.info}"></i></div>
            <div class="toast-body">
                <div class="toast-title">${title || titles[type] || 'Bilgi'}</div>
                <div>${message}</div>
            </div>
            <button class="toast-close" onclick="this.closest('.toast-custom').remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(20px)';
            toast.style.transition = 'all 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    }

    // Show Laravel session flash messages as toasts
    <?php if(session('success')): ?>
        showToast("<?php echo e(session('success')); ?>", 'success');
    <?php endif; ?>
    <?php if(session('error')): ?>
        showToast("<?php echo e(session('error')); ?>", 'error');
    <?php endif; ?>
    <?php if(session('warning')): ?>
        showToast("<?php echo e(session('warning')); ?>", 'warning');
    <?php endif; ?>
    <?php if(session('info')): ?>
        showToast("<?php echo e(session('info')); ?>", 'info');
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            showToast("<?php echo e($error); ?>", 'error');
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    // Bootstrap global erişim yardımcısı
    function getBootstrap() {
        if (typeof window.bootstrap !== 'undefined') return window.bootstrap;
        if (typeof bootstrap !== 'undefined') return bootstrap;
        console.error('Bootstrap JS yüklenmedi!');
        return null;
    }

    // ============ CONFIRM MODAL ============
    let confirmCallback = null;
    function showConfirm(title, message, callback, type = 'danger') {
        confirmCallback = callback;
        document.getElementById('confirmTitle').textContent = title;
        document.getElementById('confirmMessage').textContent = message;
        const iconEl = document.getElementById('confirmIcon');
        iconEl.className = `confirm-icon ${type}`;
        const icons = { danger: 'fa-triangle-exclamation', warning: 'fa-circle-exclamation', info: 'fa-circle-question' };
        document.getElementById('confirmIconClass').className = `fa-solid ${icons[type] || icons.danger}`;
        const btn = document.getElementById('confirmBtn');
        btn.className = `btn btn-${type === 'info' ? 'primary' : type}`;
        const bs = getBootstrap(); if (bs) new bs.Modal(document.getElementById('confirmModal')).show();
    }
    document.getElementById('confirmBtn').addEventListener('click', function() {
        const bs = getBootstrap(); if (bs) bs.Modal.getInstance(document.getElementById('confirmModal'))?.hide();
        if (confirmCallback) confirmCallback();
    });

    // Make delete links use confirm modal
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            const title = this.dataset.confirmTitle || 'Emin misiniz?';
            const msg = this.dataset.confirm || 'Bu işlemi geri alamazsınız.';
            const href = this.href;
            const form = this.closest('form') || document.querySelector(this.dataset.formTarget);
            showConfirm(title, msg, () => {
                if (form) form.submit();
                else if (href) window.location.href = href;
            }, this.dataset.confirmType || 'danger');
        });
    });
    </script>

    <script>
    // ============ AI ENHANCE MODAL ============
    (function() {
        const ENHANCE_URL  = '<?php echo e(route("posts.enhance")); ?>';
        const STATUS_URL   = '<?php echo e(route("posts.enhance.status")); ?>';
        const CSRF         = document.querySelector('meta[name="csrf-token"]')?.content;

        let enhanceCallback = null; // enhancedText → geri döndürülecek textarea/input
        let enhanceContentType = 'caption';

        // Sayfa yüklenince erişim durumunu kontrol et
        async function loadEnhanceStatus() {
            try {
                const r = await fetch(STATUS_URL, { headers: { 'Accept': 'application/json' } });
                const d = await r.json();
                const access = d.access;

                // Sistem AI opsiyonlarını göster/gizle
                const sysGrp = document.getElementById('systemAiOptGroup');
                if (sysGrp) sysGrp.style.display = access.can_use_system ? '' : 'none';

                // Kendi key opsiyonlarını doldur
                const ownGrp = document.getElementById('ownKeyOptGroup');
                if (ownGrp && d.own_keys?.length) {
                    ownGrp.style.display = '';
                    ownGrp.innerHTML = '';
                    d.own_keys.forEach(k => {
                        const opt = document.createElement('option');
                        opt.value = 'own_key';
                        opt.dataset.provider = k.provider_name;
                        opt.textContent = `${k.label} (${k.provider_name})`;
                        ownGrp.appendChild(opt);
                    });
                }

                // Erişim yok uyarısı
                const noAccessEl = document.getElementById('enhanceNoAccess');
                const runBtn     = document.getElementById('runEnhanceBtn');
                if (!access.can_use) {
                    noAccessEl?.classList.remove('d-none');
                    if (runBtn) runBtn.disabled = true;
                } else {
                    noAccessEl?.classList.add('d-none');
                    if (runBtn) runBtn.disabled = false;
                }
            } catch(e) {}
        }

        /**
         * Global fonksiyon: showEnhanceModal(el, contentType)
         * el: HTMLElement (textarea veya input) — sonuç buraya yazılacak
         * contentType: 'caption' | 'hashtags' | 'prompt' | 'video_prompt'
         */
        window.showEnhanceModal = function(el, contentType = 'caption') {
            enhanceCallback    = el;
            enhanceContentType = contentType;

            // Başlığı güncelle
            const subtitleMap = {
                caption:       'Caption için AI ile iyileştir',
                hashtags:      'Hashtag\'leri AI ile optimize et',
                prompt:        'Görsel prompt\'unu AI ile güçlendir',
                video_prompt:  'Video prompt\'unu AI ile detaylandır',
            };
            const el2 = document.getElementById('enhanceSubtitle');
            if (el2) el2.textContent = subtitleMap[contentType] || '';

            // Mevcut içeriği al
            const currentText = (el instanceof HTMLElement)
                ? (el.value || el.textContent || '')
                : (typeof el === 'string' ? el : '');

            document.getElementById('enhanceOriginalText').value = currentText;

            // Sonuç kutusunu sıfırla
            document.getElementById('enhancePlaceholder').classList.remove('d-none');
            document.getElementById('enhanceLoading').classList.add('d-none');
            document.getElementById('enhancedText').classList.add('d-none');
            document.getElementById('copyEnhancedBtn').classList.add('d-none');
            document.getElementById('acceptEnhancedBtn').classList.add('d-none');

            loadEnhanceStatus();
            const bs = getBootstrap(); if (bs) new bs.Modal(document.getElementById('aiEnhanceModal')).show();
        };

        // İyileştir butonu
        document.getElementById('runEnhanceBtn')?.addEventListener('click', async function() {
            const content = document.getElementById('enhanceOriginalText').value.trim();
            if (!content) { showToast('İyileştirilecek içerik boş.', 'warning'); return; }

            // Loading
            document.getElementById('enhancePlaceholder').classList.add('d-none');
            document.getElementById('enhancedText').classList.add('d-none');
            document.getElementById('acceptEnhancedBtn').classList.add('d-none');
            document.getElementById('copyEnhancedBtn').classList.add('d-none');
            document.getElementById('enhanceLoading').classList.remove('d-none');

            this.disabled = true;

            // Service seçiminde own_key datası (enhanceService hidden input veya select olabilir)
            const svcSelect  = document.getElementById('enhanceService');
            const isSelect   = svcSelect?.tagName === 'SELECT';
            const selectedOpt = isSelect ? svcSelect?.options?.[svcSelect.selectedIndex] : null;
            const service    = svcSelect?.value ?? 'auto';
            const preferred  = selectedOpt?.dataset?.provider ?? null;

            try {
                const resp = await fetch(ENHANCE_URL, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        content:            content,
                        content_type:       enhanceContentType,
                        service:            service,
                        preferred_provider: preferred,
                        context:            document.getElementById('enhanceContext').value,
                        tone:               document.getElementById('enhanceTone').value,
                        language:           document.getElementById('enhanceLang').value,
                    }),
                });

                const data = await resp.json();

                document.getElementById('enhanceLoading').classList.add('d-none');

                if (data.success) {
                    const resultEl = document.getElementById('enhancedText');
                    resultEl.textContent = data.enhanced;
                    resultEl.classList.remove('d-none');
                    document.getElementById('copyEnhancedBtn').classList.remove('d-none');
                    document.getElementById('acceptEnhancedBtn').classList.remove('d-none');
                } else {
                    document.getElementById('enhancePlaceholder').classList.remove('d-none');
                    showToast(data.error || 'AI servisi yanıt vermedi.', 'error');
                    if (data.upgrade) document.getElementById('enhanceNoAccess').classList.remove('d-none');
                }
            } catch(e) {
                document.getElementById('enhanceLoading').classList.add('d-none');
                document.getElementById('enhancePlaceholder').classList.remove('d-none');
                showToast('Sunucu hatası. Tekrar deneyin.', 'error');
            } finally {
                this.disabled = false;
            }
        });

        // Kabul et ve uygula
        document.getElementById('acceptEnhancedBtn')?.addEventListener('click', function() {
            const enhanced = document.getElementById('enhancedText').textContent;
            if (enhanceCallback instanceof HTMLElement) {
                if (enhanceCallback.tagName === 'TEXTAREA' || enhanceCallback.tagName === 'INPUT') {
                    enhanceCallback.value = enhanced;
                    enhanceCallback.dispatchEvent(new Event('input', { bubbles: true }));
                } else {
                    enhanceCallback.textContent = enhanced;
                }
            } else if (typeof enhanceCallback === 'function') {
                enhanceCallback(enhanced);
            }
            const bs2 = getBootstrap(); if (bs2) bs2.Modal.getInstance(document.getElementById('aiEnhanceModal'))?.hide();
            showToast('İçerik uygulandı! ✨', 'success');
        });

        // Kopyala
        document.getElementById('copyEnhancedBtn')?.addEventListener('click', function() {
            const text = document.getElementById('enhancedText').textContent;
            navigator.clipboard.writeText(text).then(() => showToast('Kopyalandı!', 'success'));
        });
    })();
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
    // ─── Dark / Light Mode ─────────────────────────────────────────────────
    (function() {
        const saved = localStorage.getItem('pp_theme') || 'light';
        applyTheme(saved);

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            const icon = document.getElementById('themeIcon');
            if (icon) {
                icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            }
        }

        window.toggleTheme = function() {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            localStorage.setItem('pp_theme', next);
            applyTheme(next);
        };
    })();

    // ─── Notification markAndGo ────────────────────────────────────────────
    function markAndGo(notifId, redirectUrl) {
        fetch('<?php echo e(route("notifications.mark_read", "__id__")); ?>'.replace('__id__', notifId) + '?redirect=' + encodeURIComponent(redirectUrl), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).catch(() => {});
        window.location.href = redirectUrl;
    }
    </script>
</body>
</html>
<?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>
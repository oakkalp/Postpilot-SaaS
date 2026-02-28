<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($siteName ?? config('app.name', 'PostPilot')); ?> — AI Destekli Sosyal Medya Otomasyonu</title>
    <meta name="description" content="Fotoğrafınızı yükleyin, AI profesyonel içerik üretsin, Instagram'da otomatik paylaşsın.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --secondary: #8b5cf6;
            --accent: #ec4899;
            --dark: #0f172a;
            --dark2: #1e293b;
            --dark3: #334155;
            --muted: #94a3b8;
            --border: rgba(255,255,255,0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: #f1f5f9;
            overflow-x: hidden;
        }

        /* NAV */
        .nav-main {
            position: fixed; top: 0; left: 0; right: 0;
            background: rgba(15,23,42,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            z-index: 1000;
            height: 64px;
            display: flex; align-items: center;
        }
        .nav-container {
            max-width: 1200px; margin: 0 auto; padding: 0 24px;
            width: 100%;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .nav-brand .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem; color: #fff;
        }
        .nav-brand img {
            width: 36px; height: 36px;
            object-fit: contain;
            border-radius: 10px;
            flex-shrink: 0;
        }
        .nav-brand .logo-text {
            font-size: 1.1rem; font-weight: 800;
            background: linear-gradient(135deg, #e2e8f0, #94a3b8);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .nav-links { display: flex; align-items: center; gap: 6px; }
        .nav-links a {
            padding: 8px 16px;
            color: var(--muted);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            border-radius: 8px;
            transition: color .2s, background .2s;
        }
        .nav-links a:hover { color: #f1f5f9; background: rgba(255,255,255,0.06); }
        .btn-nav {
            padding: 9px 20px !important;
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
            color: #fff !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
        }
        .btn-nav:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,.35); }

        /* HERO */
        .hero {
            padding: 140px 24px 80px;
            max-width: 1200px; margin: 0 auto;
            text-align: center;
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute; top: 80px; left: 50%; transform: translateX(-50%);
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(99,102,241,.15) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px;
            background: rgba(99,102,241,.12);
            border: 1px solid rgba(99,102,241,.25);
            border-radius: 50px;
            font-size: .78rem; font-weight: 600;
            color: #a5b4fc;
            margin-bottom: 28px;
        }
        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -0.02em;
            margin-bottom: 24px;
        }
        .hero-title .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: var(--muted);
            max-width: 600px; margin: 0 auto 40px;
            line-height: 1.7;
        }
        .hero-cta { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-bottom: 56px; }
        .btn-primary-hero {
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; border: none;
            border-radius: 12px; font-size: 1rem; font-weight: 700;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(99,102,241,.3);
        }
        .btn-primary-hero:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(99,102,241,.4); }
        .btn-outline-hero {
            padding: 14px 32px;
            background: transparent; color: #e2e8f0;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 12px; font-size: 1rem; font-weight: 600;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all .2s;
        }
        .btn-outline-hero:hover { color: #fff; border-color: rgba(255,255,255,.35); background: rgba(255,255,255,.05); }

        /* App Mockup */
        .hero-mockup {
            position: relative;
            max-width: 960px; margin: 0 auto;
        }
        .mockup-window {
            background: var(--dark2);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.1);
            overflow: hidden;
            box-shadow: 0 32px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.05);
        }
        .mockup-bar {
            background: var(--dark3);
            padding: 10px 16px;
            display: flex; align-items: center; gap: 6px;
        }
        .mockup-dot {
            width: 10px; height: 10px; border-radius: 50%;
        }
        .mockup-content {
            padding: 24px;
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 16px;
            min-height: 340px;
        }
        .mockup-sidebar {
            background: #0f172a;
            border-radius: 10px;
            padding: 16px;
        }
        .mockup-sidebar-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 10px;
            border-radius: 7px;
            margin-bottom: 3px;
            font-size: .75rem;
            color: rgba(255,255,255,.5);
        }
        .mockup-sidebar-item.active {
            background: rgba(99,102,241,.2);
            color: #a5b4fc;
        }
        .mockup-main { display: flex; flex-direction: column; gap: 12px; }
        .mockup-stat {
            background: #0f172a;
            border-radius: 10px;
            padding: 14px;
            font-size: .75rem;
        }
        .mockup-stat .val { font-size: 1.5rem; font-weight: 800; color: #f1f5f9; }
        .mockup-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .mockup-img-card {
            background: #0f172a;
            border-radius: 10px;
            overflow: hidden;
        }
        .mockup-img-ph {
            height: 100px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
        }
        .mockup-img-info { padding: 10px; font-size: .7rem; color: rgba(255,255,255,.5); }

        /* STATS BAR */
        .stats-bar {
            display: flex; justify-content: center; gap: 40px;
            padding: 32px 24px;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin: 0 auto;
            max-width: 900px;
            flex-wrap: wrap;
        }
        .stats-bar-item { text-align: center; }
        .stats-bar-item .num {
            font-size: 2rem; font-weight: 900;
            background: linear-gradient(135deg, #e2e8f0, var(--primary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .stats-bar-item .lbl { font-size: .8rem; color: var(--muted); margin-top: 4px; }

        /* SECTION */
        .section { padding: 80px 24px; }
        .section-container { max-width: 1200px; margin: 0 auto; }
        .section-label {
            display: inline-block;
            font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em;
            color: var(--primary);
            margin-bottom: 12px;
        }
        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800; line-height: 1.2;
            margin-bottom: 16px;
        }
        .section-sub { font-size: 1rem; color: var(--muted); max-width: 560px; line-height: 1.7; }

        /* HOW IT WORKS */
        .how-steps { display: flex; gap: 0; position: relative; }
        .how-steps::before {
            content: '';
            position: absolute;
            top: 32px; left: 48px; right: 48px;
            height: 1px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            opacity: .3;
        }
        .how-step {
            flex: 1;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
            padding: 0 20px;
            position: relative;
        }
        .how-step-num {
            width: 64px; height: 64px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; font-weight: 900;
            margin-bottom: 20px;
            position: relative; z-index: 1;
        }
        .how-step:nth-child(1) .how-step-num { background: rgba(99,102,241,.15); border: 2px solid rgba(99,102,241,.4); color: #a5b4fc; }
        .how-step:nth-child(2) .how-step-num { background: rgba(139,92,246,.15); border: 2px solid rgba(139,92,246,.4); color: #c4b5fd; }
        .how-step:nth-child(3) .how-step-num { background: rgba(236,72,153,.15); border: 2px solid rgba(236,72,153,.4); color: #f9a8d4; }
        .how-step:nth-child(4) .how-step-num { background: rgba(16,185,129,.15); border: 2px solid rgba(16,185,129,.4); color: #6ee7b7; }
        .how-step h4 { font-size: .9rem; font-weight: 700; margin-bottom: 8px; }
        .how-step p { font-size: .8rem; color: var(--muted); line-height: 1.6; }

        /* FEATURES */
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        @media (max-width: 900px) { .feature-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 580px) {
            .feature-grid { grid-template-columns: 1fr; }
            .how-steps { flex-direction: column; gap: 24px; }
            .how-steps::before { display: none; }
        }
        .feature-card {
            background: var(--dark2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all .25s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            border-color: rgba(99,102,241,.3);
            box-shadow: 0 12px 32px rgba(0,0,0,.3);
        }
        .feature-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 16px;
        }
        .feature-card h4 { font-size: .95rem; font-weight: 700; margin-bottom: 8px; }
        .feature-card p { font-size: .825rem; color: var(--muted); line-height: 1.65; }

        /* PRICING */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto;
        }
        @media (max-width: 640px) { .pricing-grid { grid-template-columns: 1fr; max-width: 400px; } }
        .pricing-card {
            background: var(--dark2);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px 28px;
            position: relative;
            transition: all .25s;
            display: flex; flex-direction: column;
        }
        .pricing-card:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(0,0,0,.4); }
        .pricing-card.featured {
            border-color: rgba(99,102,241,.4);
            background: linear-gradient(135deg, rgba(99,102,241,.08) 0%, rgba(139,92,246,.08) 100%);
            box-shadow: 0 0 40px rgba(99,102,241,.12);
        }
        .pricing-badge {
            position: absolute; top: -12px; right: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; font-size: .7rem; font-weight: 700; padding: 4px 12px;
            border-radius: 20px;
        }
        .pricing-name { font-size: .875rem; font-weight: 600; color: var(--muted); margin-bottom: 8px; }
        .pricing-price { font-size: 2.5rem; font-weight: 900; line-height: 1; margin-bottom: 4px; }
        .pricing-price span { font-size: .875rem; font-weight: 400; color: var(--muted); }
        .pricing-desc { font-size: .8rem; color: var(--muted); margin-bottom: 24px; min-height: 2.4em; }
        .pricing-list { list-style: none; margin-bottom: 28px; flex-grow: 1; }
        .pricing-list li {
            display: flex; align-items: flex-start; gap: 10px;
            font-size: .825rem; padding: 6px 0;
            border-bottom: 1px solid var(--border);
        }
        .pricing-list li:last-child { border: none; }
        .pricing-list .check { color: #10b981; flex-shrink: 0; margin-top: 2px; }
        .pricing-list .cross { color: #475569; flex-shrink: 0; margin-top: 2px; }
        .pricing-list .cross + span { color: var(--muted); }
        .btn-pricing {
            display: block; width: 100%;
            padding: 12px;
            text-align: center;
            border-radius: 10px;
            font-weight: 600; font-size: .9rem;
            text-decoration: none;
            transition: all .2s;
            margin-top: auto;
        }
        .btn-pricing.outline { border: 1px solid rgba(255,255,255,.15); color: #f1f5f9; }
        .btn-pricing.outline:hover { border-color: rgba(255,255,255,.35); background: rgba(255,255,255,.05); color: #fff; }
        .btn-pricing.filled {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; border: none;
        }
        .btn-pricing.filled:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(99,102,241,.35); color: #fff; }
        /* Pricing cycle toggle */
        .cycle-toggle { display: inline-flex; border-radius: 50px; padding: 4px; background: rgba(255,255,255,.06); gap: 2px; }
        .cycle-toggle button {
            padding: 6px 18px; border-radius: 50px; border: none; cursor: pointer;
            font-size: .8rem; font-weight: 600; color: var(--muted); background: transparent;
            transition: all .2s;
        }
        .cycle-toggle button.active { background: rgba(99,102,241,.25); color: #a5b4fc; }
        .lp-price-monthly, .lp-price-yearly, .lp-price-lifetime { display: none; }
        .lp-price-monthly.active, .lp-price-yearly.active, .lp-price-lifetime.active { display: block; }

        /* FOOTER */
        footer {
            border-top: 1px solid var(--border);
            padding: 48px 24px 32px;
            text-align: center;
        }
        footer .footer-nav { display: flex; justify-content: center; gap: 24px; flex-wrap: wrap; margin-bottom: 24px; }
        footer .footer-nav a { color: var(--muted); text-decoration: none; font-size: .85rem; transition: color .2s; }
        footer .footer-nav a:hover { color: #f1f5f9; }
        footer .footer-copy { font-size: .8rem; color: #475569; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="nav-main">
    <div class="nav-container">
        <a href="<?php echo e(url('/')); ?>" class="nav-brand">
            <?php if(!empty($siteLogo)): ?>
                <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="<?php echo e($siteName); ?>"
                     style="height:34px;width:34px;object-fit:contain;border-radius:8px;">
            <?php else: ?>
                <img src="<?php echo e(asset('images/postpilot-logo.svg')); ?>" alt="<?php echo e($siteName); ?>"
                     style="height:34px;width:34px;object-fit:contain;border-radius:8px;">
            <?php endif; ?>
            <span class="logo-text"><?php echo e($siteName); ?></span>
        </a>
        <div class="nav-links">
            <a href="#features">Özellikler</a>
            <a href="#how">Nasıl Çalışır</a>
            <a href="#pricing">Fiyatlar</a>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('home')); ?>" class="btn-nav">Dashboard →</a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>">Giriş Yap</a>
                <a href="<?php echo e(route('register')); ?>" class="btn-nav">Ücretsiz Başla →</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-badge">
        <i class="fa-solid fa-sparkles"></i>
        AI Destekli Sosyal Medya Otomasyonu
    </div>
    <h1 class="hero-title">
        Fotoğrafınızı yükleyin,<br>
        <span class="gradient-text">AI gerisini halletsin</span>
    </h1>
    <p class="hero-sub">
        Tek bir fotoğraftan profesyonel Instagram içeriği üretin. Görsel düzenleme, caption yazma ve otomatik paylaşım — hepsi tek platformda.
    </p>
    <div class="hero-cta">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('home')); ?>" class="btn-primary-hero">
                <i class="fa-solid fa-gauge-high"></i> Dashboarda Git
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('register')); ?>" class="btn-primary-hero">
                <i class="fa-solid fa-rocket"></i> Ücretsiz Başla
            </a>
            <a href="#how" class="btn-outline-hero">
                <i class="fa-solid fa-play-circle"></i> Nasıl Çalışır
            </a>
        <?php endif; ?>
    </div>

    <!-- App Mockup -->
    <div class="hero-mockup">
        <div class="mockup-window">
            <div class="mockup-bar">
                <div class="mockup-dot" style="background:#ef4444;"></div>
                <div class="mockup-dot" style="background:#f59e0b;"></div>
                <div class="mockup-dot" style="background:#10b981;"></div>
                <div style="flex:1;text-align:center;font-size:.7rem;color:#475569;"><?php echo e($siteName ?? config('app.name', 'PostPilot')); ?> — Dashboard</div>
            </div>
            <div class="mockup-content">
                <div class="mockup-sidebar">
                    <div style="display:flex;align-items:center;gap:8px;padding:10px;margin-bottom:12px;">
                        <div style="width:28px;height:28px;background:linear-gradient(135deg,#6366f1,#ec4899);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.7rem;">⚡</div>
                        <span style="font-size:.75rem;font-weight:700;color:#e2e8f0;">InstaAI</span>
                    </div>
                    <div class="mockup-sidebar-item"><i class="fa-solid fa-gauge-high" style="font-size:.65rem;width:12px;"></i> Dashboard</div>
                    <div class="mockup-sidebar-item active"><i class="fa-solid fa-wand-magic-sparkles" style="font-size:.65rem;width:12px;"></i> Fotoğraf Düzenle</div>
                    <div class="mockup-sidebar-item"><i class="fa-solid fa-layer-group" style="font-size:.65rem;width:12px;"></i> AI Fabrikası</div>
                    <div class="mockup-sidebar-item"><i class="fa-solid fa-images" style="font-size:.65rem;width:12px;"></i> Gönderilerim</div>
                </div>
                <div class="mockup-main">
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                        <div class="mockup-stat">
                            <div class="val">24</div>
                            <div style="font-size:.68rem;color:#64748b;">Gönderiler</div>
                        </div>
                        <div class="mockup-stat" style="border:1px solid rgba(99,102,241,.2);">
                            <div class="val" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">18</div>
                            <div style="font-size:.68rem;color:#64748b;">Paylaşılan</div>
                        </div>
                        <div class="mockup-stat">
                            <div class="val" style="color:#f59e0b;">4</div>
                            <div style="font-size:.68rem;color:#64748b;">Bekleyen</div>
                        </div>
                    </div>
                    <div class="mockup-cards">
                        <div class="mockup-img-card">
                            <div class="mockup-img-ph" style="background:linear-gradient(135deg,#1e293b,#0f172a);">🍕</div>
                            <div class="mockup-img-info">
                                <div style="color:#e2e8f0;font-weight:600;margin-bottom:3px;">Pizza Kardeşler</div>
                                <div style="color:#22c55e;">✓ Paylaşıldı</div>
                            </div>
                        </div>
                        <div class="mockup-img-card" style="border:1px solid rgba(99,102,241,.3);">
                            <div class="mockup-img-ph" style="background:linear-gradient(135deg,rgba(99,102,241,.2),rgba(139,92,246,.2));">
                                <div style="text-align:center;">
                                    <div style="font-size:.6rem;color:#a5b4fc;font-weight:600;">AI İşliyor...</div>
                                    <div style="width:50px;height:3px;background:rgba(255,255,255,.1);border-radius:3px;margin:4px auto;">
                                        <div style="width:60%;height:100%;background:linear-gradient(90deg,#6366f1,#8b5cf6);border-radius:3px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="mockup-img-info">
                                <div style="color:#e2e8f0;font-weight:600;margin-bottom:3px;">Ürün Görseli</div>
                                <div style="color:#f59e0b;">⏳ Bekliyor</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<div style="padding: 0 24px;">
    <div class="stats-bar">
        <div class="stats-bar-item">
            <div class="num">10K+</div>
            <div class="lbl">Üretilen İçerik</div>
        </div>
        <div class="stats-bar-item">
            <div class="num">500+</div>
            <div class="lbl">Aktif İşletme</div>
        </div>
        <div class="stats-bar-item">
            <div class="num">4</div>
            <div class="lbl">AI Sağlayıcısı</div>
        </div>
        <div class="stats-bar-item">
            <div class="num">99%</div>
            <div class="lbl">Uptime</div>
        </div>
    </div>
</div>

<!-- How It Works -->
<section class="section" id="how">
    <div class="section-container">
        <div class="text-center mb-5">
            <span class="section-label">Nasıl Çalışır</span>
            <h2 class="section-title">4 adımda profesyonel içerik</h2>
            <p class="section-sub" style="margin: 0 auto;">Karmaşık tasarım bilgisi, fotoğrafçılık deneyimi veya metin yazarlığına gerek yok.</p>
        </div>
        <div class="how-steps">
            <div class="how-step">
                <div class="how-step-num">1</div>
                <h4>Fotoğraf Yükle</h4>
                <p>Ürün, mekan veya etkinlik fotoğrafınızı sürükle-bırak ile yükleyin. Birden fazla fotoğraf da desteklenir.</p>
            </div>
            <div class="how-step">
                <div class="how-step-num">2</div>
                <h4>AI Düzenler</h4>
                <p>Midjourney + Gemini motoru fotoğrafınızı analiz eder, arka planı değiştirir ve stüdyo kalitesine çıkarır.</p>
            </div>
            <div class="how-step">
                <div class="how-step-num">3</div>
                <h4>Caption & Hashtag</h4>
                <p>Görseli "gören" AI, ürününüze özgü açıklama ve viral hashtag'leri otomatik yazar.</p>
            </div>
            <div class="how-step">
                <div class="how-step-num">4</div>
                <h4>Paylaş / Zamanla</h4>
                <p>Tek tıkla Instagram Post veya Reels olarak paylaşın ya da ileri bir tarihe zamanlayın.</p>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="section" id="features" style="padding-top: 0;">
    <div class="section-container">
        <div class="text-center mb-5">
            <span class="section-label">Özellikler</span>
            <h2 class="section-title">İhtiyacınız olan her şey</h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(99,102,241,.1);color:#a5b4fc;">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <h4>AI Görsel Düzenleme</h4>
                <p>Midjourney ile arka plan değiştirme, renk düzenleme, ışık iyileştirme. Amateur fotoğrafları stüdyo kalitesine çıkar.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(236,72,153,.1);color:#f9a8d4;">
                    <i class="fa-brands fa-instagram"></i>
                </div>
                <h4>Doğrudan Instagram</h4>
                <p>Post, Story ve Reels olarak Instagram hesabınıza tek tıkla paylaşın. Birden fazla hesap desteği.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(16,185,129,.1);color:#6ee7b7;">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <h4>Toplu İçerik Fabrikası</h4>
                <p>20 fotoğrafı tek seferde yükleyin, AI'nın tamamını işlemesini bekleyin. Haftalık içerik planını dakikada hazırlayın.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(245,158,11,.1);color:#fcd34d;">
                    <i class="fa-solid fa-rotate"></i>
                </div>
                <h4>Otomatik Failover</h4>
                <p>Bir AI servisi dolunca sistem otomatik diğerine geçer. Midjourney → Gemini → Grok → OpenAI sırasıyla dener.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(6,182,212,.1);color:#67e8f9;">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h4>Akıllı Zamanlama</h4>
                <p>İçeriklerinizi haftalar öncesinden planlayın. Sistem zamanı gelince otomatik paylaşır, siz uyurken bile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:rgba(139,92,246,.1);color:#c4b5fd;">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h4>Görsel Analiz & Caption</h4>
                <p>Gemini Vision görseli analiz ederek ürünü tanır ve sektöre özel, kurumsal dilde açıklama + hashtag üretir.</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing -->
<section class="section" id="pricing" style="background: linear-gradient(to bottom, transparent, rgba(99,102,241,.04));">
    <div class="section-container">
        <div class="text-center mb-4">
            <span class="section-label">Fiyatlandırma</span>
            <h2 class="section-title">İhtiyacınıza göre plan</h2>
            <p class="section-sub" style="margin: 0 auto 24px;">Kredi kartı gerekmez. İstediğiniz zaman yükseltin veya iptal edin.</p>

            
            <?php if($plans->where('price_yearly', '>', 0)->count() > 0 || $plans->where('price_lifetime', '>', 0)->count() > 0): ?>
            <div class="cycle-toggle mb-4">
                <button class="active" onclick="lpSetCycle('monthly', this)">Aylık</button>
                <?php if($plans->where('price_yearly', '>', 0)->count() > 0 || $plans->sum('price') > 0): ?>
                <button onclick="lpSetCycle('yearly', this)">
                    Yıllık <span style="font-size:.68rem;color:#6ee7b7;margin-left:4px;">%20 İndirim</span>
                </button>
                <?php endif; ?>
                <?php if($plans->where('price_lifetime', '>', 0)->count() > 0 || $plans->sum('price') > 0): ?>
                <button onclick="lpSetCycle('lifetime', this)">Ömür Boyu</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php if($plans->isEmpty()): ?>
        
        <div style="text-align:center;padding:40px;color:var(--muted);">
            <i class="fa-solid fa-box-open" style="font-size:2rem;margin-bottom:12px;display:block;opacity:.4;"></i>
            Paketler yakında duyurulacak.
        </div>
        <?php else: ?>
        <div class="pricing-grid">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $price    = (float)($plan->price ?? 0);
                $priceY   = (float)($plan->price_yearly  ?? round($price * 10, 0));
                $priceLT  = (float)($plan->price_lifetime ?? round($price * 24, 0));
                $isFeatured = $plan->sort_order == 1 && $price > 0;
                $isFree     = $price == 0;
                $planType   = $plan->plan_type ?? 'free';
                $dbFeats    = (array)($plan->features ?? []);
            ?>
            <div class="pricing-card <?php echo e($isFeatured ? 'featured' : ''); ?>">

                <?php if($isFeatured): ?>
                <div class="pricing-badge">⭐ Popüler</div>
                <?php endif; ?>

                <div class="pricing-name"><?php echo e($plan->name); ?></div>

                
                <div class="lp-price-monthly active">
                    <?php if($isFree): ?>
                        <div class="pricing-price">₺0 <span>/ay</span></div>
                    <?php else: ?>
                        <div class="pricing-price">₺<?php echo e(number_format($price, 0, ',', '.')); ?> <span>/ay</span></div>
                    <?php endif; ?>
                </div>
                <div class="lp-price-yearly">
                    <div class="pricing-price">₺<?php echo e(number_format($priceY, 0, ',', '.')); ?> <span>/yıl</span></div>
                    <?php if($price > 0): ?>
                    <div style="font-size:.75rem;color:#6ee7b7;margin-bottom:4px;">
                        ₺<?php echo e(number_format(($price * 12) - $priceY, 0, ',', '.')); ?> tasarruf
                    </div>
                    <?php endif; ?>
                </div>
                <div class="lp-price-lifetime">
                    <div class="pricing-price">₺<?php echo e(number_format($priceLT, 0, ',', '.')); ?> <span>tek seferlik</span></div>
                    <div style="font-size:.75rem;color:#fcd34d;margin-bottom:4px;">♾ Ömür boyu erişim</div>
                </div>

                <div class="pricing-desc">
                    <?php echo e($plan->description ?: ($isFree ? 'Denemek isteyenler için.' : ucfirst($planType) . ' plan')); ?>

                </div>

                <ul class="pricing-list">
                    
                    <?php $postLimit = $plan->post_limit ?? 0; ?>
                    <li>
                        <i class="fa-solid fa-check check"></i>
                        <span>
                            <?php if($postLimit == 0 || $postLimit >= 9999): ?> Sınırsız
                            <?php else: ?> <?php echo e($postLimit); ?>

                            <?php endif; ?> gönderi/ay
                        </span>
                    </li>

                    
                    <?php if(($plan->ai_generation_limit ?? 0) > 0): ?>
                    <li>
                        <i class="fa-solid fa-check check"></i>
                        <span>
                            <?php if($plan->ai_generation_limit >= 9999): ?> Sınırsız
                            <?php else: ?> <?php echo e($plan->ai_generation_limit); ?>

                            <?php endif; ?> AI Görsel Üretimi
                        </span>
                    </li>
                    <?php else: ?>
                    <li><i class="fa-solid fa-xmark cross"></i><span>AI Görsel Üretimi</span></li>
                    <?php endif; ?>

                    
                    <?php if(($plan->ai_edit_limit ?? 0) > 0): ?>
                    <li>
                        <i class="fa-solid fa-check check"></i>
                        <span>
                            <?php if($plan->ai_edit_limit >= 9999): ?> Sınırsız
                            <?php else: ?> <?php echo e($plan->ai_edit_limit); ?>

                            <?php endif; ?> AI Görsel Düzenleme
                        </span>
                    </li>
                    <?php endif; ?>

                    
                    <?php if(($plan->reel_limit ?? 0) > 0): ?>
                    <li>
                        <i class="fa-solid fa-check check"></i>
                        <span>
                            <?php if($plan->reel_limit >= 9999): ?> Sınırsız
                            <?php else: ?> <?php echo e($plan->reel_limit); ?>

                            <?php endif; ?> Reels/ay
                        </span>
                    </li>
                    <?php endif; ?>

                    
                    <?php if(in_array($planType, ['own_key', 'premium'])): ?>
                    <li><i class="fa-solid fa-check check"></i><span>Kendi AI API Key'i</span></li>
                    <?php endif; ?>

                    
                    <?php if(in_array($planType, ['system_ai', 'premium'])): ?>
                    <li><i class="fa-solid fa-check check"></i><span>Sistem AI (GPT-4, Gemini, Grok)</span></li>
                    <?php endif; ?>

                    
                    <?php if($plan->has_welcome_dm): ?>
                    <li><i class="fa-solid fa-check check"></i><span>Karşılama DM Otomasyonu</span></li>
                    <?php endif; ?>

                    
                    <?php $__currentLoopData = $dbFeats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(!empty(trim($feat))): ?>
                    <li><i class="fa-solid fa-check check"></i><span><?php echo e($feat); ?></span></li>
                    <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <?php if($isFree): ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn-pricing outline">Ücretsiz Başla</a>
                <?php elseif($isFeatured): ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn-pricing filled">Hemen Başla →</a>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="btn-pricing outline">Başla →</a>
                <?php endif; ?>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Banner -->
<section style="padding: 60px 24px;">
    <div style="max-width: 760px; margin: 0 auto; text-align: center; background: linear-gradient(135deg, rgba(99,102,241,.12), rgba(236,72,153,.08)); border: 1px solid rgba(99,102,241,.2); border-radius: 24px; padding: 48px 32px;">
        <h2 style="font-size: clamp(1.5rem, 4vw, 2rem); font-weight: 800; margin-bottom: 12px;">
            Sosyal medyanızı AI'ya bırakın
        </h2>
        <p style="color: var(--muted); margin-bottom: 28px; font-size: .95rem;">
            Bugün ücretsiz hesap açın, kredi kartı gerekmez.
        </p>
        <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('home')); ?>" class="btn-primary-hero">Dashboard'a Git <i class="fa-solid fa-arrow-right"></i></a>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn-primary-hero"><i class="fa-brands fa-google"></i> Google ile Kaydol</a>
                <a href="<?php echo e(route('register')); ?>" class="btn-outline-hero">E-posta ile Kaydol</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="footer-nav">
        <a href="#features">Özellikler</a>
        <a href="#pricing">Fiyatlar</a>
        <a href="<?php echo e(route('login')); ?>">Giriş</a>
        <a href="<?php echo e(route('register')); ?>">Kayıt</a>
        <a href="#">Gizlilik</a>
        <a href="#">Kullanım Şartları</a>
    </div>
    <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:12px;">
        <?php if(!empty($siteLogo)): ?>
            <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="<?php echo e($siteName); ?>"
                 style="width:28px;height:28px;object-fit:contain;border-radius:8px;">
        <?php else: ?>
            <img src="<?php echo e(asset('images/postpilot-logo.svg')); ?>" alt="<?php echo e($siteName); ?>"
                 style="width:28px;height:28px;object-fit:contain;border-radius:8px;">
        <?php endif; ?>
        <span style="font-weight:700;font-size:.9rem;"><?php echo e($siteName); ?></span>
    </div>
    <div class="footer-copy">&copy; <?php echo e(date('Y')); ?> <?php echo e($siteName); ?>. Tüm hakları saklıdır.</div>
</footer>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<script>
function lpSetCycle(cycle, btn) {
    // Toggle butonları güncelle
    document.querySelectorAll('.cycle-toggle button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Fiyat bloklarını göster/gizle
    ['monthly','yearly','lifetime'].forEach(c => {
        document.querySelectorAll('.lp-price-' + c).forEach(el => el.classList.remove('active'));
    });
    document.querySelectorAll('.lp-price-' + cycle).forEach(el => el.classList.add('active'));
}
</script>
</body>
</html>
<?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/welcome.blade.php ENDPATH**/ ?>
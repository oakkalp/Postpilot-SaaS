<nav id="sidebar">
    <!-- Brand -->
    <a href="{{ url('/') }}" class="sidebar-brand">
        @if(!empty($siteLogo))
            <img src="{{ asset('storage/' . $siteLogo) }}"
                 alt="{{ $siteName ?? 'PostPilot' }}"
                 class="brand-logo-img"
                 style="height:36px;width:36px;object-fit:contain;border-radius:8px;flex-shrink:0;">
        @else
            <img src="{{ asset('images/postpilot-logo.svg') }}"
                 alt="PostPilot"
                 class="brand-logo-img"
                 style="height:36px;width:36px;object-fit:contain;border-radius:8px;flex-shrink:0;">
        @endif
        <span class="brand-text">{{ $siteName ?? config('app.name', 'PostPilot') }}</span>
    </a>

    <!-- Navigation -->
    <div class="sidebar-nav">
        <div class="nav-section-label">Ana Menü</div>

        <a href="{{ route('home') }}"
           class="nav-item-link {{ request()->routeIs('home') ? 'active' : '' }}"
           title="Dashboard">
            <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="nav-section-label" style="margin-top:4px;">İçerik Üretimi</div>

        <a href="{{ route('posts.create_advanced') }}"
           class="nav-item-link {{ request()->routeIs('posts.create_advanced') ? 'active' : '' }}"
           title="Fotoğraf Düzenle">
            <span class="nav-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
            <span class="nav-text">Fotoğraf Düzenle</span>
        </a>

        <a href="{{ route('posts.create') }}"
           class="nav-item-link {{ request()->routeIs('posts.create') ? 'active' : '' }}"
           title="Metin İçerik">
            <span class="nav-icon"><i class="fa-solid fa-pen-to-square"></i></span>
            <span class="nav-text">Metin İçerik</span>
        </a>

        <a href="{{ route('posts.bulk_create') }}"
           class="nav-item-link {{ request()->routeIs('posts.bulk_create') ? 'active' : '' }}"
           title="AI Fabrikası">
            <span class="nav-icon"><i class="fa-solid fa-layer-group"></i></span>
            <span class="nav-text">AI Fabrikası</span>
            <span class="nav-badge bg-primary text-white">TOPLU</span>
        </a>

        <a href="{{ route('posts.carousel_create') }}"
           class="nav-item-link {{ request()->routeIs('posts.carousel_create') ? 'active' : '' }}"
           title="Carousel Post">
            <span class="nav-icon"><i class="fa-solid fa-clone"></i></span>
            <span class="nav-text">Carousel Post</span>
        </a>

        <a href="{{ route('posts.video_create') }}"
           class="nav-item-link {{ request()->routeIs('posts.video_create') ? 'active' : '' }}"
           title="Video / Reels">
            <span class="nav-icon"><i class="fa-solid fa-film"></i></span>
            <span class="nav-text">Video / Reels</span>
            <span class="nav-badge" style="background:rgba(239,68,68,.15);color:#ef4444;">YENİ</span>
        </a>

        <div class="nav-section-label" style="margin-top:4px;">Yönetim</div>

        <a href="{{ route('calendar.index') }}"
           class="nav-item-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}"
           title="İçerik Takvimi">
            <span class="nav-icon"><i class="fa-solid fa-calendar-days"></i></span>
            <span class="nav-text">İçerik Takvimi</span>
        </a>

        <a href="{{ route('analytics.index') }}"
           class="nav-item-link {{ request()->routeIs('analytics.*') ? 'active' : '' }}"
           title="Analytics">
            <span class="nav-icon">
                <i class="fa-solid fa-chart-mixed" aria-hidden="true"></i>
                <!-- Inline SVG fallback for environments where FontAwesome CDN is blocked -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-fallback" style="vertical-align:middle;margin-left:2px;">
                    <rect x="3" y="11" width="3" height="7" fill="currentColor"/>
                    <rect x="9" y="7" width="3" height="11" fill="currentColor"/>
                    <rect x="15" y="3" width="3" height="15" fill="currentColor"/>
                </svg>
            </span>
            <span class="nav-text">Analytics</span>
        </a>

        <a href="{{ route('welcome-dm.index') }}"
           class="nav-item-link {{ request()->routeIs('welcome-dm.*') ? 'active' : '' }}"
           title="Karşılama DM">
            <span class="nav-icon"><i class="fa-solid fa-comment-dots"></i></span>
            <span class="nav-text">Karşılama DM</span>
            @php
                $dmActive = Auth::user()->welcomeDmSetting?->is_active ?? false;
            @endphp
            @if($dmActive)
                <span class="nav-badge bg-success" style="width:8px;height:8px;padding:0;border-radius:50%;margin-left:auto;"></span>
            @endif
        </a>

        <a href="{{ route('posts.index') }}"
           class="nav-item-link {{ request()->routeIs('posts.index') ? 'active' : '' }}"
           title="Gönderilerim">
            <span class="nav-icon"><i class="fa-solid fa-images"></i></span>
            <span class="nav-text">Gönderilerim</span>
            @php $pendingCount = Auth::user()->posts()->where('ai_task_status','pending')->orWhere('ai_task_status','processing')->count(); @endphp
            @if($pendingCount > 0)
                <span class="nav-badge bg-warning text-dark">{{ $pendingCount }}</span>
            @endif
        </a>

        <a href="{{ route('special-days.index') }}"
           class="nav-item-link {{ request()->routeIs('special-days.index') ? 'active' : '' }}"
           title="Özel Günler">
            <span class="nav-icon">
                <i class="fa-solid fa-calendar-star" aria-hidden="true"></i>
                <!-- Inline SVG fallback -->
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-fallback" style="vertical-align:middle;margin-left:2px;">
                    <rect x="3" y="3" width="14" height="14" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
                    <path d="M8 7l2 1 1-2 1 2 2-1-1 2 2 1-2 1 1 2-2-1-1 2-1-2-2 1 1-2-2-1 2-1-1-2z" fill="currentColor"/>
                </svg>
            </span>
            <span class="nav-text">Özel Günler</span>
        </a>

        <a href="{{ route('billing.plans') }}"
           class="nav-item-link {{ request()->routeIs('billing.*') ? 'active' : '' }}"
           title="Paketler">
            <span class="nav-icon"><i class="fa-solid fa-crown"></i></span>
            <span class="nav-text">Paketler</span>
            @if(!Auth::user()->subscription)
                <span class="nav-badge" style="background:rgba(245,158,11,.15);color:var(--warning);">Yükselt</span>
            @endif
        </a>

        <a href="{{ route('user.settings') }}"
           class="nav-item-link {{ request()->routeIs('user.settings') ? 'active' : '' }}"
           title="Ayarlar">
            <span class="nav-icon"><i class="fa-solid fa-sliders"></i></span>
            <span class="nav-text">Ayarlar</span>
        </a>

        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
            <hr class="sidebar-divider">
            <div class="nav-section-label">Admin Paneli</div>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               title="Admin Dashboard">
                <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                <span class="nav-text">İstatistikler</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="nav-item-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               title="Kullanıcılar">
                <span class="nav-icon"><i class="fa-solid fa-users"></i></span>
                <span class="nav-text">Kullanıcılar</span>
            </a>

            <a href="{{ route('admin.subscriptions.index') }}"
               class="nav-item-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}"
               title="Paketler">
                <span class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                <span class="nav-text">Paketler</span>
            </a>

            <a href="{{ route('admin.system_settings.index') }}"
               class="nav-item-link {{ request()->routeIs('admin.system_settings.*') ? 'active' : '' }}"
               title="AI Ayarları">
                <span class="nav-icon"><i class="fa-solid fa-robot"></i></span>
                <span class="nav-text">AI Ayarları</span>
            </a>

            <a href="{{ route('admin.logs.index') }}"
               class="nav-item-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}"
               title="Loglar">
                <span class="nav-icon"><i class="fa-solid fa-scroll"></i></span>
                <span class="nav-text">Loglar</span>
            </a>

            <a href="{{ route('admin.scheduled_list') }}"
               class="nav-item-link {{ request()->routeIs('admin.scheduled_list') ? 'active' : '' }}"
               title="Zamanlanmış Gönderiler">
                <span class="nav-icon"><i class="fa-solid fa-clock"></i></span>
                <span class="nav-text">Zamanlanmış Gönderiler</span>
            </a>

            <a href="{{ route('admin.run_migrate') }}"
               class="nav-item-link {{ request()->routeIs('admin.run_migrate') ? 'active' : '' }}"
               title="Migration Çalıştır">
                <span class="nav-icon"><i class="fa-solid fa-database"></i></span>
                <span class="nav-text">Migration Çalıştır</span>
            </a>
        @endif
    </div>

    <!-- User Section -->
    <div class="sidebar-user">
        <div class="dropdown w-100">
            <a href="#" class="d-flex align-items-center text-decoration-none" data-bs-toggle="dropdown">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">
                        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                            <i class="fa-solid fa-shield-halved me-1" style="color: #f59e0b;"></i>Admin
                        @elseif(Auth::user()->subscription)
                            {{ Auth::user()->subscription->name }}
                        @else
                            Free Plan
                        @endif
                    </div>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark shadow-lg" style="min-width: 180px;">
                <li class="px-3 py-2">
                    <div class="small text-secondary">{{ Auth::user()->email }}</div>
                </li>
                <li><hr class="dropdown-divider border-secondary my-1"></li>
                <li><a class="dropdown-item" href="{{ route('user.settings') }}"><i class="fa-solid fa-gear me-2"></i>Ayarlar</a></li>
                <li><hr class="dropdown-divider border-secondary my-1"></li>
                <li>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('sidebar-logout').submit();">
                        <i class="fa-solid fa-right-from-bracket me-2"></i>Çıkış Yap
                    </a>
                    <form id="sidebar-logout" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
            </ul>
        </div>
    </div>
</nav>

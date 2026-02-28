@extends('layouts.dashboard')
@section('title', 'Paket Yönetimi')

@section('content')
<div class="page-header">
    <div>
        <h1>Paket Yönetimi</h1>
        <p>Abonelik planlarını, fiyatlandırmayı ve limitleri yönetin</p>
    </div>
    <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-gradient btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Yeni Paket
    </a>
</div>

@if(session('success'))
<div class="alert alert-success mb-3">{{ session('success') }}</div>
@endif

<!-- Plan Tipleri Açıklama -->
<div class="row g-3 mb-4">
    @foreach([
        ['free',      'Ücretsiz Plan', 'Temel özellikler, admin\'den belirlenen aylık limit',     '#10b981', 'fa-gift'],
        ['own_key',   'Kendi API',     'Kullanıcı kendi AI API anahtarını ekler, aylık gönderi limiti tanımlanır', '#6366f1', 'fa-key'],
        ['system_ai', 'Sistem AI',     'Sistemin AI servislerini kullanır, paket bazlı ücretlendirme',             '#f59e0b', 'fa-robot'],
        ['premium',   'Premium',       'Tüm özellikler + kendi AI key + sistem AI + video/reels',  '#ef4444', 'fa-crown'],
    ] as [$type, $name, $desc, $color, $icon])
    <div class="col-md-3">
        <div class="card" style="border-left:3px solid {{ $color }};">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="fa-solid {{ $icon }}" style="color:{{ $color }};font-size:.875rem;"></i>
                    <span class="fw-bold" style="font-size:.8rem;">{{ $name }}</span>
                </div>
                <p class="text-secondary mb-0" style="font-size:.72rem;">{{ $desc }}</p>
            </div>
        </div>
    </div>
    @endforeach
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
                    @forelse($subscriptions as $sub)
                    @php
                        $typeColors = ['free'=>'#10b981','own_key'=>'#6366f1','system_ai'=>'#f59e0b','premium'=>'#ef4444'];
                        $typeLabels = ['free'=>'Ücretsiz','own_key'=>'Kendi API','system_ai'=>'Sistem AI','premium'=>'Premium'];
                        $color = $typeColors[$sub->plan_type ?? 'system_ai'] ?? '#6366f1';
                        $userCount = $sub->users()->count();
                    @endphp
                    <tr style="border-bottom:1px solid var(--border);">
                        <td style="padding:14px 16px;">
                            <div class="fw-bold" style="font-size:.875rem;">{{ $sub->name }}</div>
                            @if($sub->features)
                            <div class="text-secondary" style="font-size:.7rem;">{{ implode(' · ', array_slice($sub->features, 0, 2)) }}</div>
                            @endif
                        </td>
                        <td style="padding:14px 16px;">
                            <span style="background:{{ $color }}20;color:{{ $color }};padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600;">
                                {{ $typeLabels[$sub->plan_type ?? ''] ?? $sub->plan_type }}
                            </span>
                        </td>
                        <td style="padding:14px 16px;">
                            <span class="fw-semibold">{{ $sub->formatted_price }}</span>
                            @if($sub->billing_cycle === 'yearly')
                            <span class="badge bg-success ms-1" style="font-size:.6rem;">YILLIK</span>
                            @endif
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold">{{ $sub->post_limit ?: '∞' }}</span>
                            <div class="text-secondary" style="font-size:.65rem;">/ay</div>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold">{{ $sub->story_limit ?: '∞' }}</span>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold">{{ $sub->reel_limit ?: '∞' }}</span>
                        </td>
                        <td style="padding:14px 16px;">
                            {{ $sub->duration_days }} gün
                            <div class="text-secondary" style="font-size:.7rem;">{{ $sub->billing_cycle === 'yearly' ? '365 gün' : '30 gün' }}</div>
                        </td>
                        <td style="padding:14px 16px;text-align:center;">
                            <span class="fw-bold" style="color:var(--primary);">{{ $userCount }}</span>
                        </td>
                        <td style="padding:14px 16px;">
                            @if($sub->is_active)
                            <span style="color:#10b981;font-size:.75rem;"><i class="fa-solid fa-circle-dot me-1"></i>Aktif</span>
                            @else
                            <span style="color:var(--text-secondary);font-size:.75rem;"><i class="fa-solid fa-circle-dot me-1"></i>Pasif</span>
                            @endif
                        </td>
                        <td style="padding:14px 16px;">
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.subscriptions.edit', $sub->id) }}"
                                   class="btn btn-sm btn-outline-primary" style="padding:4px 10px;font-size:.75rem;">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                @if($userCount === 0)
                                <form action="{{ route('admin.subscriptions.destroy', $sub->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="padding:4px 10px;font-size:.75rem;"
                                            data-confirm="Bu paketi silmek istediğinize emin misiniz?"
                                            data-confirm-title="Paketi Sil" data-confirm-type="danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                <span class="btn btn-sm btn-outline-secondary disabled" style="padding:4px 10px;font-size:.75rem;" title="{{ $userCount }} aktif kullanıcı var">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-secondary">
                            Henüz paket oluşturulmadı.
                        </td>
                    </tr>
                    @endforelse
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
        <form method="POST" action="{{ route('admin.system_settings.update') }}" class="row g-3 align-items-end">
            @csrf @method('PUT')
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Aylık Ücretsiz Gönderi Limiti</label>
                <input type="number" class="form-control" name="free_monthly_post_limit" min="0"
                       value="{{ \App\Models\Setting::where('key','free_monthly_post_limit')->value('value') ?? 3 }}">
                <div class="form-text" style="font-size:.72rem;">Bu rakam, paketin olmayan tüm kullanıcılara uygulanır.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold" style="font-size:.8rem;">Aylık Ücretsiz Story Limiti</label>
                <input type="number" class="form-control" name="free_monthly_story_limit" min="0"
                       value="{{ \App\Models\Setting::where('key','free_monthly_story_limit')->value('value') ?? 3 }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fa-solid fa-save me-1"></i> Kaydet
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.dashboard')
@section('title', 'Yeni Paket Oluştur')

@section('content')
<div class="page-header">
    <div>
        <h1>Yeni Paket Oluştur</h1>
        <p>Kullanıcılarınız için abonelik planı tanımlayın</p>
    </div>
    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Geri
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <form method="POST" action="{{ route('admin.subscriptions.store') }}">
            @csrf

            <div class="card mb-4">
                <div class="card-header"><h6 class="fw-bold mb-0"><i class="fa-solid fa-tag me-2 text-primary"></i>Paket Bilgileri</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Paket Adı *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Örn: Starter, Pro, Premium" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Paket Tipi *</label>
                            <select name="plan_type" class="form-select" style="font-size:.875rem;" required>
                                <option value="free" {{ old('plan_type')==='free' ? 'selected':'' }}>Ücretsiz</option>
                                <option value="own_key" {{ old('plan_type')==='own_key' ? 'selected':'' }}>Kendi AI API Anahtarı</option>
                                <option value="system_ai" {{ old('plan_type')==='system_ai' ? 'selected':'' }} selected>Sistem AI Servisleri</option>
                                <option value="premium" {{ old('plan_type')==='premium' ? 'selected':'' }}>Premium (Hepsi)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Fiyat (₺)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', 0) }}" min="0">
                            <div class="form-text" style="font-size:.7rem;">0 = Ücretsiz plan</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Süre (Gün)</label>
                            <input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', 30) }}" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Faturalama Döngüsü</label>
                            <select name="billing_cycle" class="form-select" style="font-size:.875rem;">
                                <option value="monthly">Aylık</option>
                                <option value="yearly">Yıllık</option>
                                <option value="lifetime">Ömür Boyu</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="fw-bold mb-0"><i class="fa-solid fa-gauge me-2 text-primary"></i>İçerik Limitleri (Aylık)</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Post Limiti</label>
                            <input type="number" name="post_limit" class="form-control" value="{{ old('post_limit', 10) }}" min="0">
                            <div class="form-text" style="font-size:.7rem;">0 = limitsiz</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Story Limiti</label>
                            <input type="number" name="story_limit" class="form-control" value="{{ old('story_limit', 10) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Reels Limiti</label>
                            <input type="number" name="reel_limit" class="form-control" value="{{ old('reel_limit', 0) }}" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Carousel Limiti</label>
                            <input type="number" name="carousel_limit" class="form-control" value="{{ old('carousel_limit', 0) }}" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">AI Text Üretme Limiti</label>
                            <input type="number" name="ai_generation_limit" class="form-control" value="{{ old('ai_generation_limit', 50) }}" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">AI Görsel Düzenleme Limiti</label>
                            <input type="number" name="ai_edit_limit" class="form-control" value="{{ old('ai_edit_limit', 20) }}" min="0">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ek Özellikler (Feature Flags) --}}
            <div class="card mb-4 border-primary border-opacity-25">
                <div class="card-header" style="background:rgba(13,110,253,.06);">
                    <h6 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-toggle-on me-2"></i>Ek Özellikler</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Bu pakete dahil edilecek ek özellikleri seçin.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="d-flex align-items-start gap-3 p-3 rounded-3 border" style="cursor:pointer;">
                                <input type="checkbox" name="has_welcome_dm" id="hasWelcomeDm" class="form-check-input mt-1"
                                    {{ old('has_welcome_dm') ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold" style="font-size:.875rem;">
                                        <i class="bi bi-chat-heart-fill text-primary me-1"></i>
                                        Karşılama DM Otomasyonu
                                    </div>
                                    <div class="text-muted" style="font-size:.75rem;">
                                        Yeni takipçilere otomatik kişiselleştirilmiş karşılama mesajı gönderme özelliği.
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="fw-bold mb-0"><i class="fa-solid fa-robot me-2 text-primary"></i>İzin Verilen AI Servisleri</h6></div>
                <div class="card-body">
                    <p class="text-secondary mb-3" style="font-size:.78rem;">Boş bırakılırsa tüm aktif sağlayıcılar kullanılabilir.</p>
                    <div class="row g-2">
                        @foreach($providers as $provider)
                        <div class="col-md-6">
                            <label class="d-flex align-items-center gap-2 p-2 rounded"
                                   style="border:1px solid var(--border);cursor:pointer;">
                                <input type="checkbox" name="allowed_ai_providers[]" value="{{ $provider->id }}" checked>
                                <span style="font-size:.8rem;font-weight:600;">{{ $provider->name }}</span>
                                <span class="text-secondary" style="font-size:.7rem;">{{ $provider->provider_type }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="fw-bold mb-0"><i class="fa-solid fa-star me-2 text-primary"></i>Özellikler (Gösterim için)</h6></div>
                <div class="card-body">
                    <div id="featuresList">
                        <div class="input-group mb-2 feature-row">
                            <input type="text" class="form-control" name="features[]" placeholder="Örn: 10 gönderi/ay" style="font-size:.875rem;">
                            <button type="button" class="btn btn-outline-danger remove-feature" style="font-size:.8rem;"><i class="fa-solid fa-minus"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-1" id="addFeature">
                        <i class="fa-solid fa-plus me-1"></i> Özellik Ekle
                    </button>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-gradient flex-grow-1">
                    <i class="fa-solid fa-save me-1"></i> Paketi Oluştur
                </button>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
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
@endsection

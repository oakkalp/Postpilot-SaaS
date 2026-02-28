

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-calendar-star me-2 text-primary"></i>Özel Günler Otomatik Paylaşım
            </h1>
            <p class="text-secondary small mb-0">Özel günlerde AI otomatik içerik üretip Instagram'a paylaşır.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-check-double me-1"></i>Toplu İşlemler
                </button>
                <ul class="dropdown-menu shadow" style="border-color:var(--border);">
                    <li class="px-3 py-1 text-secondary small fw-semibold">Tümü</li>
                    <li>
                        <button class="dropdown-item small" onclick="bulkToggle('activate', 'all')">
                            <i class="fa-solid fa-toggle-on text-success me-2"></i>Tümünü Aktifleştir
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item small" onclick="bulkToggle('deactivate', 'all')">
                            <i class="fa-solid fa-toggle-off text-secondary me-2"></i>Tümünü Deaktifleştir
                        </button>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li class="px-3 py-1 text-secondary small fw-semibold">Kategoriye Göre</li>
                    <li>
                        <button class="dropdown-item small" onclick="bulkToggle('activate', 'national')">
                            🇹🇷 Milli Bayramları Aktifleştir
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item small" onclick="bulkToggle('activate', 'international')">
                            🌍 Uluslararası Günleri Aktifleştir
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item small" onclick="bulkToggle('deactivate', 'international')">
                            🌍 Uluslararası Günleri Kapat
                        </button>
                    </li>
                </ul>
            </div>
            <a href="<?php echo e(route('special-days.test')); ?>" class="btn btn-sm btn-outline-info" target="_blank">
                <i class="fas fa-flask me-1"></i>Dry-run (önizleme)
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        
        <div class="col-lg-3 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-map-marker-alt me-2"></i>Konumunuz</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Şehir ve ilçenizi girin — o bölgeye özel kurtuluş günleri otomatik eklenir.</p>
                    <form action="<?php echo e(route('special-days.location')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">İl</label>
                            <select name="city" class="form-select form-select-sm" id="citySelect">
                                <option value="">-- Seçiniz --</option>
                                <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($city); ?>" <?php echo e(strtolower($user->city ?? '') === $city ? 'selected' : ''); ?>>
                                        <?php echo e(ucfirst($city)); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">İlçe <span class="text-muted">(opsiyonel)</span></label>
                            <input type="text" name="district" class="form-control form-control-sm"
                                   value="<?php echo e($user->district); ?>" placeholder="Ödemiş, Bergama...">
                            <div class="form-text">Küçük harf, Türkçe karakter kullanın</div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-save me-1"></i>Konumu Kaydet
                        </button>
                    </form>

                    <?php if(!empty($user->city)): ?>
                    <hr>
                    <div class="small">
                        <i class="fas fa-map-pin text-success me-1"></i>
                        <strong><?php echo e(ucfirst($user->city)); ?></strong>
                        <?php if(!empty($user->district)): ?> / <?php echo e(ucfirst($user->district)); ?> <?php endif; ?>
                        <br><span class="text-muted">Bölgenize özel günler aktif</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card shadow mt-3">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-info-circle text-info me-2"></i>Nasıl Çalışır?</h6>
                    <ul class="small text-muted ps-3 mb-0">
                        <li>Sistem her <strong>15 dakikada</strong> bir kontrol eder; yayın saatiniz geldiyse paylaşır</li>
                        <li>O güne özel AI ile görsel üretilir</li>
                        <li>Instagram'a otomatik paylaşılır</li>
                        <li>Yayın saatini her gün için özelleştirebilirsiniz</li>
                    </ul>
                </div>
            </div>

            
            <div class="card shadow mt-3 border-success">
                <div class="card-header py-2 bg-success bg-opacity-25">
                    <h6 class="m-0 fw-bold"><i class="fas fa-paper-plane me-2"></i>Özel günü şimdi paylaş</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-2">Seçtiğiniz tarihte özel gün varsa ve aktifse, AI görsel üretilip Instagram’a paylaşılır (sadece sizin hesabınız).</p>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tarih</label>
                        <input type="date" id="runTestDate" class="form-control form-control-sm" value="<?php echo e(now()->format('Y-m-d')); ?>">
                        <div class="form-text small">Örn. 14 Şubat: 2025-02-14, Cuma: 2025-02-28</div>
                    </div>
                    <button type="button" class="btn btn-success btn-sm w-100 mb-2" id="runTestBtnNow">
                        <i class="fas fa-bolt me-1"></i>Bugünkü özel günü şimdi paylaş
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm w-100" id="runTestBtn">
                        <i class="fas fa-flask me-1"></i>Seçilen tarihle paylaş
                    </button>
                    <div id="runTestResult" class="mt-2 small" style="display:none;"></div>
                    <pre id="runTestOutput" class="bg-dark text-light p-2 rounded small mt-2 mb-0" style="max-height:200px;overflow:auto;display:none;font-size:0.7rem;"></pre>
                </div>
            </div>
        </div>

        
        <div class="col-lg-9">
            <form action="<?php echo e(route('special-days.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                
                <ul class="nav nav-tabs mb-3" id="dayTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#tab-national">
                            🇹🇷 Milli Bayramlar <span class="badge bg-primary"><?php echo e($grouped['national']->count()); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-religious">
                            🌙 Dini Bayramlar <span class="badge bg-success"><?php echo e($grouped['religious']->count()); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-international">
                            🌍 Uluslararası <span class="badge bg-info"><?php echo e($grouped['international']->count()); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#tab-regional">
                            🏙️ <?php echo e(!empty($user->city) ? ucfirst($user->city) . ' Günleri' : 'Şehir/İlçe'); ?>

                            <?php if($grouped['regional']->count() > 0): ?>
                                <span class="badge bg-warning text-dark"><?php echo e($grouped['regional']->count()); ?></span>
                            <?php elseif(empty($user->city)): ?>
                                <span class="badge bg-secondary">Konum Girin</span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <?php $__currentLoopData = ['national' => 'tab-national', 'religious' => 'tab-religious', 'international' => 'tab-international', 'regional' => 'tab-regional']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scope => $tabId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="tab-pane fade <?php echo e($scope === 'national' ? 'show active' : ''); ?>" id="<?php echo e($tabId); ?>">
                        <?php $__empty_1 = true; $__currentLoopData = $grouped[$scope]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $s = $settingsMap[$day->id] ?? null;
                            $isActive = $s ? (bool)$s['is_active'] : true;
                        ?>
                        <div class="card shadow-sm mb-3 border-<?php echo e($isActive ? 'success' : 'secondary'); ?>" id="day-card-<?php echo e($day->id); ?>">
                            <div class="card-body py-3">
                                <div class="row align-items-center">
                                    
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <span class="fs-3 me-3"><?php echo e($day->icon); ?></span>
                                            <div>
                                                <div class="fw-bold"><?php echo e($day->name); ?></div>
                                                <small class="text-muted">
                                                    <?php if($day->date_type === 'fixed'): ?>
                                                        <?php echo e($day->day); ?>/<?php echo e($day->month); ?> her yıl
                                                    <?php else: ?>
                                                        <?php echo e($day->week_of_month); ?>. Pazar, <?php echo e($day->month); ?>. ay
                                                    <?php endif; ?>
                                                    <?php if($day->region): ?>
                                                        · <span class="badge bg-light text-dark"><?php echo e(ucfirst($day->region)); ?></span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-2 text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input type="hidden" name="days[<?php echo e($day->id); ?>][is_active]" class="day-active-input" data-day-id="<?php echo e($day->id); ?>" value="<?php echo e($isActive ? '1' : '0'); ?>">
                                            <input class="form-check-input day-toggle" type="checkbox" role="switch"
                                                   id="toggle-<?php echo e($day->id); ?>"
                                                   data-card="day-card-<?php echo e($day->id); ?>"
                                                   data-day-id="<?php echo e($day->id); ?>"
                                                   <?php echo e($isActive ? 'checked' : ''); ?>>
                                            <label class="form-check-label ms-2 small" for="toggle-<?php echo e($day->id); ?>">
                                                <?php echo e($isActive ? 'Aktif' : 'Pasif'); ?>

                                            </label>
                                        </div>
                                    </div>

                                    
                                    <div class="col-md-2">
                                        <select name="days[<?php echo e($day->id); ?>][post_type]" class="form-select form-select-sm">
                                            <option value="story" <?php echo e(($s['post_type'] ?? 'story') === 'story' ? 'selected' : ''); ?>>📱 Story</option>
                                            <option value="post"  <?php echo e(($s['post_type'] ?? 'story') === 'post'  ? 'selected' : ''); ?>>🖼️ Post</option>
                                        </select>
                                    </div>

                                    
                                    <div class="col-md-2">
                                        <input type="time" name="days[<?php echo e($day->id); ?>][publish_time]"
                                               class="form-control form-control-sm"
                                               value="<?php echo e($s['publish_time'] ?? '09:00'); ?>">
                                    </div>

                                    
                                    <div class="col-md-2 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#prompt-<?php echo e($day->id); ?>">
                                            <i class="fas fa-pen me-1"></i>Prompt
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info preview-prompt-btn"
                                                data-day-id="<?php echo e($day->id); ?>" title="Prompt önizle">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                
                                <div class="collapse mt-3" id="prompt-<?php echo e($day->id); ?>">
                                    <label class="form-label small fw-bold">Özel Prompt <span class="text-muted">(boş bırakırsanız varsayılan kullanılır)</span></label>
                                    <textarea name="days[<?php echo e($day->id); ?>][custom_prompt]"
                                              class="form-control form-control-sm" rows="3"
                                              placeholder="<?php echo e($day->default_prompt); ?>"><?php echo e($s['custom_prompt'] ?? ''); ?></textarea>
                                    <div class="form-text text-muted mt-1">
                                        <i class="fas fa-lightbulb text-warning me-1"></i>Varsayılan: <?php echo e(Str::limit($day->default_prompt, 100)); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <?php if($scope === 'regional'): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                <?php if(!$user->city): ?>
                                    <strong>Konum girilmemiş.</strong> Sol taraftan ilinizi seçin — o ile ait kurtuluş günleri burada görünür.
                                <?php else: ?>
                                    <strong><?php echo e(ucfirst($user->city)); ?></strong> için özel gün bulunamadı.
                                    <?php if($user->district): ?> İlçe: <strong><?php echo e(ucfirst($user->district)); ?></strong>. <?php endif; ?>
                                    Farklı bir il/ilçe deneyin.
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">Bu kategoride özel gün bulunmuyor.</div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="card shadow mt-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            <i class="fas fa-clock me-1"></i>Sistem her gün 09:00'da otomatik kontrol eder
                        </span>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i>Tüm Ayarları Kaydet
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="promptPreviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <div>
                    <h5 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2">
                        <span id="previewIcon">📅</span>
                        <span id="previewDayName">Özel Gün Önizlemesi</span>
                    </h5>
                    <span class="badge mt-1" id="previewType" style="background:rgba(99,102,241,.1);color:var(--primary);font-size:.7rem;"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2 text-secondary small fw-semibold">AI'ya gönderilecek prompt:</div>
                <div id="previewPromptText"
                     style="background:var(--body-bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px;font-size:.85rem;line-height:1.7;white-space:pre-wrap;">
                    Yükleniyor...
                </div>
                <div class="mt-3 p-2 rounded-2 small"
                     style="background:rgba(99,102,241,.06);border:1px solid rgba(99,102,241,.12);">
                    <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                    <strong>İpucu:</strong> Prompt'u özelleştirmek için <code>{business_name}</code>, <code>{city}</code>, <code>{date}</code> değişkenlerini kullanabilirsiniz.
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Toggle: görsel + hidden güncelle; kullanıcı değiştirdiyse anında sunucuya kaydet
function syncDayActive(checkbox, saveToServer) {
    const dayId = checkbox.dataset.dayId;
    const hidden = document.querySelector('.day-active-input[data-day-id="' + dayId + '"]');
    if (hidden) hidden.value = checkbox.checked ? '1' : '0';
    const card = document.getElementById(checkbox.dataset.card);
    const label = checkbox.nextElementSibling;
    if (checkbox.checked) {
        if (card) card.classList.replace('border-secondary', 'border-success');
        if (label) label.textContent = 'Aktif';
    } else {
        if (card) card.classList.replace('border-success', 'border-secondary');
        if (label) label.textContent = 'Pasif';
    }
    if (saveToServer) {
        fetch('<?php echo e(route("special-days.toggle_day")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ day_id: parseInt(dayId, 10), is_active: checkbox.checked ? 1 : 0 }),
        }).then(r => r.json()).then(data => {
            if (data.success && typeof showToast === 'function') showToast(data.is_active ? 'Aktif kaydedildi' : 'Pasif kaydedildi', 'success');
        }).catch(() => {});
    }
}
document.querySelectorAll('.day-toggle').forEach(toggle => {
    toggle.addEventListener('change', function() {
        syncDayActive(this, true);
    });
});
// Form gönderilmeden önce tüm checkbox'ları hidden ile eşle (kesin kayıt)
document.querySelector('form[action*="special-days"]').addEventListener('submit', function() {
    document.querySelectorAll('.day-toggle').forEach(function(cb) { syncDayActive(cb); });
});

// Toplu toggle
async function bulkToggle(action, scope) {
    const label = action === 'activate' ? 'aktifleştiriliyor' : 'deaktifleştiriliyor';
    if (!confirm(`${scope === 'all' ? 'Tüm' : scope} özel günler ${label}...`)) return;

    try {
        const resp = await fetch('<?php echo e(route("special-days.bulk_toggle")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ action, scope }),
        });
        const data = await resp.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => window.location.reload(), 1200);
        }
    } catch(e) {
        showToast('Hata oluştu.', 'error');
    }
}

// Prompt önizleme
document.querySelectorAll('.preview-prompt-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const dayId = this.dataset.dayId;
        document.getElementById('previewPromptText').textContent = 'Yükleniyor...';

        try {
            const resp = await fetch(`/special-days/${dayId}/preview-prompt`);
            const data = await resp.json();
            document.getElementById('previewIcon').textContent = data.icon || '📅';
            document.getElementById('previewDayName').textContent = data.day_name;
            document.getElementById('previewType').textContent = data.type === 'reel' ? '🎬 Reel' : (data.type === 'story' ? '📲 Story' : '📸 Post');
            document.getElementById('previewPromptText').textContent = data.prompt || '(Prompt tanımlanmamış)';
        } catch(e) {
            document.getElementById('previewPromptText').textContent = 'Hata oluştu.';
        }

        const bsModal = getBootstrap()?.Modal;
        if (bsModal) {
            new bsModal(document.getElementById('promptPreviewModal')).show();
        }
    });
});

// Ortak: özel gün paylaşımı tetikle
async function runSpecialDayPublish(dateValue) {
    const resultEl = document.getElementById('runTestResult');
    const outputEl = document.getElementById('runTestOutput');
    resultEl.style.display = 'block';
    resultEl.innerHTML = '<span class="text-muted">Çalıştırılıyor… AI görsel üretilebilir, birkaç saniye sürebilir.</span>';
    outputEl.style.display = 'none';
    document.getElementById('runTestBtn').disabled = true;
    document.getElementById('runTestBtnNow').disabled = true;

    try {
        const resp = await fetch('<?php echo e(route("special-days.run_test")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ date: dateValue || null }),
        });
        const data = await resp.json();
        resultEl.innerHTML = data.success
            ? '<span class="text-success">' + (data.message || 'Tamamlandı.') + '</span>'
            : '<span class="text-danger">' + (data.message || 'Hata oluştu.') + '</span>';
        if (data.output) {
            outputEl.textContent = data.output;
            outputEl.style.display = 'block';
        }
    } catch (e) {
        resultEl.innerHTML = '<span class="text-danger">İstek hatası: ' + e.message + '</span>';
    }
    document.getElementById('runTestBtn').disabled = false;
    document.getElementById('runTestBtnNow').disabled = false;
}

document.getElementById('runTestBtnNow').addEventListener('click', function() {
    const today = new Date().toISOString().slice(0, 10);
    runSpecialDayPublish(today);
});

document.getElementById('runTestBtn').addEventListener('click', function() {
    const date = document.getElementById('runTestDate').value;
    runSpecialDayPublish(date || null);
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/special-days/index.blade.php ENDPATH**/ ?>
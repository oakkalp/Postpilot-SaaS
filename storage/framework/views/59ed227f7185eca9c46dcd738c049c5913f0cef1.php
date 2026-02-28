<?php $__env->startSection('title', 'Karşılama DM Otomasyonu'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">

    
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 fw-bold">
                <i class="bi bi-chat-heart-fill text-primary me-2"></i>
                Karşılama DM Otomasyonu
            </h1>
            <p class="text-muted mb-0">Seni takip etmeye başlayan kişilere otomatik olarak sıcak bir karşılama mesajı gönder.</p>
        </div>
        <?php if($canUseDm): ?>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small"><?php echo e($setting->is_active ? 'Aktif' : 'Pasif'); ?></span>
            <div class="form-check form-switch mb-0" style="transform: scale(1.4);">
                <input class="form-check-input" type="checkbox" id="dmToggle"
                    <?php echo e($setting->is_active ? 'checked' : ''); ?>>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if(!$canUseDm): ?>
    
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body text-white p-4">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="bg-white bg-opacity-25 rounded-3 p-3">
                        <i class="bi bi-lock-fill fs-2 text-warning"></i>
                    </div>
                </div>
                <div class="col">
                    <h5 class="fw-bold mb-1">Bu Özellik Paketinizde Yok</h5>
                    <p class="mb-0 opacity-75">
                        Karşılama DM otomasyonu bu özelliği destekleyen paketlerde ya da yönetici onayıyla kullanılabilir.
                        Paketinizi yükseltin ya da hesap yöneticinizle iletişime geçin.
                    </p>
                </div>
                <div class="col-auto">
                    <a href="<?php echo e(route('billing.plans')); ?>" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-lightning-fill me-1"></i> Paketleri Gör
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        
        <div class="col-lg-7">

            
            <div class="row g-3 mb-4">
                <div class="col-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="h3 fw-bold text-success mb-0"><?php echo e(number_format($stats['total_sent'])); ?></div>
                        <div class="small text-muted">Toplam Gönderilen</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="h3 fw-bold text-primary mb-0"><?php echo e($stats['today_sent']); ?></div>
                        <div class="small text-muted">Bugün Gönderilen</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-0 shadow-sm text-center py-3">
                        <div class="h3 fw-bold text-danger mb-0"><?php echo e($stats['total_failed']); ?></div>
                        <div class="small text-muted">Başarısız</div>
                    </div>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>
                        Mesaj Şablonu
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('welcome-dm.save')); ?>" method="POST" id="dmSettingsForm">
                        <?php echo csrf_field(); ?>

                        
                        <div class="d-flex align-items-center justify-content-between mb-4 p-3 rounded-3"
                            style="background: var(--bs-light, #f8f9fa);">
                            <div>
                                <div class="fw-semibold">Otomasyon Durumu</div>
                                <div class="small text-muted">Yeni takipçilere DM göndermeyi aktifleştir</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                    id="isActiveForm" <?php echo e($setting->is_active ? 'checked' : ''); ?>

                                    <?php echo e(!$canUseDm ? 'disabled' : ''); ?>>
                            </div>
                        </div>

                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Karşılama Mesajı</label>
                            <textarea class="form-control font-monospace" name="message_template" id="messageTemplate"
                                rows="7" <?php echo e(!$canUseDm ? 'disabled' : ''); ?>

                                placeholder="Karşılama mesajınızı buraya yazın..."><?php echo e(old('message_template', $setting->message_template)); ?></textarea>
                            <div class="mt-2 d-flex flex-wrap gap-2">
                                <span class="text-muted small me-1">Kullanılabilir değişkenler:</span>
                                <?php $__currentLoopData = ['{isim}', '{kullanıcı_adı}', '{hesap_adı}', '{tarih}']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $var): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 insert-var"
                                    data-var="<?php echo e($var); ?>" style="font-size: 0.75rem;"><?php echo e($var); ?></button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">
                                    Günlük Maksimum DM
                                    <i class="bi bi-info-circle text-muted ms-1" data-bs-toggle="tooltip"
                                        title="Günde en fazla kaç kişiye DM gönderilsin? Instagram'ın spam politikasına uymak için 50 altında tutmanızı öneririz."></i>
                                </label>
                                <input type="number" class="form-control" name="daily_limit"
                                    value="<?php echo e($setting->daily_limit); ?>" min="1" max="200"
                                    <?php echo e(!$canUseDm ? 'disabled' : ''); ?>>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold">
                                    DM'ler Arası Bekleme (sn)
                                    <i class="bi bi-info-circle text-muted ms-1" data-bs-toggle="tooltip"
                                        title="Art arda DM gönderimlerinin arasındaki bekleme süresi. 30+ saniye önerilir."></i>
                                </label>
                                <input type="number" class="form-control" name="delay_seconds"
                                    value="<?php echo e($setting->delay_seconds); ?>" min="10" max="300"
                                    <?php echo e(!$canUseDm ? 'disabled' : ''); ?>>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4" <?php echo e(!$canUseDm ? 'disabled' : ''); ?>>
                                <i class="bi bi-save me-1"></i> Kaydet
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="previewBtn"
                                <?php echo e(!$canUseDm ? 'disabled' : ''); ?>>
                                <i class="bi bi-eye me-1"></i> Önizle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="col-lg-5">

            
            <div class="card border-0 shadow-sm mb-4"
                style="background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-lightbulb-fill text-warning me-2"></i>
                        Nasıl Çalışır?
                    </h6>
                    <div class="d-flex gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                style="width:30px;height:30px;font-size:0.8rem;">1</div>
                        </div>
                        <div>
                            <div class="fw-semibold small">Yeni Takipçi Tespiti</div>
                            <div class="text-muted small">Sistem her 30 dakikada yeni etkileşime giren takipçileri tespit eder.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                style="width:30px;height:30px;font-size:0.8rem;">2</div>
                        </div>
                        <div>
                            <div class="fw-semibold small">Şablon Doldurulur</div>
                            <div class="text-muted small">Mesajındaki <code>{isim}</code> ve diğer değişkenler otomatik doldurulur.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                style="width:30px;height:30px;font-size:0.8rem;">3</div>
                        </div>
                        <div>
                            <div class="fw-semibold small">DM Gönderilir</div>
                            <div class="text-muted small">Instagram Messaging API üzerinden kişiselleştirilmiş mesaj iletilir.</div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="alert alert-warning py-2 px-3 mb-0 small">
                        <i class="bi bi-shield-exclamation me-1"></i>
                        <strong>Önemli:</strong> Instagram Business hesabınızda
                        <code>instagram_manage_messages</code> izni aktif olmalıdır.
                        Günde 50'den fazla DM göndermemenizi öneririz.
                    </div>
                </div>
            </div>

            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom py-3 d-flex align-items-center justify-content-between">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-clock-history me-2 text-muted"></i>
                        Son Gönderilenler
                    </h6>
                    <?php if($recentLogs->count() > 0): ?>
                    <form action="<?php echo e(route('welcome-dm.clear-logs')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"
                            onclick="return confirm('Tüm DM geçmişi silinsin mi?')">
                            <i class="bi bi-trash me-1"></i>Temizle
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <?php if($recentLogs->isEmpty()): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                        Henüz DM gönderilmedi.
                    </div>
                    <?php else: ?>
                    <div class="list-group list-group-flush" style="max-height: 380px; overflow-y:auto;">
                        <?php $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="list-group-item px-3 py-2">
                            <div class="d-flex align-items-start gap-2">
                                
                                <div class="flex-shrink-0">
                                    <?php if($log->recipient_avatar): ?>
                                    <img src="<?php echo e($log->recipient_avatar); ?>" class="rounded-circle" width="36" height="36">
                                    <?php else: ?>
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white"
                                        style="width:36px;height:36px;font-size:0.9rem;">
                                        <?php echo e(strtoupper(substr($log->recipient_username ?? '?', 0, 1))); ?>

                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-semibold small text-truncate">
                                            <?php echo e($log->recipient_name ?: $log->recipient_username ?: $log->recipient_ig_id); ?>

                                        </span>
                                        <?php if($log->recipient_username): ?>
                                        <span class="text-muted small">{{ $log->recipient_username }}</span>
                                        <?php endif; ?>
                                        <span class="badge ms-auto
                                            <?php echo e($log->status === 'sent' ? 'bg-success' : ($log->status === 'failed' ? 'bg-danger' : 'bg-secondary')); ?>">
                                            <?php echo e($log->status === 'sent' ? 'Gönderildi' : ($log->status === 'failed' ? 'Başarısız' : 'Bekliyor')); ?>

                                        </span>
                                    </div>
                                    <div class="text-muted" style="font-size:0.7rem;">
                                        <?php echo e($log->sent_at ? $log->sent_at->diffForHumans() : $log->created_at->diffForHumans()); ?>

                                    </div>
                                    <?php if($log->error_message): ?>
                                    <div class="text-danger mt-1" style="font-size:0.7rem;">
                                        <i class="bi bi-exclamation-circle me-1"></i><?php echo e(Str::limit($log->error_message, 60)); ?>

                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-eye me-2"></i>Mesaj Önizlemesi
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="d-flex justify-content-start mb-3">
                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white me-2 flex-shrink-0"
                        style="width:38px;height:38px;">A</div>
                    <div class="px-3 py-2 rounded-3 text-white small"
                        style="background:#0095f6; max-width:80%; white-space:pre-wrap; line-height:1.5;"
                        id="previewText">
                        Yükleniyor...
                    </div>
                </div>
                <div class="text-center text-muted small mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Bu mesaj <strong>Ahmet</strong> (@ahmet_demo) isimli örnek bir takipçiye göre oluşturulmuştur.
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tooltip'leri aktifleştir
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el);
    });

    // Toggle switch (header'daki büyük switch)
    const dmToggle = document.getElementById('dmToggle');
    if (dmToggle) {
        dmToggle.addEventListener('change', function () {
            fetch('<?php echo e(route("welcome-dm.toggle")); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                    dmToggle.checked = !dmToggle.checked;
                    return;
                }
                // Form içindeki switch'i de güncelle
                const formSwitch = document.getElementById('isActiveForm');
                if (formSwitch) formSwitch.checked = data.is_active;

                // Toast benzeri bildirim
                showToast(data.message, data.is_active ? 'success' : 'warning');
            })
            .catch(() => { dmToggle.checked = !dmToggle.checked; });
        });
    }

    // Değişken ekle butonları
    document.querySelectorAll('.insert-var').forEach(btn => {
        btn.addEventListener('click', function () {
            const textarea = document.getElementById('messageTemplate');
            const varText  = this.dataset.var;
            const start    = textarea.selectionStart;
            const end      = textarea.selectionEnd;
            textarea.value = textarea.value.substring(0, start) + varText + textarea.value.substring(end);
            textarea.focus();
            textarea.setSelectionRange(start + varText.length, start + varText.length);
        });
    });

    // Önizle butonu
    const previewBtn = document.getElementById('previewBtn');
    if (previewBtn) {
        previewBtn.addEventListener('click', function () {
            const template = document.getElementById('messageTemplate').value.trim();
            if (!template) {
                alert('Lütfen önce bir mesaj şablonu yazın.');
                return;
            }

            fetch('<?php echo e(route("welcome-dm.preview")); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ template }),
            })
            .then(r => r.json())
            .then(data => {
                document.getElementById('previewText').textContent = data.preview;
                new bootstrap.Modal(document.getElementById('previewModal')).show();
            });
        });
    }

    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed shadow`;
        toast.style.cssText = 'bottom:20px;right:20px;z-index:9999;min-width:280px;transition:opacity .4s';
        toast.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>${message}`;
        document.body.appendChild(toast);
        setTimeout(() => { toast.style.opacity = '0'; setTimeout(() => toast.remove(), 400); }, 3000);
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/welcome-dm/index.blade.php ENDPATH**/ ?>
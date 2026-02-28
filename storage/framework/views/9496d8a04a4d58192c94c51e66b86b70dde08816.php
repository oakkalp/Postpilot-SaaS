

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-magic me-2 text-warning"></i>Gelişmiş Görsel Düzenleme (Img2Img)</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sihirli Düzenleyici</h6>
                </div>
                <div class="card-body">
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e(session('error')); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('posts.store_advanced')); ?>" enctype="multipart/form-data" id="magicEditForm">
                        <?php echo csrf_field(); ?>

                        
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="use_reference_subject" id="use_reference_subject" value="1" <?php echo e(old('use_reference_subject') ? 'checked' : ''); ?>>
                                <label class="form-check-label font-weight-bold" for="use_reference_subject">
                                    <i class="fas fa-paw me-1 text-info"></i> Referans özne modu
                                </label>
                            </div>
                            <div class="form-text text-muted" id="ref_subject_help">
                                Görseldeki özneyi (köpek, kişi, nesne) incele; aynı özneyi sadece senaryo/prompt’a göre yeni sahnede oluştur (sadece arka plan değiştirmek değil).
                            </div>
                        </div>

                        
                        <div class="mb-4">
                            <label for="image" class="form-label font-weight-bold">Kaynak Görsel(ler) Yükle</label>
                            <input class="form-control form-control-lg" type="file" id="image" name="images[]" required accept="image/*" multiple>
                            <div class="form-text text-muted" id="image_help">
                                <i class="fas fa-images me-1"></i> Düzenlemek istediğiniz bir veya daha fazla fotoğraf yükleyin (Toplu işlem desteklenir)
                            </div>
                            <div class="form-text text-muted d-none" id="image_help_single">
                                <i class="fas fa-image me-1"></i> Referans özne modunda tek görsel yükleyin (öznenin yer aldığı fotoğraf).
                            </div>
                        </div>

                        
                        <div id="image-preview-container" class="row mb-3 d-none">
                        </div>

                        
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label for="prompt" class="form-label font-weight-bold mb-0"><span id="prompt_label">Düzenleme Talimatı (Prompt)</span></label>
                                <button type="button" class="btn btn-sm"
                                        style="font-size:.72rem;padding:3px 10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                                        onclick="showEnhanceModal(document.getElementById('prompt'), 'prompt')"
                                        title="Prompt'u AI ile detaylandır">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> AI ile Güçlendir
                                </button>
                            </div>
                            <textarea class="form-control form-control-lg" id="prompt" name="prompt" rows="3" required placeholder="Örn: Arka planı gün batımında bir sahile çevir, Siberpunk şehrine dönüştür"><?php echo e(old('prompt')); ?></textarea>
                            <div class="form-text mt-1" id="prompt_help">Net yazın: &quot;Arka planı kaldır&quot; → konu beyaz stüdyo arka planında çıkar. Yeni arka plan için: &quot;Arka planı kaldır, sahile koy&quot; gibi tek cümle kullanın.</div>
                            <div class="form-text mt-1 d-none" id="prompt_help_ref">Senaryoyu <strong>Türkçe</strong> yazın: özneyi nasıl bir sahnede görmek istiyorsunuz? (örn. koşarken, astronot gibi, gün batımında sahilde). Gönderince otomatik İngilizceye çevrilir. Aşağıdaki hızlı seçenekler İngilizce gönderir.</div>
                            
                            <div class="mt-2 d-none" id="scenario_presets">
                                <span class="me-1 small text-muted">Hızlı senaryo:</span>
                                <?php $__currentLoopData = [
                                    'Koşarken / hareket halinde' => 'running or moving dynamically, action shot',
                                    'Yatarken / dinlenirken' => 'lying down or resting in a cozy environment',
                                    'Oynarken, farklı açıdan' => 'playing or in a playful moment, different angle',
                                    'Yakın plan (portre)' => 'close-up portrait style, shallow depth of field',
                                    'Doğada / dış mekân' => 'in nature or outdoors, different lighting',
                                    'Park, sahil, bahçe' => 'in a park, beach or garden, wide shot',
                                    'Alışılmadık / alçak açı' => 'from a low or unusual angle, creative perspective',
                                    'Golden hour / gün batımı' => 'in warm golden hour or sunset scene',
                                    'Doğal, spontan an' => 'candid moment, natural and spontaneous',
                                    'Minimal / stüdyo' => 'in a minimalist or studio-style setting, clean background',
                                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1 scenario-preset" data-value="<?php echo e($value); ?>" title="<?php echo e($label); ?>"><?php echo e($label); ?></button>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        
                        <input type="hidden" name="provider" value="auto">

                        
                        <div class="mb-4">
                            <label class="form-label font-weight-bold">Gönderi Türü</label>
                            <div class="d-flex gap-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="post_type" id="type_post" value="post" checked>
                                    <label class="form-check-label" for="type_post">
                                        <i class="fas fa-th me-1"></i>Gönderi (Feed)
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="post_type" id="type_story" value="story">
                                    <label class="form-check-label" for="type_story">
                                        <i class="fas fa-circle me-1"></i>Hikaye
                                    </label>
                                </div>
                            </div>
                        </div>

                        
                        <div class="mb-4">
                            <label class="form-label font-weight-bold">İşlem Sonrası</label>
                            <select class="form-select" name="publish_mode" id="publish_mode_select">
                                <option value="draft">Taslak Olarak Kaydet (önce incele)</option>
                                <option value="now">Yayınlamak İçin İşaretle</option>
                                <option value="schedule">Zamanla</option>
                            </select>
                        </div>

                        
                        <div class="mb-4 d-none" id="schedule_date_wrapper">
                            <label class="form-label font-weight-bold">Yayınlanma Tarihi ve Saati</label>
                            <input type="datetime-local" class="form-control" name="scheduled_date" min="<?php echo e(now()->addMinutes(5)->format('Y-m-d\TH:i')); ?>">
                        </div>

                        
                        <?php if(auth()->user()->logo_path): ?>
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="apply_logo" name="apply_logo" value="1" checked>
                                <label class="form-check-label font-weight-bold" for="apply_logo">
                                    <i class="fas fa-stamp me-1 text-primary"></i>Görsellere İşletme Logosu Ekle
                                </label>
                            </div>
                            <div class="mt-2">
                                <img src="<?php echo e(asset('storage/' . auth()->user()->logo_path)); ?>" alt="Logo" style="height: 40px; border-radius: 4px; border: 1px solid #ddd; padding: 4px;">
                                <small class="text-muted ms-2">Logo sağ alt köşeye yerleştirilecek</small>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mb-4">
                            <div class="alert alert-light border py-2">
                                <i class="fas fa-info-circle text-info me-1"></i>
                                İşletme logosu yüklenmemiş.
                                <a href="<?php echo e(route('user.settings')); ?>" class="alert-link">Ayarlardan logo yükleyin</a>
                            </div>
                        </div>
                        <?php endif; ?>

                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg" id="magicBtn">
                                <span id="magicBtnText"><i class="fas fa-magic me-2"></i>Sihirli Düzenle</span>
                                <span id="magicSpinner" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    İşleniyor...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Zamanlama tarih seçicisini göster/gizle
    document.getElementById('publish_mode_select').addEventListener('change', function() {
        const wrapper = document.getElementById('schedule_date_wrapper');
        wrapper.classList.toggle('d-none', this.value !== 'schedule');
    });

    // Referans özne modu: etiket, yardım metni ve senaryo preset'leri göster/gizle
    function toggleReferenceSubjectMode() {
        const on = document.getElementById('use_reference_subject').checked;
        document.getElementById('prompt_label').textContent = on ? 'Senaryo (özne aynı kalacak)' : 'Düzenleme Talimatı (Prompt)';
        document.getElementById('prompt').placeholder = on ? 'Örn: koşarken, astronot gibi, golden hour, minimal stüdyo, farklı açılardan' : 'Örn: Arka planı gün batımında bir sahile çevir, Siberpunk şehrine dönüştür';
        document.getElementById('prompt_help').classList.toggle('d-none', on);
        document.getElementById('prompt_help_ref').classList.toggle('d-none', !on);
        document.getElementById('scenario_presets').classList.toggle('d-none', !on);
        document.getElementById('image_help').classList.toggle('d-none', on);
        document.getElementById('image_help_single').classList.toggle('d-none', !on);
    }
    document.getElementById('use_reference_subject').addEventListener('change', toggleReferenceSubjectMode);
    toggleReferenceSubjectMode();

    // Senaryo preset: tıklanınca prompt alanına değeri yaz (İngilizce model için)
    document.querySelectorAll('.scenario-preset').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('prompt').value = this.dataset.value;
        });
    });

    // Dosya seçilince önizleme göster
    document.getElementById('image').addEventListener('change', function() {
        const container = document.getElementById('image-preview-container');
        container.innerHTML = '';
        container.classList.remove('d-none');
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const col = document.createElement('div');
                col.className = 'col-4 mb-2';
                col.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded shadow-sm" style="height: 120px; width: 100%; object-fit: cover;">`;
                container.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    });

    // Gönder butonu spinner
    document.getElementById('magicEditForm').addEventListener('submit', function() {
        document.getElementById('magicBtn').disabled = true;
        document.getElementById('magicBtnText').classList.add('d-none');
        document.getElementById('magicSpinner').classList.remove('d-none');
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/create_advanced.blade.php ENDPATH**/ ?>
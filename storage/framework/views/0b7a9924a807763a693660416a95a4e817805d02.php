<?php $__env->startSection('title', 'Video / Reels Oluştur'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-film me-2" style="color:#ef4444;"></i>Video / Reels Oluştur</h1>
        <p>Fotoğraflardan veya prompt'tan AI destekli kısa video oluşturun — Instagram Reels ve Story'ye hazır</p>
    </div>
    <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Gönderilerim
    </a>
</div>

<!-- Service Status Banner -->
<div class="alert d-flex align-items-center gap-3 mb-4"
     style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.25);border-radius:var(--radius);padding:12px 16px;">
    <i class="fa-solid fa-circle-exclamation" style="color:var(--warning);font-size:1.1rem;flex-shrink:0;"></i>
    <div style="font-size:.8rem;">
        <strong>AI Video Servisleri:</strong> RunwayML Gen-3, Pika Labs ve Kling AI desteklenmektedir.
        Kendi API anahtarınızı
        <a href="<?php echo e(route('user.settings')); ?>#ai-keys" style="color:var(--warning);">Ayarlar → AI Anahtarlarım</a>
        bölümünden ekleyebilirsiniz.
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <form id="videoForm">
            <?php echo csrf_field(); ?>

            <!-- Mod Seçimi -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-sliders me-2 text-primary"></i>Video Oluşturma Modu</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="mode-card <?php echo e(true ? 'selected' : ''); ?>" for="modePrompt" style="cursor:pointer;">
                                <input type="radio" name="mode" id="modePrompt" value="prompt" checked hidden>
                                <div class="card p-3 text-center h-100 mode-option" style="border-radius:var(--radius);border:2px solid var(--border);transition:.2s;">
                                    <i class="fa-solid fa-wand-magic-sparkles fa-2x mb-2" style="color:var(--primary);"></i>
                                    <div class="fw-bold mb-1" style="font-size:.875rem;">Sadece Prompt</div>
                                    <div class="text-secondary" style="font-size:.72rem;">Sadece metin açıklamasıyla video oluştur</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label class="mode-card" for="modeImage" style="cursor:pointer;">
                                <input type="radio" name="mode" id="modeImage" value="image" hidden>
                                <div class="card p-3 text-center h-100 mode-option" style="border-radius:var(--radius);border:2px solid var(--border);transition:.2s;">
                                    <i class="fa-solid fa-image fa-2x mb-2" style="color:#10b981;"></i>
                                    <div class="fw-bold mb-1" style="font-size:.875rem;">Fotoğraftan Video</div>
                                    <div class="text-secondary" style="font-size:.72rem;">Fotoğrafını yükle, videoya dönüştür</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <label class="mode-card" for="modeSlideshow" style="cursor:pointer;">
                                <input type="radio" name="mode" id="modeSlideshow" value="slideshow" hidden>
                                <div class="card p-3 text-center h-100 mode-option" style="border-radius:var(--radius);border:2px solid var(--border);transition:.2s;">
                                    <i class="fa-solid fa-photo-film fa-2x mb-2" style="color:#f97316;"></i>
                                    <div class="fw-bold mb-1" style="font-size:.875rem;">Slayt Gösterisi</div>
                                    <div class="text-secondary" style="font-size:.72rem;">Birden fazla foto ile video montaj</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prompt -->
            <div class="card mb-4" id="promptSection">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-pen me-2 text-primary"></i>Video Açıklaması (Prompt)</h6>
                    <button type="button" class="btn btn-sm"
                            style="font-size:.72rem;padding:3px 10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                            onclick="showEnhanceModal(document.getElementById('videoPrompt'), 'video_prompt')"
                            title="Prompt'u AI ile detaylandır ve güçlendir">
                        <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Prompt'u AI ile Güçlendir
                    </button>
                </div>
                <div class="card-body">
                    <textarea class="form-control" name="prompt" id="videoPrompt" rows="4"
                              placeholder="Örn: Güneş battıkça mor ve turuncu tonlarda bir plaj manzarası, yavaş kamera hareketi, sinematik, profesyonel reklam videosu..."
                              required style="font-size:.875rem;"></textarea>
                    <div class="mt-3">
                        <p class="mb-2 fw-semibold" style="font-size:.75rem;color:var(--text-secondary);">Hızlı Şablonlar:</p>
                        <div class="d-flex flex-wrap gap-2">
                            <?php $__currentLoopData = [
                                'Ürün tanıtım videosu, beyaz arka plan, profesyonel stüdyo çekimi',
                                'Mağaza vitrin tanıtımı, hareketli kamera, canlı renkler',
                                'Yemek fotoğrafı dönüşümü, buhar efekti, yakın çekim',
                                'Doğa manzarası, zaman atlamalı, sakin müzik',
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $template): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" class="btn btn-sm prompt-template"
                                    style="font-size:.72rem;padding:4px 10px;background:var(--primary-soft);color:var(--primary);border-radius:20px;border:none;"
                                    data-text="<?php echo e($template); ?>"><?php echo e(Str::limit($template, 35)); ?></button>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Görsel Yükleme (image / slideshow modunda göster) -->
            <div class="card mb-4 d-none" id="imageSection">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-image me-2 text-primary"></i>Kaynak Görsel(ler)</h6>
                </div>
                <div class="card-body">
                    <div class="upload-dropzone" id="videoImageDropzone"
                         style="border:2px dashed var(--border);border-radius:var(--radius);padding:2rem;text-align:center;cursor:pointer;">
                        <input type="file" id="videoImages" name="source_images[]" accept="image/*" multiple hidden>
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size:2rem;color:var(--primary);margin-bottom:10px;"></i>
                        <p class="mb-1" style="font-size:.875rem;font-weight:600;">Görselleri sürükleyin veya tıklayın</p>
                        <p class="text-secondary mb-0" style="font-size:.75rem;">Slideshow modunda birden fazla foto ekleyebilirsiniz</p>
                    </div>
                    <div id="videoImagePreviews" class="row g-2 mt-2"></div>
                </div>
            </div>

            <!-- Video Ayarları -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-gear me-2 text-primary"></i>Video Ayarları</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Süre</label>
                            <div class="d-flex align-items-center gap-2">
                                <input type="range" class="form-range flex-grow-1" name="duration" id="durationRange" min="5" max="59" value="15" step="1">
                                <span class="fw-bold" id="durationDisplay" style="min-width:40px;font-size:.875rem;">15s</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Format</label>
                            <select class="form-select" name="aspect_ratio" style="font-size:.875rem;">
                                <option value="9:16">9:16 (Reels / Story)</option>
                                <option value="1:1">1:1 (Kare Post)</option>
                                <option value="16:9">16:9 (Yatay)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">AI Servis</label>
                            <select class="form-select" name="ai_service" style="font-size:.875rem;">
                                <option value="auto">Otomatik (Sistem)</option>
                                <option value="runway">RunwayML Gen-3</option>
                                <option value="pika">Pika Labs</option>
                                <option value="kling">Kling AI</option>
                                <option value="own_key">Kendi API Anahtarım</option>
                            </select>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Yayın Hedefi</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="video_type" id="typeReel" value="reel" checked>
                                    <label class="form-check-label" for="typeReel" style="font-size:.875rem;">🎬 Reels</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="video_type" id="typeStory" value="story">
                                    <label class="form-check-label" for="typeStory" style="font-size:.875rem;">📲 Story</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.8rem;">Yayın Zamanı</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="video_timing" id="vNow" value="now" checked>
                                    <label class="form-check-label" for="vNow" style="font-size:.875rem;">Hemen</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="video_timing" id="vLater" value="schedule">
                                    <label class="form-check-label" for="vLater" style="font-size:.875rem;">Zamanla</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="videoScheduleField" class="mt-3 d-none">
                        <input type="datetime-local" class="form-control" name="scheduled_date"
                               min="<?php echo e(now()->addMinutes(10)->format('Y-m-d\TH:i')); ?>">
                    </div>
                </div>
            </div>

            <!-- Caption -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-comment me-2 text-primary"></i>Açıklama & Hashtag</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <textarea class="form-control" name="caption" rows="3" placeholder="Video için açıklama (isteğe bağlı, AI otomatik oluşturabilir)"></textarea>
                    </div>
                    <textarea class="form-control" name="hashtags" rows="2" placeholder="#reels #video #keşfet"></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-gradient w-100 py-3" id="videoSubmitBtn">
                <i class="fa-solid fa-film me-2"></i> Video Oluştur
            </button>
        </form>
    </div>

    <div class="col-xl-4">
        <!-- Preview Panel -->
        <div class="card sticky-top" style="top:20px;">
            <div class="card-header">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-mobile-screen me-2" style="color:var(--primary);"></i>Video Önizleme</h6>
            </div>
            <div class="card-body text-center p-3">
                <div style="background:#0f172a;border-radius:16px;overflow:hidden;max-width:180px;margin:0 auto;aspect-ratio:9/16;display:flex;align-items:center;justify-content:center;position:relative;" id="phonePreview">
                    <div class="text-white text-center" id="previewEmpty">
                        <i class="fa-solid fa-film fa-2x mb-2" style="opacity:.4;"></i>
                        <div style="font-size:.7rem;opacity:.5;">Video oluşturulmadı</div>
                    </div>
                    <video id="previewVideo" class="d-none" style="width:100%;height:100%;object-fit:cover;" controls muted loop></video>

                    <!-- Progress Overlay -->
                    <div id="videoProgress" class="d-none position-absolute inset-0 d-flex flex-column align-items-center justify-content-center"
                         style="background:rgba(15,23,42,.8);width:100%;height:100%;">
                        <div class="spinner-border text-primary mb-2" style="width:2rem;height:2rem;"></div>
                        <div class="text-white" style="font-size:.7rem;" id="progressText">AI işliyor...</div>
                    </div>
                </div>

                <!-- Duration Indicator -->
                <div class="mt-3 d-flex justify-content-center gap-3">
                    <div class="text-center">
                        <div class="fw-bold" style="font-size:1.2rem;color:var(--primary);" id="durationBadge">15s</div>
                        <div class="text-secondary" style="font-size:.7rem;">Süre</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold" style="font-size:1.2rem;color:#10b981;">9:16</div>
                        <div class="text-secondary" style="font-size:.7rem;">Format</div>
                    </div>
                </div>

                <!-- AI Services Info -->
                <div class="mt-3 text-start p-3 rounded" style="background:var(--body-bg);border:1px solid var(--border);">
                    <div class="fw-semibold mb-2" style="font-size:.75rem;">Desteklenen AI Servisler</div>
                    <?php $__currentLoopData = [
                        ['RunwayML Gen-3', '#e53e3e', 'Metin → Video, Görsel → Video'],
                        ['Pika Labs',      '#805ad5', 'Metin → Video, Slideshow'],
                        ['Kling AI',       '#2563eb', 'Yüksek kalite, uzun video'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $color, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width:8px;height:8px;border-radius:50%;background:<?php echo e($color); ?>;flex-shrink:0;"></div>
                        <div>
                            <div style="font-size:.72rem;font-weight:600;"><?php echo e($name); ?></div>
                            <div style="font-size:.65rem;color:var(--text-secondary);"><?php echo e($desc); ?></div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Süre slider
const durationRange   = document.getElementById('durationRange');
const durationDisplay = document.getElementById('durationDisplay');
const durationBadge   = document.getElementById('durationBadge');
durationRange.addEventListener('input', function() {
    durationDisplay.textContent = this.value + 's';
    durationBadge.textContent   = this.value + 's';
});

// Mod seçimi
document.querySelectorAll('input[name="mode"]').forEach(r => {
    r.addEventListener('change', function() {
        document.querySelectorAll('.mode-option').forEach(el => {
            el.style.borderColor = 'var(--border)';
            el.style.background  = '';
        });
        this.closest('.mode-card').querySelector('.mode-option').style.borderColor = 'var(--primary)';
        this.closest('.mode-card').querySelector('.mode-option').style.background  = 'var(--primary-soft)';

        const showImage = ['image', 'slideshow'].includes(this.value);
        document.getElementById('imageSection').classList.toggle('d-none', !showImage);
    });
});

// İlk seçimi stillendir
document.querySelector('input[name="mode"]:checked')
    ?.closest('.mode-card')
    ?.querySelector('.mode-option')
    ?.setAttribute('style', 'border-color:var(--primary);background:var(--primary-soft);border-radius:var(--radius);border:2px solid var(--primary);transition:.2s;');

// Zamanlama
document.querySelectorAll('input[name="video_timing"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('videoScheduleField').classList.toggle('d-none', r.value !== 'schedule' || !r.checked);
    });
});

// Görsel yükleme
const vDropzone = document.getElementById('videoImageDropzone');
const vInput    = document.getElementById('videoImages');
vDropzone.addEventListener('click', () => vInput.click());
vInput.addEventListener('change', function() {
    const previewsEl = document.getElementById('videoImagePreviews');
    previewsEl.innerHTML = '';
    [...this.files].slice(0, 10).forEach(f => {
        const col = document.createElement('div');
        col.className = 'col-3';
        col.innerHTML = `<div style="aspect-ratio:1/1;border-radius:6px;overflow:hidden;border:1px solid var(--border);">
            <img src="${URL.createObjectURL(f)}" style="width:100%;height:100%;object-fit:cover;"></div>`;
        previewsEl.appendChild(col);
    });
});

// Şablon butonları
document.querySelectorAll('.prompt-template').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('videoPrompt').value = this.dataset.text;
    });
});

// Form submit → simüle polling
document.getElementById('videoForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const prompt = document.getElementById('videoPrompt').value;
    if (!prompt.trim()) { showToast('Lütfen bir video açıklaması girin.', 'warning'); return; }

    const btn = document.getElementById('videoSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Video Kuyruğa Alınıyor...';

    const fd = new FormData(this);
    fd.set('_token', document.querySelector('meta[name="csrf-token"]').content);

    try {
        const resp = await fetch('<?php echo e(route("posts.video_store")); ?>', {
            method: 'POST',
            body: fd,
            headers: { 'Accept': 'application/json' }
        });
        const data = await resp.json();

        if (data.success) {
            document.getElementById('videoProgress').classList.remove('d-none');
            document.getElementById('previewEmpty').classList.add('d-none');
            showToast('Video işlemeye alındı! Hazır olduğunda bildirim alacaksınız. 🎬', 'success');
            setTimeout(() => {
                window.location.href = '<?php echo e(route("posts.index")); ?>';
            }, 2500);
        } else {
            showToast(data.message || 'Bir hata oluştu.', 'error');
        }
    } catch(err) {
        showToast('Sunucu hatası. Lütfen tekrar deneyin.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-film me-2"></i> Video Oluştur';
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/video.blade.php ENDPATH**/ ?>
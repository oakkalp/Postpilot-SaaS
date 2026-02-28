<?php $__env->startSection('title', 'Carousel Post Oluştur'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Carousel Post</h1>
        <p>Birden fazla görseli tek bir Instagram carousel gönderisi olarak paylaşın (max 10 görsel)</p>
    </div>
    <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Gönderilerim
    </a>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <form method="POST" action="<?php echo e(route('posts.carousel_store')); ?>" enctype="multipart/form-data" id="carouselForm">
            <?php echo csrf_field(); ?>

            <!-- Görsel Yükleme -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-images me-2 text-primary"></i>Görseller</h6>
                    <span class="text-secondary" style="font-size:.78rem;" id="imageCount">0 / 10 görsel</span>
                </div>
                <div class="card-body">
                    <div id="imageDropzone" class="upload-dropzone mb-3"
                         style="border:2px dashed var(--border);border-radius:var(--radius);padding:2rem;text-align:center;cursor:pointer;transition:.2s;">
                        <input type="file" id="carouselImages" name="images[]" accept="image/*" multiple hidden>
                        <div class="upload-placeholder">
                            <i class="fa-solid fa-cloud-arrow-up" style="font-size:2rem;color:var(--primary);margin-bottom:10px;"></i>
                            <p class="mb-1 fw-semibold" style="font-size:.875rem;">Görselleri sürükleyin veya tıklayın</p>
                            <p class="text-secondary mb-0" style="font-size:.75rem;">JPEG, PNG, WebP — Maksimum 10MB, 10 görsel</p>
                        </div>
                    </div>

                    <!-- Önizleme Grid -->
                    <div id="imagePreviewGrid" class="d-none">
                        <div class="row g-2" id="previewItems"></div>
                        <p class="text-secondary mt-2 mb-0" style="font-size:.75rem;">
                            <i class="fa-solid fa-grip-dots me-1"></i> Görselleri sürükleyerek sıralamayı değiştirebilirsiniz
                        </p>
                    </div>
                </div>
            </div>

            <!-- Caption & Hashtag -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0"><i class="fa-solid fa-pen me-2 text-primary"></i>Açıklama & Etiketler</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0" style="font-size:.8rem;">Açıklama (Caption)</label>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm" style="font-size:.72rem;padding:3px 8px;background:var(--primary-soft);color:var(--primary);border-radius:6px;" id="generateCaptionBtn">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> AI Oluştur
                                </button>
                                <button type="button" class="btn btn-sm" style="font-size:.72rem;padding:3px 8px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                                        onclick="showEnhanceModal(document.getElementById('captionInput'), 'caption')"
                                        title="Mevcut açıklamayı AI ile iyileştir">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> İyileştir
                                </button>
                            </div>
                        </div>
                        <textarea class="form-control" name="caption" id="captionInput" rows="4"
                                  placeholder="Carousel gönderiniz için açıklama yazın ya da AI'dan oluşturun..."></textarea>
                        <div class="d-flex justify-content-end mt-1">
                            <span class="text-secondary" style="font-size:.7rem;" id="captionCharCount">0 / 2200</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0" style="font-size:.8rem;">Hashtag'ler</label>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm" style="font-size:.72rem;padding:3px 8px;background:var(--primary-soft);color:var(--primary);border-radius:6px;" id="generateTagsBtn">
                                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> AI Oluştur
                                </button>
                                <button type="button" class="btn btn-sm" style="font-size:.72rem;padding:3px 8px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                                        onclick="showEnhanceModal(document.getElementById('hashtagInput'), 'hashtags')">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> İyileştir
                                </button>
                            </div>
                        </div>
                        <textarea class="form-control" name="hashtags" id="hashtagInput" rows="2"
                                  placeholder="#instagrampost #türkiye #keşfet"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.8rem;">Yayın Zamanı</label>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="publish_timing" id="publishNow" value="now" checked>
                                    <label class="form-check-label" for="publishNow" style="font-size:.875rem;">Hemen Paylaş</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="publish_timing" id="publishLater" value="schedule">
                                    <label class="form-check-label" for="publishLater" style="font-size:.875rem;">Zamanla</label>
                                </div>
                            </div>
                        </div>
                        <div id="scheduleFields" class="mt-2 d-none">
                            <input type="datetime-local" class="form-control" name="scheduled_date"
                                   min="<?php echo e(now()->addMinutes(10)->format('Y-m-d\TH:i')); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-gradient w-100 py-3" id="submitBtn">
                <i class="fa-solid fa-paper-plane me-2"></i> Carousel Oluştur ve Paylaş
            </button>
        </form>
    </div>

    <div class="col-xl-4">
        <!-- Instagram Carousel Preview -->
        <div class="card sticky-top" style="top:20px;">
            <div class="card-header">
                <h6 class="fw-bold mb-0"><i class="fa-brands fa-instagram me-2" style="color:var(--pink-500,#ec4899);"></i>Önizleme</h6>
            </div>
            <div class="card-body p-3">
                <div style="background:#fff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;max-width:320px;margin:0 auto;">
                    <!-- Mock Instagram Header -->
                    <div style="padding:10px 12px;display:flex;align-items:center;gap:8px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#f97316,#ec4899,#8b5cf6);flex-shrink:0;"></div>
                        <div>
                            <div style="font-size:.8rem;font-weight:700;color:#0f172a;"><?php echo e(Auth::user()->name); ?></div>
                            <div style="font-size:.7rem;color:#64748b;">şimdi</div>
                        </div>
                        <div class="ms-auto" style="color:#64748b;"><i class="fa-solid fa-ellipsis"></i></div>
                    </div>

                    <!-- Mock Images -->
                    <div style="background:#f1f5f9;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;position:relative;" id="previewImageBox">
                        <div class="text-secondary text-center" id="previewPlaceholder">
                            <i class="fa-solid fa-images" style="font-size:2rem;margin-bottom:6px;display:block;"></i>
                            <div style="font-size:.75rem;">Görsel ekleyin</div>
                        </div>
                        <img id="previewMainImage" src="" alt="" class="d-none" style="width:100%;height:100%;object-fit:cover;">
                        <div id="carouselDots" class="position-absolute bottom-0 w-100 d-flex justify-content-center gap-1 pb-2 d-none">
                        </div>
                    </div>

                    <!-- Caption Preview -->
                    <div style="padding:10px 12px;">
                        <div style="font-size:.78rem;color:#0f172a;line-height:1.4;" id="captionPreview">
                            <span style="font-weight:700;"><?php echo e(Auth::user()->name); ?></span>
                            <span class="text-secondary" id="captionPreviewText">Açıklama buraya gelecek...</span>
                        </div>
                        <div style="font-size:.72rem;color:#6366f1;margin-top:4px;" id="hashtagPreview"></div>
                    </div>
                </div>

                <!-- Info -->
                <div class="mt-3 p-3 rounded" style="background:var(--primary-soft);font-size:.72rem;color:var(--primary);">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Instagram Carousel'de 2-10 arası görsel paylaşılabilir. Her görsel kare (1:1) veya dikey (4:5) formatında olmalıdır.
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
let files = [];
const dropzone  = document.getElementById('imageDropzone');
const fileInput = document.getElementById('carouselImages');
const preview   = document.getElementById('imagePreviewGrid');
const items     = document.getElementById('previewItems');
const countEl   = document.getElementById('imageCount');

dropzone.addEventListener('click', () => fileInput.click());
dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.style.borderColor = 'var(--primary)'; });
dropzone.addEventListener('dragleave', () => { dropzone.style.borderColor = 'var(--border)'; });
dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.style.borderColor = 'var(--border)';
    addFiles([...e.dataTransfer.files]);
});
fileInput.addEventListener('change', () => addFiles([...fileInput.files]));

function addFiles(newFiles) {
    newFiles.forEach(f => {
        if (files.length >= 10) return;
        if (!f.type.startsWith('image/')) return;
        files.push(f);
    });
    renderPreviews();
}

function renderPreviews() {
    countEl.textContent = `${files.length} / 10 görsel`;
    if (files.length === 0) {
        preview.classList.add('d-none');
        return;
    }
    preview.classList.remove('d-none');
    items.innerHTML = '';

    files.forEach((f, i) => {
        const url = URL.createObjectURL(f);
        const col = document.createElement('div');
        col.className = 'col-4 position-relative';
        col.innerHTML = `
            <div style="aspect-ratio:1/1;border-radius:8px;overflow:hidden;border:2px solid var(--border);">
                <img src="${url}" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 remove-img"
                    data-idx="${i}" style="padding:2px 6px;font-size:.65rem;border-radius:4px;">
                <i class="fa-solid fa-times"></i>
            </button>
            <div class="text-center" style="font-size:.65rem;color:var(--text-secondary);margin-top:2px;">${i+1}</div>`;
        items.appendChild(col);

        // İlk görseli önizlemede göster
        if (i === 0) {
            document.getElementById('previewMainImage').src = url;
            document.getElementById('previewMainImage').classList.remove('d-none');
            document.getElementById('previewPlaceholder').classList.add('d-none');
        }
    });

    // Dots güncelle
    const dots = document.getElementById('carouselDots');
    dots.classList.remove('d-none');
    dots.innerHTML = files.map((_, i) =>
        `<div style="width:6px;height:6px;border-radius:50%;background:${i===0?'#fff':'rgba(255,255,255,.5)'}"></div>`
    ).join('');

    // Sil butonları
    items.querySelectorAll('.remove-img').forEach(btn => {
        btn.addEventListener('click', () => {
            files.splice(parseInt(btn.dataset.idx), 1);
            renderPreviews();
        });
    });

    updateFormFiles();
}

function updateFormFiles() {
    const dt = new DataTransfer();
    files.forEach(f => dt.items.add(f));
    fileInput.files = dt.files;
}

// Caption karakter sayacı
const captionInput = document.getElementById('captionInput');
captionInput.addEventListener('input', function() {
    document.getElementById('captionCharCount').textContent = `${this.value.length} / 2200`;
    document.getElementById('captionPreviewText').textContent = this.value || 'Açıklama buraya gelecek...';
});

document.getElementById('hashtagInput').addEventListener('input', function() {
    document.getElementById('hashtagPreview').textContent = this.value;
});

// Schedule toggle
document.querySelectorAll('input[name="publish_timing"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('scheduleFields').classList.toggle('d-none', r.value !== 'schedule' || !r.checked);
    });
});

// Submit validation
document.getElementById('carouselForm').addEventListener('submit', function(e) {
    if (files.length < 1) {
        e.preventDefault();
        showToast('En az 1 görsel eklemelisiniz.', 'warning');
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Yükleniyor...';
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/carousel.blade.php ENDPATH**/ ?>
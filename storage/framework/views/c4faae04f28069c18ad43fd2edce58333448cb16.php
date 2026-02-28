

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-eye me-2 text-primary"></i><?php echo e(__('Preview & Publish')); ?></h1>
        <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i><?php echo e(__('Back to Posts')); ?>

        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div id="preview-alert" class="alert d-none" role="alert"></div>

    <div class="row">
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xl-6 mb-4" id="post-card-<?php echo e($post->id); ?>">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-image me-1"></i>
                        <?php echo e(__('Image')); ?> #<?php echo e($loop->iteration); ?>

                        <span class="badge bg-<?php echo e($post->type === 'story' ? 'info' : 'primary'); ?> ms-2">
                            <?php echo e($post->type === 'story' ? __('Story') : __('Post')); ?>

                        </span>
                    </h6>
                    <span class="badge bg-<?php echo e($post->status === 'scheduled' ? 'warning' : ($post->status === 'approved' ? 'success' : 'secondary')); ?>" id="status-badge-<?php echo e($post->id); ?>">
                        <?php echo e(__($post->status)); ?>

                    </span>
                </div>
                <div class="card-body">
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <p class="small text-muted text-center mb-1"><?php echo e(__('Original')); ?></p>
                            <img src="<?php echo e(asset('storage/' . $post->original_image)); ?>" class="img-fluid rounded shadow-sm" style="height: 200px; width: 100%; object-fit: cover;" alt="Original">
                        </div>
                        <div class="col-6 position-relative">
                            <p class="small text-muted text-center mb-1">
                                Yapay Zeka ile Düzenlenmiş
                                <?php if($post->ai_task_id && $post->ai_task_status === 'pending'): ?>
                                    <span class="badge bg-warning text-dark ms-1" style="font-size:9px;">İşleniyor...</span>
                                <?php elseif($post->ai_used_fallback): ?>
                                    <span class="badge bg-danger ms-1" style="font-size:9px;" title="<?php echo e($post->ai_error); ?>">GD Fallback</span>
                                <?php elseif($post->ai_task_status === 'completed'): ?>
                                    <span class="badge bg-success ms-1" style="font-size:9px;">AI ✓</span>
                                <?php endif; ?>
                            </p>
                            <img src="<?php echo e($post->getMainImageUrl() ?? asset('storage/' . $post->ai_generated_image)); ?>"
                                 class="img-fluid rounded shadow-sm ai-edited-img"
                                 id="ai-img-<?php echo e($post->id); ?>"
                                 style="height: 200px; width: 100%; object-fit: cover;"
                                 alt="Edited"
                                 loading="lazy">
                            <?php if($post->ai_task_id && $post->ai_task_status === 'pending'): ?>
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center rounded"
                                 id="task-overlay-<?php echo e($post->id); ?>"
                                 style="background: rgba(0,0,0,0.55); border-radius: 6px;">
                                <div class="spinner-border text-warning mb-2" role="status"></div>
                                <small class="text-white fw-bold">Yapay zekayla işleniyor...</small>
                                <small class="text-white-50" style="font-size:10px">~1-3 dakika</small>
                            </div>
                            <?php endif; ?>
                            <?php if($post->ai_used_fallback && $post->ai_error): ?>
                            <div class="mt-1 p-1 rounded" style="background:rgba(220,53,69,0.12);border:1px solid rgba(220,53,69,0.3);">
                                <small class="text-danger" style="font-size:10px;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <strong>AI Hatası:</strong> <?php echo e(Str::limit($post->ai_error, 120)); ?>

                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-bold small mb-0"><?php echo e(__('Caption')); ?></label>
                            <button type="button"
                                    class="btn btn-sm ai-enhance-btn"
                                    style="font-size:.7rem;padding:3px 10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                                    onclick="showEnhanceModal(document.getElementById('caption-<?php echo e($post->id); ?>'), 'caption')"
                                    title="Grok AI veya kendi AI'ınla iyileştir">
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i>AI İyileştir
                            </button>
                        </div>
                        <textarea class="form-control form-control-sm caption-input" rows="3" id="caption-<?php echo e($post->id); ?>" placeholder="<?php echo e(__('Write your caption here...')); ?>"><?php echo e($post->caption); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-bold small mb-0"><?php echo e(__('Hashtags')); ?></label>
                            <button type="button"
                                    class="btn btn-sm ai-enhance-btn"
                                    style="font-size:.7rem;padding:3px 10px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:6px;"
                                    onclick="showEnhanceModal(document.getElementById('hashtags-<?php echo e($post->id); ?>'), 'hashtags')"
                                    title="Grok AI veya kendi AI'ınla optimize et">
                                <i class="fa-solid fa-hashtag me-1"></i>Optimize Et
                            </button>
                        </div>
                        <input type="text" class="form-control form-control-sm hashtag-input" id="hashtags-<?php echo e($post->id); ?>" value="<?php echo e($post->hashtags); ?>" placeholder="#hashtag1 #hashtag2 ...">
                    </div>

                    
                    <div class="border rounded p-3 bg-light mb-3">
                        <label class="form-label fw-bold small mb-2"><?php echo e(__('Publish Action')); ?></label>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-sm btn-outline-secondary action-btn" data-post="<?php echo e($post->id); ?>" data-action="draft">
                                <i class="fas fa-save me-1"></i><?php echo e(__('Save Draft')); ?>

                            </button>
                            <button class="btn btn-sm btn-outline-success action-btn" data-post="<?php echo e($post->id); ?>" data-action="publish">
                                <i class="fab fa-instagram me-1"></i><?php echo e(__('Publish Now')); ?>

                            </button>
                            <button class="btn btn-sm btn-outline-warning action-btn" data-post="<?php echo e($post->id); ?>" data-action="schedule" onclick="toggleScheduler(<?php echo e($post->id); ?>)">
                                <i class="fas fa-clock me-1"></i><?php echo e(__('Schedule')); ?>

                            </button>
                        </div>
                        <div class="mt-2 d-none" id="scheduler-<?php echo e($post->id); ?>">
                            <label class="form-label small"><?php echo e(__('Schedule Date & Time')); ?></label>
                            <input type="datetime-local" class="form-control form-control-sm schedule-input" id="schedule-date-<?php echo e($post->id); ?>" min="<?php echo e(now()->addMinutes(5)->format('Y-m-d\TH:i')); ?>">
                        </div>
                    </div>

                    
                    <button class="btn btn-sm w-100 ig-publish-btn mt-1"
                            data-post-id="<?php echo e($post->id); ?>"
                            data-url="<?php echo e(route('posts.publish', $post)); ?>"
                            style="background:linear-gradient(135deg,#833ab4,#fd1d1d,#fcb045);color:#fff;border:none;border-radius:8px;">
                        <i class="fab fa-instagram me-1"></i>
                        <?php if($post->type === 'reel'): ?> Reels Olarak Yayınla
                        <?php elseif($post->type === 'story'): ?> Story Olarak Yayınla
                        <?php elseif($post->post_sub_type === 'carousel'): ?> Carousel Yayınla
                        <?php else: ?> Instagram'a Yayınla <?php endif; ?>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card shadow mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="text-muted small"><?php echo e($posts->count()); ?> <?php echo e(__('image(s) ready')); ?></span>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-list me-1"></i><?php echo e(__('View All Posts')); ?>

                </a>
                <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i><?php echo e(__('Edit More Images')); ?>

                </a>
            </div>
        </div>
    </div>
    
    <!-- Publish Modal -->
    <div class="modal fade" id="publishModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Instagram'a Yayınla</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
          </div>
          <div class="modal-body">
            <div id="publishModalBody">
              <p id="publishModalMessage">Gönderi Instagram'a gönderiliyor. Lütfen bekleyin...</p>
              <div id="publishModalSpinner" class="text-center my-2">
                <div class="spinner-border text-primary" role="status"></div>
              </div>
            </div>
            <div id="publishModalResult" class="d-none">
              <p id="publishModalResultText" class="mb-0"></p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" id="publishModalClose" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
          </div>
        </div>
      </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const routes = {
        updatePreview: "<?php echo e(route('posts.update_preview', ['post' => ':id'])); ?>",
        taskStatus:    "<?php echo e(route('posts.task_status', ['post' => ':id'])); ?>"
    };

    // Poll pending MidAPI tasks every 5 seconds
    const pendingTasks = <?php echo json_encode($posts->where('ai_task_status', 'pending')->pluck('id'), 512) ?>;
    pendingTasks.forEach(postId => {
        const interval = setInterval(() => {
            const url = routes.taskStatus.replace(':id', postId);
            fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    clearInterval(interval);
                    const img = document.getElementById(`ai-img-${postId}`);
                    const overlay = document.getElementById(`task-overlay-${postId}`);
                    if (img) img.src = data.imageUrl;
                    if (overlay) overlay.remove();
                    showAlert('✨ Görsel hazır! Sayfa yenilenmeden görüntülendi.', 'success');
                } else if (data.status === 'failed') {
                    clearInterval(interval);
                    const overlay = document.getElementById(`task-overlay-${postId}`);
                    if (overlay) overlay.innerHTML = '<small class="text-danger fw-bold">❌ Görsel üretilemedi</small>';
                    showAlert('⚠️ Görsel üretilirken bir hata oluştu. AI servisleri yoğun olabilir.', 'danger');
                }
            })
            .catch(() => {}); // Silently retry
        }, 5000); // Poll every 5 seconds
    });

    function showAlert(message, type = 'success') {
        const alertBox = document.getElementById('preview-alert');
        alertBox.className = `alert alert-${type} alert-dismissible fade show`;
        alertBox.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        alertBox.classList.remove('d-none');
        setTimeout(() => alertBox.classList.add('d-none'), 4000);
    }

    function savePost(postId, action) {
        const caption = document.getElementById(`caption-${postId}`).value;
        const hashtags = document.getElementById(`hashtags-${postId}`).value;
        const scheduledDate = document.getElementById(`schedule-date-${postId}`)?.value || null;
        const url = routes.updatePreview.replace(':id', postId);

        const btn = document.querySelector(`[data-post="${postId}"][data-action="${action}"]`);
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>'; }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PATCH'
            },
            body: JSON.stringify({ _method: 'PATCH', caption, hashtags, action, scheduled_date: scheduledDate })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showAlert(`✓ Post #${postId} ${data.status}!`, 'success');
                const badge = document.getElementById(`status-badge-${postId}`);
                if (badge) {
                    badge.className = `badge bg-${data.status === 'scheduled' ? 'warning' : (data.status === 'approved' ? 'success' : 'secondary')}`;
                    badge.innerText = data.status;
                }
            } else {
                showAlert('Failed to update post.', 'danger');
            }
        })
        .catch(() => showAlert('Error saving post.', 'danger'))
        .finally(() => {
            if (btn) {
                const icons = { draft: 'fa-save', publish: 'fa-instagram fab', schedule: 'fa-clock' };
                const labels = <?php echo json_encode(['draft' => __('Save Draft'), 'publish' => __('Publish Now'), 'schedule' => __('Schedule')]) ?>;
                btn.disabled = false;
                btn.innerHTML = `<i class="${icons[action]} me-1"></i>${labels[action]}`;
            }
        });
    }

    // ── Instagram AJAX Yayınla (Modal ile) ───────────────────
    const publishModalEl = document.getElementById('publishModal');
    const publishModal = publishModalEl ? new bootstrap.Modal(publishModalEl) : null;
    document.querySelectorAll('.ig-publish-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.postId;
            const url    = this.dataset.url;
            const origHtml = this.innerHTML;

            // Show modal
            if (publishModal) {
                document.getElementById('publishModalMessage').innerText = 'Gönderi Instagram\'a gönderiliyor. Lütfen bekleyin...';
                document.getElementById('publishModalSpinner').classList.remove('d-none');
                document.getElementById('publishModalResult').classList.add('d-none');
                publishModal.show();
            } else {
                if (!confirm('Bu gönderiyi Instagram\'a yayınlamak istediğinizden emin misiniz?')) return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Yayınlanıyor...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-HTTP-Method-Override': 'PUT'
                },
                body: JSON.stringify({ _method: 'PUT' })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById(`status-badge-${postId}`);
                    if (badge) { badge.className = 'badge bg-success'; badge.innerText = 'published'; }
                    btn.innerHTML = '<i class="fab fa-instagram me-1"></i>✓ Yayınlandı';
                    btn.style.background = '#10b981';
                    if (publishModal) {
                        document.getElementById('publishModalSpinner').classList.add('d-none');
                        document.getElementById('publishModalResultText').innerText = '🎉 ' + (data.message || 'Başarıyla paylaşıldı.');
                        document.getElementById('publishModalResult').classList.remove('d-none');
                    } else {
                        showAlert('🎉 ' + data.message, 'success');
                    }
                } else {
                    const err = data.error || 'Yayınlama başarısız.';
                    if (publishModal) {
                        document.getElementById('publishModalSpinner').classList.add('d-none');
                        document.getElementById('publishModalResultText').innerText = '❌ ' + err;
                        document.getElementById('publishModalResult').classList.remove('d-none');
                    } else {
                        showAlert('❌ ' + err, 'danger');
                    }
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            })
            .catch(() => {
                if (publishModal) {
                    document.getElementById('publishModalSpinner').classList.add('d-none');
                    document.getElementById('publishModalResultText').innerText = '❌ Sunucu hatası oluştu.';
                    document.getElementById('publishModalResult').classList.remove('d-none');
                } else {
                    showAlert('❌ Sunucu hatası oluştu.', 'danger');
                }
                btn.disabled = false;
                btn.innerHTML = origHtml;
            });
        });
    });

    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const postId = this.dataset.post;
            const action = this.dataset.action;
            if (action !== 'schedule') {
                savePost(postId, action);
            }
        });
    });

    // Schedule button behavior:
    document.querySelectorAll('[data-action="schedule"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const postId = this.dataset.post;
            const schedEl = document.getElementById(`scheduler-${postId}`);
            const dateInput = document.getElementById(`schedule-date-${postId}`);

            // If scheduler hidden, toggle it open and focus the input
            if (schedEl && schedEl.classList.contains('d-none')) {
                schedEl.classList.remove('d-none');
                dateInput?.focus();
                return;
            }

            // If visible, require a date value to schedule
            if (dateInput && dateInput.value) {
                savePost(postId, 'schedule');
            } else {
                showAlert('Lütfen önce tarih ve saati seçin.', 'warning');
            }
        });
    });
});

function toggleScheduler(postId) {
    const el = document.getElementById(`scheduler-${postId}`);
    if (el) el.classList.toggle('d-none');
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/preview.blade.php ENDPATH**/ ?>
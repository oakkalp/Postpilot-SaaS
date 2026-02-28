
<?php $__env->startSection('title', 'Gönderilerim'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Gönderilerim</h1>
        <p>Tüm içeriklerinizi yönetin, zamanlayın ve paylaşın</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <div id="serverTimeInline" class="server-time-badge d-none d-md-inline-flex" style="margin-right:8px;">
            <i class="fa-regular fa-clock" style="opacity:.8;margin-right:6px;"></i>
            <span id="serverTimeValueInline"></span>
        </div>
        <a href="<?php echo e(route('posts.bulk_create')); ?>" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-layer-group me-1"></i> AI Fabrikası
        </a>
        <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-gradient btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Yeni İçerik
        </a>
    </div>
</div>



<!-- Filter Tabs -->
<style>
/* Pagination UI improvements */
.pagination { display:flex; gap:8px; justify-content:center; margin-top:1rem; }
.pagination { display:flex; gap:8px; justify-content:center; margin-top:1rem; align-items:center; }
.pagination .page-link {
  border-radius:8px;
  padding:0 10px;
  min-width:38px;
  height:38px;
  line-height:38px;
  text-align:center;
  color:var(--text);
  display:inline-flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  white-space:nowrap;
}
.pagination .page-item.active .page-link { background:linear-gradient(135deg,#833ab4,#fcb045); border-color:transparent; color:#fff; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
.pagination .page-link:hover { transform:translateY(-2px); box-shadow:0 10px 24px rgba(0,0,0,0.08); }
.pagination .page-item.disabled .page-link { opacity:0.5; transform:none; box-shadow:none; }

/* Ensure prev/next arrow buttons look consistent and don't overflow */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
  min-width:44px;
  padding:6px 8px;
}
.pagination .page-link i,
.pagination .page-link svg,
.pagination .page-link .fa {
  font-size:1rem !important;
  line-height:1;
  max-width:20px;
  max-height:20px;
  display:inline-block;
}
.d-flex.justify-content-center.mt-4 { margin-bottom: 1rem; } /* give breathing room on small screens */

/* Laravel default pagination (Tailwind markup) – single row, fixed icon size */
.posts-pagination-wrap nav { display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }
.posts-pagination-wrap nav > div:first-child { display: none; }
.posts-pagination-wrap nav > div:last-child { display: flex !important; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem; }
.posts-pagination-wrap nav .inline-flex { display: inline-flex !important; flex-wrap: nowrap; align-items: center; }
.posts-pagination-wrap nav svg { width: 1.25rem; height: 1.25rem; flex-shrink: 0; }
@media (max-width: 575px) {
  .posts-pagination-wrap nav > div:first-child { display: flex !important; justify-content: space-between; width: 100%; max-width: 320px; }
  .posts-pagination-wrap nav > div:last-child { display: none !important; }
}

/* Scheduled overlay style */
.scheduled-overlay { display:none; } /* removed duplicate overlay, use scheduled-pill instead */
.scheduled-overlay .scheduled-box { display:none; }
.badge-status.published { background:#10b981;color:#fff;padding:.25rem .5rem;border-radius:8px;font-size:.7rem; }

/* Flash highlight for updated card */
.flash-success {
  animation: flashSuccess 1.6s ease-in-out;
}
@keyframes  flashSuccess {
  0% { box-shadow: 0 0 0 0 rgba(16,185,129,0.0); }
  20% { box-shadow: 0 10px 30px -10px rgba(16,185,129,0.18); }
  100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.0); }
}

/* Modernized badges and scheduled pill */
.status-pill {
  display:inline-block;
  padding:.28rem .6rem;
  border-radius:999px;
  font-size:.72rem;
  font-weight:700;
  color:#fff;
  box-shadow:0 6px 18px rgba(0,0,0,0.06);
}
.status-pill.status-draft { background:#6b7280; }     /* Taslak - gray */
.status-pill.status-scheduled { background:#f59e0b; color:#fff; text-align:center; } /* Zamanlanmış - amber */
.status-pill.status-posted,
.status-pill.status-published { background:#10b981; color:#fff; }    /* Paylaşıldı - green */

.type-pill {
  display:inline-block;
  padding:4px 10px;
  border-radius:10px;
  font-size:.68rem;
  color:var(--text);
  background:rgba(0,0,0,0.05);
  margin-top:6px;
}

.type-pill.post { background: linear-gradient(135deg,#3b82f6,#60a5fa); color:#fff; }
.type-pill.story { background: linear-gradient(135deg,#ef4444,#fb7185); color:#fff; }
.type-pill.reel { background: linear-gradient(135deg,#f472b6,#f9a8d4); color:#fff; }

.status-pill .status-date {
  display:block;
  font-size:.72rem;
  color:var(--text-secondary);
  margin-top:4px;
  line-height:1.1;
}

@media (max-width:576px){
  .scheduled-pill { top:8px; right:8px; min-width:120px; padding:6px 8px; font-size:.72rem; }
  .type-pill { font-size:.64rem; padding:3px 8px; }
}

/* server time badge (positioned inside page-header) */
.page-header { position: relative; }
.server-time-badge {
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size: .82rem;
  color: var(--text-primary);
  background: rgba(255,255,255,0.92);
  padding:6px 10px;
  border-radius:8px;
  box-shadow:0 6px 18px rgba(0,0,0,0.12);
}

@media (prefers-color-scheme: dark), [data-theme="dark"] {
  .server-time-badge { background: rgba(30,41,59,0.92); color: #e6eef8; border: 1px solid rgba(255,255,255,0.04); }
}
</style>

<div class="card mb-4">
    <div class="card-body py-2 px-3">
        <div class="d-flex align-items-center gap-1 flex-wrap">
            <?php
                $currentStatus = request('status', 'all');
                $counts = [
                    'all'       => $posts->total(),
                    'draft'     => Auth::user()->posts()->where('status','draft')->count(),
                    'scheduled' => Auth::user()->posts()->where('status','scheduled')->count(),
                    'posted'    => Auth::user()->posts()->where('status','posted')->count(),
                ];
            ?>
            <?php $__currentLoopData = ['all' => 'Tümü', 'draft' => 'Taslak', 'scheduled' => 'Zamanlanmış', 'posted' => 'Paylaşıldı']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(request()->fullUrlWithQuery(['status' => $val])); ?>"
               class="btn btn-sm <?php echo e($currentStatus === $val ? 'btn-primary' : 'btn-outline-secondary'); ?>"
               style="font-size:.78rem;">
                <?php echo e($label); ?>

                <span class="badge <?php echo e($currentStatus === $val ? 'bg-white text-primary' : 'bg-secondary'); ?> ms-1"
                      style="font-size:.65rem;"><?php echo e($counts[$val]); ?></span>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<!-- Type filter row -->
<?php $currentType = request('type', 'all'); ?>
<div class="mb-3">
    <div class="d-flex gap-2">
        <?php $__currentLoopData = ['all' => 'Tümü', 'post' => 'Gönderi', 'story' => 'Hikaye', 'reel' => 'Reel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tKey => $tLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(request()->fullUrlWithQuery(['type' => $tKey])); ?>"
               class="btn btn-sm <?php echo e($currentType === $tKey ? 'btn-outline-primary' : 'btn-outline-secondary'); ?>"
               style="font-size:.78rem;">
                <?php echo e($tLabel); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php if($posts->isEmpty()): ?>
<div class="card">
    <div class="card-body text-center py-5">
        <div style="font-size:3rem;margin-bottom:12px;">📭</div>
        <h5 class="fw-bold mb-2">Henüz gönderi yok</h5>
        <p class="text-secondary mb-4" style="font-size:.875rem;">AI ile ilk içeriğinizi oluşturun!</p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-gradient">
                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Fotoğraf Düzenle
            </a>
            <a href="<?php echo e(route('posts.bulk_create')); ?>" class="btn btn-outline-primary">
                <i class="fa-solid fa-layer-group me-1"></i> AI Fabrikası
            </a>
        </div>
    </div>
</div>
<?php else: ?>

<!-- Posts Grid -->
<div class="row g-3">
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-xl-3 col-md-4 col-sm-6">
        <div class="card h-100 post-card" style="overflow:hidden;">

            <!-- Görsel -->
            <div class="position-relative" style="height:200px;overflow:hidden;background:#f1f5f9;">
                <?php if($post->isCarousel()): ?>
                    <div class="d-flex h-100">
                        <?php $__currentLoopData = array_slice($post->carousel_images ?? [], 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img src="<?php echo e(asset('storage/' . $img)); ?>" alt=""
                             style="flex:1;object-fit:cover;border-right:2px solid #fff;">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="position-absolute top-0 start-0 m-2">
                        <span class="badge bg-dark bg-opacity-75" style="font-size:.65rem;">
                            <i class="fa-solid fa-clone me-1"></i><?php echo e(count($post->carousel_images ?? [])); ?>

                        </span>
                    </div>
                <?php elseif($post->video_path && $post->video_task_status === 'success'): ?>
                    <video src="<?php echo e(asset('storage/' . $post->video_path)); ?>"
                           class="w-100 h-100" style="object-fit:cover;" muted></video>
                    <div class="position-absolute top-0 start-0 m-2">
                        <span class="badge bg-danger bg-opacity-75" style="font-size:.65rem;">
                            <i class="fa-solid fa-film me-1"></i>Video
                        </span>
                    </div>
                <?php else: ?>
                    <?php $imgUrl = $post->getMainImageUrl(); ?>
                    <?php if($imgUrl): ?>
                        <img src="<?php echo e($imgUrl); ?>" alt="" class="w-100 h-100" style="object-fit:cover;">
                    <?php else: ?>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-light">
                            <i class="fa-solid fa-image fa-2x text-secondary"></i>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Status + Type badges -->
                <div class="position-absolute top-0 end-0 m-2 d-flex flex-column gap-1 align-items-end" style="z-index:50;">
                    <?php
                        // normalize various possible status values to Turkish labels
                        $statusLabels = [
                            'draft'     => 'Taslak',
                            'scheduled' => 'Zamanlanmış',
                            'posted'    => 'Paylaşıldı',
                            'published' => 'Paylaşıldı',
                        ];
                        $statusKey = strtolower($post->status ?? '');
                        $statusLabel = $statusLabels[$statusKey] ?? ucfirst($statusKey ?: $post->status);

                        $typeLabels = ['post' => 'Gönderi', 'story' => 'Hikaye', 'reel' => 'Reel'];
                        $typeLabel = $typeLabels[strtolower($post->type ?? '')] ?? ucfirst($post->type ?? '');

                        $monthsShort = [1=>'Oca.',2=>'Şub.',3=>'Mar.',4=>'Nis.',5=>'May.',6=>'Haz.',7=>'Tem.',8=>'Ağu.',9=>'Eyl.',10=>'Eki.',11=>'Kas.',12=>'Ara.'];
                        if($post->scheduled_date) {
                            $sd = $post->scheduled_date->timezone(config('app.timezone'));
                            $m = (int)$sd->format('n');
                            $monthShort = $monthsShort[$m] ?? $sd->format('M');
                            $scheduledLabel = $sd->format('d') . ' ' . $monthShort . ' ' . $sd->format('Y H:i');
                        }
                    ?>

                        <span class="status-pill status-<?php echo e($post->status); ?>"><?php echo e($statusLabel); ?></span>

                    <span class="type-pill <?php echo e(strtolower($post->type ?? '')); ?>"><?php echo e($typeLabel); ?></span>
                </div>

                
                

                <?php if($post->ai_task_status === 'pending' || $post->ai_task_status === 'processing'): ?>
                <div class="position-absolute inset-0 d-flex align-items-center justify-content-center"
                     style="background:rgba(15,23,42,.6);width:100%;height:100%;">
                    <div class="text-center text-white">
                        <div class="spinner-border spinner-border-sm mb-1"></div>
                        <div style="font-size:.7rem;">AI İşliyor...</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Card Body -->
            <div class="card-body p-3">
                

                <p class="mb-0 text-secondary" style="font-size:.78rem;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    <?php echo e($post->caption ?: 'Henüz açıklama yok'); ?>

                </p>

                <div class="text-secondary mt-2" style="font-size:.7rem;"><?php echo e($post->created_at->diffForHumans()); ?></div>
            </div>

            <!-- Actions -->
                <div class="card-footer p-2 d-flex gap-2 justify-content-between align-items-center" style="background:var(--body-bg);">
                <div class="d-flex align-items-center gap-2">
                    <?php if($post->status === 'scheduled' && isset($scheduledLabel)): ?>
                        <span class="status-pill status-scheduled"><?php echo e($scheduledLabel); ?></span>
                    <?php else: ?>
                        <span class="status-pill status-<?php echo e($post->status); ?>"><?php echo e($statusLabel); ?></span>
                    <?php endif; ?>
                    <span class="type-pill"><?php echo e($typeLabel); ?></span>
                </div>

                <div class="d-flex gap-1">
                    <a href="#" data-url="<?php echo e(route('posts.show', $post)); ?>" data-post-id="<?php echo e($post->id); ?>" class="btn btn-sm btn-outline-secondary view-post-btn" style="padding:6px 10px;font-size:.78rem;" title="Görüntüle">
                        <i class="fa-solid fa-eye"></i>
                    </a>

                    <?php if(in_array($post->status, ['draft', 'approved'])): ?>
                    <button type="button" class="btn btn-sm btn-outline-warning schedule-btn" style="padding:6px 10px;font-size:.78rem;"
                            title="Zamanla"
                            data-post-id="<?php echo e($post->id); ?>"
                            data-scheduled="<?php echo e($post->scheduled_date ? $post->scheduled_date->format('Y-m-d\TH:i') : ''); ?>">
                        <i class="fa-solid fa-clock"></i>
                    </button>
                    <?php endif; ?>

                    <?php if(in_array($post->status, ['draft', 'approved', 'scheduled'])): ?>
                    <button type="button"
                            class="btn btn-sm btn-success ig-publish-btn"
                            style="padding:6px 10px;font-size:.78rem;"
                            title="Instagram'da Paylaş"
                            data-url="<?php echo e(route('posts.publish', $post)); ?>"
                            data-post-id="<?php echo e($post->id); ?>">
                        <i class="fa-brands fa-instagram"></i>
                    </button>
                    <?php endif; ?>

                    <button type="button" class="btn btn-sm btn-outline-danger delete-post-btn" style="padding:6px 10px;font-size:.78rem;"
                            data-post-id="<?php echo e($post->id); ?>"
                            data-confirm="Bu gönderiyi silmek istediğinize emin misiniz?"
                            data-confirm-title="Gönderiyi Sil"
                            data-confirm-type="danger"
                            title="Sil">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="d-flex justify-content-center mt-4 posts-pagination-wrap">
    <?php echo e($posts->links()); ?>

</div>
<?php endif; ?>

<!-- Zamanlama Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h5 class="modal-title fw-bold" style="font-size:1rem;">
                    <i class="fa-solid fa-clock me-2 text-warning"></i>Gönderiyi Zamanla
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-secondary mb-4" style="font-size:.875rem;">
                    Belirlediğiniz tarih ve saatte gönderi otomatik olarak Instagram'da paylaşılacak.
                </p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.8rem;">Tarih ve Saat</label>
                    <input type="datetime-local" class="form-control" id="scheduleDateInput"
                           min="<?php echo e(now()->addMinutes(10)->format('Y-m-d\TH:i')); ?>">
                    <div class="form-text" style="font-size:.72rem;">Şu anki saat: <span id="scheduleCurrentTime"></span></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="font-size:.8rem;">Gönderi Tipi</label>
                    <select class="form-select" id="scheduleTypeInput" style="font-size:.875rem;">
                        <option value="post">📸 Instagram Post</option>
                        <option value="story">📲 Instagram Story</option>
                        <option value="reel">🎬 Reels</option>
                    </select>
                </div>
                <div class="p-3 rounded" style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.2);font-size:.78rem;color:var(--text-secondary);">
                    <i class="fa-solid fa-circle-info me-1 text-warning"></i>
                    Zamanlanmış gönderiler için sunucunuzda Cron Job çalışıyor olmalıdır.
                    <a href="#" style="color:var(--warning);">Kurulum rehberi →</a>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                <button type="button" class="btn btn-warning" id="saveScheduleBtn">
                    <i class="fa-solid fa-clock me-1"></i> Zamanla
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Post Detail Modal (editable) -->
<div class="modal fade" id="postDetailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:var(--radius);border:1px solid var(--border);">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Gönderi Detayı</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="postDetailModalBody" style="min-height:180px;">
        <div class="text-center py-4">Yükleniyor...</div>
      </div>
      <div class="modal-footer" id="postDetailModalFooter" style="border-top:1px solid var(--border);">
        <div class="flex-grow-1 text-start" id="postDetailStatusBox"></div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kapat</button>
          <button type="button" class="btn btn-danger d-none" id="postDetailRescheduleBtn">Tekrar Zamanla</button>
          <button type="button" class="btn btn-success" id="postDetailPublishBtn">Instagram'da Paylaş</button>
          <button type="button" class="btn btn-primary" id="postDetailSaveBtn">Değişiklikleri Kaydet</button>
        </div>
      </div>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Flag: whether current user is admin (server-side)
window.IS_ADMIN = <?php echo json_encode(auth()->check() && auth()->user()->role === 'admin', 15, 512) ?>;

let currentPostId = null;

// Schedule butonları
document.querySelectorAll('.schedule-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        currentPostId = this.dataset.postId;
        const scheduled = this.dataset.scheduled;
        document.getElementById('scheduleDateInput').value = scheduled || '';
        const _bs = window.bootstrap || bootstrap; new _bs.Modal(document.getElementById('scheduleModal')).show();
    });
});

// Zamanlama kaydet
document.getElementById('saveScheduleBtn').addEventListener('click', function() {
    const date  = document.getElementById('scheduleDateInput').value;
    const type  = document.getElementById('scheduleTypeInput').value;
    if (!date) { showToast('Lütfen bir tarih seçin.', 'warning'); return; }
    if (!currentPostId) return;

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Kaydediliyor...';

    // send datetime-local value as-is (no timezone conversion) — backend will interpret it as app timezone
    const scheduledLocal = date;

    fetch('/posts/' + currentPostId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-HTTP-Method-Override': 'PUT'
        },
        body: JSON.stringify({ scheduled_date: scheduledLocal, type: type, status: 'scheduled', _schedule: true })
    })
    .then(r => r.json())
    .then(data => {
        (window.bootstrap || bootstrap).Modal.getInstance(document.getElementById('scheduleModal'))?.hide();
        showToast('Gönderi başarıyla zamanlandı! 🕐', 'success');
        setTimeout(() => location.reload(), 1200);
    })
    .catch(() => { showToast('Bir hata oluştu.', 'error'); })
    .finally(() => {
        this.disabled = false;
        this.innerHTML = '<i class="fa-solid fa-clock me-1"></i> Zamanla';
    });
});

// Delete butonları
document.querySelectorAll('.delete-post-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.postId;
        showConfirm(
            'Gönderiyi Sil',
            'Bu gönderiyi kalıcı olarak silmek istediğinize emin misiniz?',
            () => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/posts/' + postId;
                form.innerHTML = '<input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="_method" value="DELETE">';
                document.body.appendChild(form);
                form.submit();
            },
            'danger'
        );
    });
});

// Instagram publish (AJAX with modal)
const publishModalEl = document.getElementById('publishModal');
const publishModal = publishModalEl ? new bootstrap.Modal(publishModalEl) : null;
document.querySelectorAll('.ig-publish-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const postId = this.dataset.postId;
        const url = this.dataset.url;
        const origHtml = this.innerHTML;

        if (publishModal) {
            document.getElementById('publishModalMessage').innerText = "Medyanız paylaşılıyor. Lütfen bekleyin...";
            document.getElementById('publishModalSpinner').classList.remove('d-none');
            document.getElementById('publishModalResult').classList.add('d-none');
            publishModal.show();
        }

        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Yayınlanıyor...';

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            body: JSON.stringify({ _method: 'PUT' })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (publishModal) {
                    document.getElementById('publishModalSpinner').classList.add('d-none');
                    document.getElementById('publishModalResultText').innerText = '🎉 ' + (data.message || 'Başarıyla paylaşıldı.');
                    document.getElementById('publishModalResult').classList.remove('d-none');
                } else {
                    showToast('🎉 ' + (data.message || 'Başarıyla paylaşıldı.'), 'success');
                }

                const cardEl = this.closest('.post-card') || document.getElementById('post-card-' + postId);
                if (cardEl) {
                    const badge = cardEl.querySelector('.status-pill');
                    if (badge) {
                        badge.className = 'status-pill status-posted';
                        badge.innerText = 'Paylaşıldı';
                    }
                }

                setTimeout(() => {
                    if (publishModal) publishModal.hide();
                    this.disabled = false;
                    this.innerHTML = origHtml;
                }, 1200);
            } else {
                const err = data.error || 'Yayınlama başarısız.';
                if (publishModal) {
                    document.getElementById('publishModalSpinner').classList.add('d-none');
                    document.getElementById('publishModalResultText').innerText = '❌ ' + err;
                    document.getElementById('publishModalResult').classList.remove('d-none');
                } else {
                    showToast('❌ ' + err, 'danger');
                }
                this.disabled = false;
                this.innerHTML = origHtml;
            }
        })
        .catch(() => {
            if (publishModal) {
                document.getElementById('publishModalSpinner').classList.add('d-none');
                document.getElementById('publishModalResultText').innerText = '❌ Sunucu hatası oluştu.';
                document.getElementById('publishModalResult').classList.remove('d-none');
            } else {
                showToast('❌ Sunucu hatası oluştu.', 'danger');
            }
            this.disabled = false;
            this.innerHTML = origHtml;
        });
    });
});
</script>

<script>
// View post in modal, editable (caption, hashtags, schedule) and allow re-schedule / re-publish for failed posts
document.querySelectorAll('.view-post-btn').forEach(btn => {
  btn.addEventListener('click', async function(e) {
    e.preventDefault();
    const url = this.dataset.url;
    const postId = this.dataset.postId;
    const modalEl = document.getElementById('postDetailModal');
    const modalBody = document.getElementById('postDetailModalBody');
    const statusBox = document.getElementById('postDetailStatusBox');
    const saveBtn = document.getElementById('postDetailSaveBtn');
    const publishBtn = document.getElementById('postDetailPublishBtn');
    const reschedBtn = document.getElementById('postDetailRescheduleBtn');

    modalBody.innerHTML = '<div class="text-center py-4">Yükleniyor...</div>';
    statusBox.innerHTML = '';
    saveBtn.disabled = true; publishBtn.disabled = true; reschedBtn.classList.add('d-none');
    const bsModal = new bootstrap.Modal(modalEl);
    bsModal.show();

    try {
      const apiUrl = (window.IS_ADMIN ? `/debug/post/${postId}?token=PP_DEBUG_2026` : `/posts/${postId}/json`);
      let data = null;

      // Try primary JSON API (requires auth). If it fails, fallback to debug endpoint with token.
      try {
        const resp = await fetch(apiUrl, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest','Accept':'application/json' } });
        if (resp.ok) {
          const contentType = resp.headers.get('content-type') || '';
          if (contentType.indexOf('application/json') !== -1) {
            data = await resp.json();
          } else {
            console.warn('posts json returned non-json content, will fallback to debug endpoint');
          }
        } else {
          console.warn('posts json returned status', resp.status, 'falling back to debug endpoint');
        }
      } catch (e) {
        console.warn('posts json fetch failed', e, 'falling back to debug endpoint');
      }

      if (!data) {
        // Fallback: debug endpoint (token protected). Only use when primary fails.
        try {
          const dbg = await fetch(`/debug/post/${postId}?token=PP_DEBUG_2026`, { headers: { 'Accept':'application/json' } });
          if (dbg.ok) data = await dbg.json();
        } catch (e) {
          console.error('debug endpoint fetch failed', e);
        }
      }

      if (!data) {
        modalBody.innerHTML = '<div class="text-danger">Detaylar yüklenemedi. (API hatası)</div>';
        return;
      }

      const captionText = data.caption || '';
      const tagsText = data.hashtags || '';
      const scheduledIso = data.scheduled_date_local || data.scheduled_date_server || '';
      const statusBadge = data.status || '';
      const imageHtml = data.imageUrl ? `<img src="${data.imageUrl}" class="img-fluid mb-2 rounded" />` : '';

      modalBody.innerHTML = `
        <div class="row g-3">
          <div class="col-md-4">
            <div id="postDetailMedia" class="mb-2">${imageHtml}</div>
            <div class="mt-2">
              <small class="text-muted">Post tipi: ${data.post_sub_type || data.type || ''}</small>
            </div>
          </div>
          <div class="col-md-8">
            <div class="mb-2">
              <label class="form-label">Açıklama</label>
              <textarea id="postDetailCaption" class="form-control" rows="4">${captionText}</textarea>
            </div>
            <div class="mb-2">
              <label class="form-label">Hashtag / Etiketler</label>
              <input id="postDetailTags" class="form-control" value="${tagsText}" />
            </div>
            <div class="mb-2">
              <label class="form-label">Zamanlama</label>
              <input id="postDetailSchedule" type="datetime-local" class="form-control" value="${scheduledIso ? scheduledIso.replace(' ','T').slice(0,16) : ''}" />
              <div class="form-text mt-1">Sunucu saati: <span id="postDetailServerNow"></span></div>
            </div>
            <div id="postDetailAlertPlaceholder"></div>
          </div>
        </div>
      `;
      // Ensure fields populated (avoid template/html injection issues)
      const capEl = document.getElementById('postDetailCaption');
      if (capEl) capEl.value = captionText;
      const tagsEl2 = document.getElementById('postDetailTags');
      if (tagsEl2) tagsEl2.value = tagsText;
      const schedEl2 = document.getElementById('postDetailSchedule');
      if (schedEl2) schedEl2.value = scheduledIso ? scheduledIso.replace(' ','T').slice(0,16) : '';
      const mediaContainer = document.getElementById('postDetailMedia');
      if (mediaContainer && !mediaContainer.innerHTML && data.imageUrl) {
        mediaContainer.innerHTML = `<img src="${data.imageUrl}" class="img-fluid mb-2 rounded" />`;
      }
      // populate server now
      const srv = await fetch('/server-time', { cache: 'no-store' }).then(r => r.json());
      const nowDt = new Date(srv.raw_system_timestamp * 1000 + srv.raw_system_offset * 1000);
      const pad = n => n.toString().padStart(2,'0');
      const months = ['Oca.','Şub.','Mar.','Nis.','May.','Haz.','Tem.','Ağu.','Eyl.','Eki.','Kas.','Ara.'];
      const fmt = d => pad(d.getUTCDate()) + ' ' + months[d.getUTCMonth()] + ' ' + d.getUTCFullYear() + ' ' + pad(d.getUTCHours()) + ':' + pad(d.getUTCMinutes()) + ':' + pad(d.getUTCSeconds());
      document.getElementById('postDetailServerNow').innerText = fmt(nowDt);

      // status box + failed handling
      if (/failed/i.test(statusBadge)) {
        statusBox.innerHTML = '<div class="p-2 rounded" style="background:#fee2e2;border:1px solid #fca5a5;color:#7f1d1d;font-weight:600;">Durum: ' + statusBadge + ' — Bu gönderiyi tekrar zamanlayabilir veya manuel paylaşabilirsiniz.</div>';
        reschedBtn.classList.remove('d-none');
      } else {
        statusBox.innerHTML = '<div class="p-2 rounded" style="background:#ecfdf5;border:1px solid #bbf7d0;color:#065f46;font-weight:600;">Durum: ' + statusBadge + '</div>';
      }

      saveBtn.disabled = false;
      publishBtn.disabled = false;

      // Save handler
      saveBtn.onclick = async function() {
        const caption = document.getElementById('postDetailCaption').value;
        const tags = document.getElementById('postDetailTags').value;
        const sched = document.getElementById('postDetailSchedule').value;
        this.disabled = true;
        this.innerText = 'Kaydediliyor...';
        const payload = { caption: caption, hashtags: tags, scheduled_date: sched || null, action: sched ? 'schedule' : 'draft' };

        // Choose endpoint: admins use admin ajax endpoint to avoid route/middleware issues
        const endpoint = (window.IS_ADMIN ? `/admin/post/${postId}/update` : `/posts/${postId}/update-preview`);
        const method = (window.IS_ADMIN ? 'POST' : 'PATCH');
        const headers = { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type':'application/json','Accept':'application/json' };
        let fetchMethod = method;
        // Some servers (IIS) block non-POST verbs; tunnel PATCH via POST with override header
        if (method === 'PATCH') {
          fetchMethod = 'POST';
          headers['X-HTTP-Method-Override'] = 'PATCH';
        }
        const opts = {
          method: fetchMethod,
          credentials: 'same-origin',
          headers: headers,
          body: JSON.stringify(payload)
        };

        const res = await fetch(endpoint, opts);

        // Try to parse JSON safely (if unauthenticated redirect/html returned, handle gracefully)
        let json;
        const contentType = res.headers.get('content-type') || '';
        if (contentType.indexOf('application/json') !== -1) {
          json = await res.json();
        } else {
          const text = await res.text();
          console.warn('Non-json response from update-preview:', text);
          showToast('Sunucudan beklenmeyen cevap alındı. Lütfen tekrar deneyin.', 'danger');
          this.disabled = false;
          this.innerText = 'Değişiklikleri Kaydet';
          return;
        }

        if (json.success) {
          showToast('Kaydedildi', 'success');
          setTimeout(()=>location.reload(),800);
        } else {
          showToast(json.error || 'Kaydetme hatası', 'danger');
          this.disabled = false;
          this.innerText = 'Değişiklikleri Kaydet';
        }
      };

      // Publish handler
      publishBtn.onclick = async function() {
        this.disabled = true;
        this.innerText = 'Yayınlanıyor...';
        const res = await fetch(`/posts/${postId}/publish`, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type':'application/json','Accept':'application/json','X-HTTP-Method-Override':'PUT' },
          body: JSON.stringify({ _method: 'PUT' })
        });
        const json = await res.json();
        if (json.success) {
          showToast('Başarıyla paylaşıldı', 'success');
          setTimeout(()=>location.reload(),900);
        } else {
          const ph = document.getElementById('postDetailAlertPlaceholder');
          ph.innerHTML = `<div class="alert alert-danger">${json.error || 'Paylaşma hatası'}</div>`;
          this.disabled = false;
          this.innerText = 'Instagram\'da Paylaş';
        }
      };

      // Reschedule quick: open schedule modal with post id
      reschedBtn.onclick = function() {
        currentPostId = postId;
        document.getElementById('scheduleDateInput').value = document.getElementById('postDetailSchedule').value || '';
        (window.bootstrap || bootstrap).Modal.getOrCreateInstance(document.getElementById('scheduleModal')).show();
      };

    } catch (err) {
      modalBody.innerHTML = '<div class="text-danger">Detaylar yüklenirken hata oluştu.</div>';
    }
  });
});
</script>
<script>
// server time live update: request authoritative server time via AJAX and tick every second
(function(){
  const el = document.getElementById('serverTimeValueInline') || document.getElementById('serverTimeValue');
  if (!el) return;

  function pad(n){ return n.toString().padStart(2,'0'); }
  function formatDate(d){
    const months = ['Oca.','Şub.','Mar.','Nis.','May.','Haz.','Tem.','Ağu.','Eyl.','Eki.','Kas.','Ara.'];
    return pad(d.getUTCDate()) + ' ' + months[d.getUTCMonth()] + ' ' + d.getUTCFullYear() + ' ' + pad(d.getUTCHours()) + ':' + pad(d.getUTCMinutes()) + ':' + pad(d.getUTCSeconds());
  }

  (async function() {
    try {
      const resp = await fetch('/server-time', { cache: 'no-store' });
      if (!resp.ok) throw new Error('Server time fetch failed');
      const data = await resp.json();
      // Use raw_system (OS) timestamp + its offset so app follows VPS system time exactly
      let serverDate = new Date(data.raw_system_timestamp * 1000 + data.raw_system_offset * 1000);
      el.innerText = formatDate(serverDate);
      // set schedule modal current time if present
      const schedEl = document.getElementById('scheduleCurrentTime');
      if (schedEl) schedEl.innerText = formatDate(serverDate);
      setInterval(() => {
        serverDate.setUTCSeconds(serverDate.getUTCSeconds() + 1);
        el.innerText = formatDate(serverDate);
      }, 1000);
    } catch (e) {
      // fallback: leave server-rendered value as-is
      console.warn('server-time fetch failed', e);
    }
  })();
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/index.blade.php ENDPATH**/ ?>
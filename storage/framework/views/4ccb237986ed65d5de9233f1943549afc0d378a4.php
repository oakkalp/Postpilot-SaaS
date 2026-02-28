<?php $__env->startSection('title', 'İçerik Takvimi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1><i class="fa-solid fa-calendar-days me-2 text-primary"></i>İçerik Takvimi</h1>
        <p>Zamanlanmış gönderilerini görüntüle, sürükle-bırak ile yeniden zamanla</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('posts.create_advanced')); ?>" class="btn btn-gradient btn-sm">
            <i class="fa-solid fa-plus me-1"></i>Yeni Post
        </a>
    </div>
</div>


<div class="card mb-3">
    <div class="card-body py-2 d-flex flex-wrap gap-3 align-items-center">
        <span class="fw-semibold" style="font-size:.78rem;">Durum:</span>
        <?php $__currentLoopData = [
            ['color'=>'#64748b','label'=>'Taslak'],
            ['color'=>'#f59e0b','label'=>'Zamanlandı'],
            ['color'=>'#6366f1','label'=>'Onaylandı'],
            ['color'=>'#10b981','label'=>'Yayınlandı'],
            ['color'=>'#ef4444','label'=>'Başarısız'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <span class="d-flex align-items-center gap-1" style="font-size:.75rem;">
            <span style="width:12px;height:12px;border-radius:3px;background:<?php echo e($item['color']); ?>;display:inline-block;"></span>
            <?php echo e($item['label']); ?>

        </span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <span class="text-secondary ms-auto" style="font-size:.72rem;">
            <i class="fa-solid fa-hand-pointer me-1"></i>Olaya tıkla → detay &nbsp;
            <i class="fa-solid fa-arrows-up-down-left-right me-1"></i>Sürükle → yeniden zamanla
        </span>
    </div>
</div>


<div class="card shadow">
    <div class="card-body p-2">
        <div id="calendar"></div>
    </div>
</div>


<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--card-bg);border:1px solid var(--border);">
            <div class="modal-header" style="border-color:var(--border);">
                <h6 class="modal-title fw-bold" id="eventModalTitle">Post Detayı</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="eventModalImg" class="mb-3 text-center" style="display:none;">
                    <img id="eventImage" src="" alt="" style="max-height:200px;border-radius:8px;object-fit:cover;width:100%;">
                </div>
                <div class="mb-2">
                    <span class="badge" id="eventStatusBadge">-</span>
                    <span class="badge bg-secondary ms-1" id="eventTypeBadge">-</span>
                </div>
                <p class="small text-secondary mb-1" id="eventCaption"></p>
                <p class="small" id="eventHashtags" style="color:var(--primary);"></p>
                <hr style="border-color:var(--border);">
                <p class="small mb-0">
                    <i class="fa-solid fa-clock me-1 text-warning"></i>
                    <strong>Zamanlama:</strong> <span id="eventDate"></span>
                </p>
            </div>
            <div class="modal-footer" style="border-color:var(--border);">
                <a id="eventEditBtn" href="#" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-pen me-1"></i>Gönderiler
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

<style>
#calendar {
    --fc-border-color: var(--border);
    --fc-page-bg-color: var(--card-bg);
    --fc-neutral-bg-color: var(--hover-bg, rgba(255,255,255,0.04));
    --fc-today-bg-color: rgba(99,102,241,0.08);
    --fc-event-border-radius: 6px;
    font-size: .82rem;
}
.fc .fc-toolbar-title { font-size: 1.1rem; font-weight: 700; }
.fc .fc-col-header-cell-cushion,
.fc .fc-daygrid-day-number { color: var(--text-primary); text-decoration: none; }
.fc .fc-button-primary {
    background: var(--primary) !important;
    border-color: var(--primary) !important;
    font-size: .78rem !important;
}
.fc .fc-button-primary:not(.fc-button-active):hover { opacity: .85; }
.fc .fc-event { cursor: pointer; font-size: .75rem; padding: 2px 5px; }
.fc .fc-daygrid-event-dot { display: none; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'tr',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left:   'prev,next today',
            center: 'title',
            right:  'dayGridMonth,timeGridWeek,listWeek'
        },
        buttonText: {
            today:    'Bugün',
            month:    'Ay',
            week:     'Hafta',
            list:     'Liste',
        },
        height: 'auto',
        editable: true,        // Sürükle-bırak aktif
        droppable: true,
        eventStartEditable: true,
        events: {
            url: '<?php echo e(route("calendar.events")); ?>',
            method: 'GET',
            extraParams: {},
            failure: () => showToast('Takvim etkinlikleri yüklenemedi.', 'error'),
        },

        // Olay tıklama → modal
        eventClick: function(info) {
            const p = info.event.extendedProps;
            const start = info.event.start;

            document.getElementById('eventModalTitle').textContent = info.event.title;
            document.getElementById('eventCaption').textContent   = p.caption || '—';
            document.getElementById('eventHashtags').textContent  = p.hashtags || '';
            document.getElementById('eventDate').textContent      = start
                ? start.toLocaleDateString('tr-TR', {day:'2-digit',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'})
                : '—';

            const statusColors = {
                draft: 'secondary', scheduled: 'warning', approved: 'primary',
                published: 'success', failed: 'danger'
            };
            const sb = document.getElementById('eventStatusBadge');
            sb.className = 'badge bg-' + (statusColors[p.status] || 'secondary');
            sb.textContent = p.status || '';

            const tb = document.getElementById('eventTypeBadge');
            tb.textContent = p.type || 'post';

            const imgDiv = document.getElementById('eventModalImg');
            const imgEl  = document.getElementById('eventImage');
            if (p.imageUrl) {
                imgEl.src = p.imageUrl;
                imgDiv.style.display = 'block';
            } else {
                imgDiv.style.display = 'none';
            }

            document.getElementById('eventEditBtn').href = p.editUrl || '#';

            const bs = window.bootstrap || bootstrap;
            new bs.Modal(document.getElementById('eventModal')).show();
        },

        // Sürükle-bırak ile yeniden zamanlama
        eventDrop: function(info) {
            const postId = info.event.id;
            const newDate = info.event.start.toISOString();

            fetch(`/insta/calendar/${postId}/reschedule`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ scheduled_date: newDate }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast('📅 Zamanlama güncellendi!', 'success');
                } else {
                    info.revert();
                    showToast('Güncelleme başarısız.', 'error');
                }
            })
            .catch(() => { info.revert(); showToast('Sunucu hatası.', 'error'); });
        },
    });

    calendar.render();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/calendar/index.blade.php ENDPATH**/ ?>
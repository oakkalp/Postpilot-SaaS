<?php $__env->startSection('title','Zamanlanmış Gönderiler (Admin)'); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-4">
  <h3>Zamanlanmış Gönderiler</h3>
  <p class="text-muted">Sunucu zaman dilimi: <strong><?php echo e($server_timezone); ?></strong></p>
  <div class="table-responsive">
    <table class="table table-sm">
      <thead>
        <tr>
          <th>Gönderi ID</th>
          <th>Kullanıcı</th>
          <th>Durum</th>
          <th>Zaman (UTC)</th>
          <th>Sunucu Zamanı</th>
          <th>Yayınlanma Zamanı</th>
          <th>Güncellendi</th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e($p->post_id); ?></td>
          <td><?php echo e($p->user_id); ?> - <?php echo e($p->user_name); ?> (<?php echo e($p->user_email); ?>)</td>
          <td>
            <?php if($p->status === 'failed'): ?>
              <span class="badge bg-danger">Failed</span>
            <?php elseif($p->status === 'scheduled'): ?>
              <span class="badge bg-warning text-dark">Scheduled</span>
            <?php else: ?>
              <span class="badge bg-secondary"><?php echo e($p->status); ?></span>
            <?php endif; ?>
          </td>
          <td><?php echo e($p->scheduled_date_utc); ?></td>
          <td><?php echo e($p->scheduled_date_server); ?></td>
          <td><?php echo e($p->scheduled_date_server); ?></td>
          <td><?php echo e($p->updated_at); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/scheduled_list.blade.php ENDPATH**/ ?>


<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?php echo e(__('System Logs')); ?></h1>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?php echo e(__('Type')); ?></th>
                        <th><?php echo e(__('Message')); ?></th>
                        <th><?php echo e(__('Context')); ?></th>
                        <th><?php echo e(__('Time')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($log->id); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($log->type === 'error' ? 'danger' : ($log->type === 'info' ? 'info' : 'secondary')); ?>">
                                <?php echo e(ucfirst($log->type)); ?>

                            </span>
                        </td>
                        <td><?php echo e(Str::limit($log->message, 50)); ?></td>
                        <td>
                            <?php if($log->context): ?>
                                <pre class="small mb-0" style="max-width: 300px; overflow-x: auto;"><?php echo e(json_encode($log->context)); ?></pre>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($log->created_at->format('Y-m-d H:i:s')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <?php echo e($logs->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/logs/index.blade.php ENDPATH**/ ?>
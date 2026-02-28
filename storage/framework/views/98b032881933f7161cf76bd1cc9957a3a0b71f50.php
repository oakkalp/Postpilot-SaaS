

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="post-detail card-header d-flex justify-content-between align-items-center"
                     data-id="<?php echo e($post->id); ?>"
                     data-scheduled="<?php echo e($post->scheduled_date ? $post->scheduled_date->toIso8601String() : ''); ?>"
                     data-tags="<?php echo e($post->hashtags ?? ''); ?>">
                    <span><?php echo e(__('Post Details')); ?></span>
                    <span class="badge bg-<?php echo e(in_array($post->status, ['published','posted']) ? 'success' : 'secondary'); ?>">
                        <?php echo e(__($post->status)); ?>

                    </span>
                </div>

                <div class="card-body post-detail-body">
                    <img src="<?php echo e(asset('storage/' . ($post->ai_generated_image ?? $post->image_path ?? ''))); ?>" class="img-fluid mb-3 rounded post-media" alt="<?php echo e(__('Post Image')); ?>">
                    
                    <div class="mb-3">
                        <label class="fw-bold"><?php echo e(__('Caption')); ?>:</label>
                        <p class="border p-2 rounded bg-light post-caption"><?php echo e($post->caption); ?></p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold"><?php echo e(__('Hashtags')); ?>:</label>
                        <p class="text-primary post-tags" data-tags="<?php echo e($post->hashtags ?? ''); ?>"><?php echo e($post->hashtags); ?></p>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-secondary"><?php echo e(__('Back')); ?></a>
                        
                        <?php if($post->status != 'published'): ?>
                            <form action="<?php echo e(route('posts.publish', $post)); ?>" method="POST" class="d-inline-block">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-instagram"></i> <?php echo e(__('Publish to Instagram')); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/show.blade.php ENDPATH**/ ?>
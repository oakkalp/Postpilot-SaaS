

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo e(__('Create New Post')); ?></h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><?php echo e(__('AI Content Generator')); ?></h6>
                </div>
                <div class="card-body">
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('posts.store')); ?>" enctype="multipart/form-data" id="createPostForm">
                        <?php echo csrf_field(); ?>

                        <div class="mb-4">
                            <label for="prompt" class="form-label font-weight-bold text-gray-800"><?php echo e(__('Describe your post (Prompt)')); ?></label>
                            <textarea class="form-control form-control-lg" id="prompt" name="prompt" rows="4" required placeholder="<?php echo e(__('e.g. A futuristic city with flying cars at sunset')); ?>"><?php echo e(old('prompt')); ?></textarea>
                            <div class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle"></i> <?php echo e(__('AI will generate an image and visual caption based on this description.')); ?>

                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg" id="generateBtn">
                                <span id="btnText"><i class="fas fa-magic me-2"></i> <?php echo e(__('Generate with AI')); ?></span>
                                <span id="loadingSpinner" class="d-none">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    <?php echo e(__('Generating...')); ?>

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
    document.getElementById('createPostForm').addEventListener('submit', function() {
        var btn = document.getElementById('generateBtn');
        var btnText = document.getElementById('btnText');
        var spinner = document.getElementById('loadingSpinner');

        btn.disabled = true;
        btnText.classList.add('d-none');
        spinner.classList.remove('d-none');
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/create.blade.php ENDPATH**/ ?>
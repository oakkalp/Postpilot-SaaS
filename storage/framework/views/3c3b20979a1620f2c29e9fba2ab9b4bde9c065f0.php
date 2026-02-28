

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo e(__('AI Service Configuration')); ?></h1>
        <form action="<?php echo e(route('admin.providers.restore')); ?>" method="POST" onsubmit="return confirm('Tüm AI servis listesi varsayılana döndürülecek. Eklediğiniz API keyler silinmez ancak servis ayarları sıfırlanır. Emin misiniz?')">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm">
                <i class="fas fa-undo fa-sm me-1"></i>Servis Listesini Sıfırla
            </button>
        </form>
    </div>

    <div class="row">
        <style>
            .sortable-ghost { opacity: 0.4; background-color: #f8f9fc !important; border: 2px dashed #4e73df !important; }
            .drag-handle:hover { color: #4e73df !important; }
            .list-group-item { cursor: default; }
            .list-group-item.active .drag-handle { color: rgba(255,255,255,0.7) !important; }
        </style>
        <div class="col-lg-12">
            <?php if(session('success')): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo e(__(session('success'))); ?>

                </div>
            <?php endif; ?>
             <div id="ajax-alert" class="alert d-none" role="alert"></div>
        </div>
    </div>

    <div class="row">
        <!-- Settings Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="list-group shadow-sm" id="list-tab" role="tablist">
                <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="list-group-item list-group-item-action <?php echo e($index === 0 ? 'active' : ''); ?>" id="list-<?php echo e($provider->id); ?>-list" data-bs-toggle="list" href="#list-<?php echo e($provider->id); ?>" role="tab" aria-controls="list-<?php echo e($provider->id); ?>" data-id="<?php echo e($provider->id); ?>">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-grip-vertical me-2 text-muted drag-handle" style="cursor: grab;"></i>
                            <?php $pn = strtolower($provider->name); ?>
                            <?php if(Str::contains($pn, 'openai') || Str::contains($pn, 'dall')): ?>
                                <i class="fas fa-robot me-2 text-success"></i>
                            <?php elseif(Str::contains($pn, 'gemini') || Str::contains($pn, 'google')): ?>
                                <i class="fab fa-google me-2 text-primary"></i>
                            <?php elseif(Str::contains($pn, 'grok') || Str::contains($pn, 'xai')): ?>
                                <i class="fa-solid fa-square-x-twitter me-2"></i>
                            <?php elseif(Str::contains($pn, 'midjourney') || Str::contains($pn, 'midapi')): ?>
                                <i class="fa-solid fa-palette me-2 text-purple"></i>
                            <?php elseif(Str::contains($pn, 'leonardo')): ?>
                                <i class="fa-solid fa-brush me-2 text-danger"></i>
                            <?php elseif(Str::contains($pn, 'replicate')): ?>
                                <i class="fa-solid fa-retweet me-2 text-secondary"></i>
                            <?php elseif(Str::contains($pn, 'pixazo')): ?>
                                <i class="fa-solid fa-cube me-2" style="color:#0ea5a4;"></i>
                            <?php elseif(Str::contains($pn, 'pollinations')): ?>
                                <i class="fa-solid fa-seedling me-2 text-success"></i>
                            <?php else: ?>
                                <i class="fas fa-brain me-2"></i>
                            <?php endif; ?>
                            <?php echo e($provider->name); ?>

                        </span>
                        <span class="badge bg-<?php echo e($provider->status ? 'success' : 'secondary'); ?> rounded-pill" id="sidebar-badge-<?php echo e($provider->id); ?>">
                             <?php echo e($provider->status ? __('Active') : __('Inactive')); ?>

                        </span>
                    </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
             <div class="card mt-4 shadow-sm border-left-info">
                <div class="card-body">
                    <h6 class="font-weight-bold text-info"><i class="fas fa-info-circle me-1"></i> Yardıma mı ihtiyacınız var?</h6>
                            <p class="small text-muted mb-0">
                        Yapay zeka sağlayıcılarınızı yapılandırarak içerik üretmeye başlayabilirsiniz. Birden fazla anahtar yükleyerek kota sorunlarını azaltabilirsiniz.
                    </p>
                </div>
            </div>
        </div>

        <!-- Settings Content -->
        <div class="col-md-9">
            <div class="tab-content" id="nav-tabContent">
                <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="tab-pane fade <?php echo e($index === 0 ? 'show active' : ''); ?>" id="list-<?php echo e($provider->id); ?>" role="tabpanel" aria-labelledby="list-<?php echo e($provider->id); ?>-list">
                    
                    <!-- Provider Configuration Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo e($provider->name); ?> <?php echo e(__('Configuration')); ?></h6>
                            <div class="form-check form-switch">
                                <input class="form-check-input provider-toggle" type="checkbox" id="providerToggle-<?php echo e($provider->id); ?>" data-provider-id="<?php echo e($provider->id); ?>" <?php echo e($provider->status ? 'checked' : ''); ?>>
                                <label class="form-check-label small font-weight-bold" for="providerToggle-<?php echo e($provider->id); ?>" id="providerLabel-<?php echo e($provider->id); ?>">
                                    <?php echo e($provider->status ? __('Active') : __('Inactive')); ?>

                                </label>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            <form action="<?php echo e(route('admin.providers.update', $provider->id)); ?>" method="POST" class="mb-4 bg-light p-3 rounded border">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <div class="row align-items-end">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="form-label small font-weight-bold">Servis Adı</label>
                                        <input type="text" name="name" class="form-control form-control-sm" value="<?php echo e($provider->name); ?>">
                                    </div>
                                    <div class="col-md-3 mb-2 mb-md-0">
                                        <label class="form-label small font-weight-bold">Öncelik (1 en yüksek)</label>
                                        <input type="number" name="priority" class="form-control form-control-sm" value="<?php echo e($provider->priority); ?>" min="1">
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                            <i class="fas fa-save me-1"></i>Güncelle
                                        </button>
                                    </div>
                                </div>
                            </form>
                            
                            <!-- Help Section (How to get API Key) -->
                            <div class="accordion mb-4" id="accordionHelp-<?php echo e($provider->id); ?>">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingHelp-<?php echo e($provider->id); ?>">
                                        <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHelp-<?php echo e($provider->id); ?>" aria-expanded="false" aria-controls="collapseHelp-<?php echo e($provider->id); ?>">
                                            <i class="fas fa-key me-2 text-warning"></i> API Anahtarınızı nasıl alırsınız?
                                        </button>
                                    </h2>
                                    <div id="collapseHelp-<?php echo e($provider->id); ?>" class="accordion-collapse collapse" aria-labelledby="headingHelp-<?php echo e($provider->id); ?>" data-bs-parent="#accordionHelp-<?php echo e($provider->id); ?>">
                                        <div class="accordion-body bg-white border-bottom">
                                            <?php if(Str::contains(strtolower($provider->name), 'openai')): ?>
                                                <ol class="small text-dark mb-0 ps-3">
                                                    <li><?php echo e(__('Go to')); ?> <a href="https://platform.openai.com/api-keys" target="_blank" class="fw-bold">OpenAI Platform</a>.</li>
                                                    <li><?php echo e(__('Log in or Sign up for an account.')); ?></li>
                                                    <li><?php echo e(__('Click on "Create new secret key".')); ?></li>
                                                    <li><?php echo e(__('Copy the key starting with')); ?> <code>sk-...</code></li>
                                                    <li><?php echo e(__('Paste it below and click "Add Key".')); ?></li>
                                                </ol>
                                            <?php elseif(Str::contains(strtolower($provider->name), 'gemini') || Str::contains(strtolower($provider->name), 'google')): ?>
                                                <ol class="small text-dark mb-0 ps-3">
                                                    <li><?php echo e(__('Go to')); ?> <a href="https://aistudio.google.com/app/apikey" target="_blank" class="fw-bold">Google AI Studio</a>.</li>
                                                    <li><?php echo e(__('Sign in with your Google Account.')); ?></li>
                                                    <li><?php echo e(__('Click on "Get API key".')); ?></li>
                                                    <li><?php echo e(__('Click "Create API key in new project".')); ?></li>
                                                    <li><?php echo e(__('Copy the generated key and paste it below.')); ?></li>
                                                </ol>
                                            <?php elseif(Str::contains(strtolower($provider->name), 'midjourney')): ?>
                                                <div class="small text-dark mb-0 ps-3">
                                                    <p class="mb-2"><strong><?php echo e(__('Not:')); ?></strong> <?php echo e(__('Midjourney resmi bir public API sunmamaktadır.')); ?></p>
                                                    <p class="mb-1"><?php echo e(__('MidAPI üzerinden Midjourney API kullanabilirsiniz:')); ?></p>
                                                    <ol>
                                                        <li><?php echo e(__('Git:')); ?> <a href="https://midapi.ai" target="_blank" class="fw-bold">midapi.ai</a></li>
                                                        <li><?php echo e(__('Kayıt olun ve hesabınıza giriş yapın.')); ?></li>
                                                        <li><a href="https://midapi.ai/api-key" target="_blank" class="fw-bold">midapi.ai/api-key</a> <?php echo e(__('sayfasından API anahtarınızı alın.')); ?></li>
                                                        <li><?php echo e(__('Anahtarı buraya yapıştırın ve kaydedin.')); ?></li>
                                                    </ol>
                                                    <p class="mb-0 text-muted small"><i class="fas fa-info-circle me-1"></i><?php echo e(__('Görsel üretimi asenkron çalışır, 30sn–3dk sürebilir.')); ?></p>
                                                </div>
                                            <?php elseif(Str::contains(strtolower($provider->name), 'grok')): ?>
                                                <ol class="small text-dark mb-0 ps-3">
                                                    <li><?php echo e(__('Go to')); ?> <a href="https://console.x.ai" target="_blank" class="fw-bold">xAI Console</a>.</li>
                                                    <li><?php echo e(__('Create an account and set up billing.')); ?></li>
                                                    <li><?php echo e(__('Generate an API key and paste it below.')); ?></li>
                                                    <li><?php echo e(__('Models supported: grok-beta, grok-1.')); ?></li>
                                                </ol>
                                            <?php else: ?>
                                                <p class="small text-muted mb-0"><?php echo e(__('Please refer to the official documentation for')); ?> <?php echo e($provider->name); ?> <?php echo e(__('to obtain your API key.')); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Key Form -->
                            <form class="add-key-form mb-4" data-provider-id="<?php echo e($provider->id); ?>" action="<?php echo e(route('admin.keys.store')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="ai_provider_id" value="<?php echo e($provider->id); ?>">
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="fas fa-lock text-gray-400"></i></span>
                                    <input type="text" name="api_key" class="form-control" placeholder="<?php echo e(__('Enter your new API Key here...')); ?>" required autocomplete="off">
                                    <button class="btn btn-primary" type="submit" id="btn-add-<?php echo e($provider->id); ?>">
                                        <i class="fas fa-plus fa-sm"></i> <?php echo e(__('Add Key')); ?>

                                    </button>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-shield-alt text-success me-1"></i> <?php echo e(__('Keys are stored securely.')); ?>

                                    <i class="fas fa-sync-alt text-info ms-2 me-1"></i> <strong>Otomatik Rotasyon:</strong> Birden fazla key eklendiğinde, sistem her üretimde otomatik olarak key değiştirerek limit takılmalarını önler.
                                </small>
                            </form>

                            <hr>

                            <!-- Existing Keys List -->
                            <h6 class="font-weight-bold text-gray-800 mb-3"><?php echo e(__('Manage Existing Keys')); ?></h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="keys-table-<?php echo e($provider->id); ?>" width="100%" cellspacing="0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="50%"><?php echo e(__('API Key (Masked)')); ?></th>
                                            <th><?php echo e(__('Status')); ?></th>
                                            <th><?php echo e(__('Last Used')); ?></th>
                                            <th width="15%"><?php echo e(__('Actions')); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $provider->apiKeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr id="key-row-<?php echo e($key->id); ?>">
                                            <td class="align-middle font-monospace"><?php echo e(Str::mask($key->api_key, '*', 4, -4)); ?></td>
                                            <td class="align-middle">
                                                <span class="badge bg-<?php echo e($key->is_active ? 'success' : 'secondary'); ?> rounded-pill" id="status-badge-<?php echo e($key->id); ?>">
                                                    <?php echo e($key->is_active ? __('Active') : __('Inactive')); ?>

                                                </span>
                                            </td>
                                            <td class="align-middle small text-muted">
                                                <?php echo e($key->last_used_at ? $key->last_used_at->diffForHumans() : __('Never')); ?>

                                            </td>
                                            <td class="align-middle text-center">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-warning toggle-key-btn" data-key-id="<?php echo e($key->id); ?>" title="<?php echo e(__('Toggle Status')); ?>">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-key-btn" data-key-id="<?php echo e($key->id); ?>" title="<?php echo e(__('Delete Key')); ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr class="no-keys-row">
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <img src="https://cdn-icons-png.flaticon.com/512/6104/6104865.png" width="64" class="mb-2 opacity-25">
                                                <br>
                                                <?php echo e(__('No API keys configured yet.')); ?>

                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Route templates
        const routes = {
            providerToggle: "<?php echo e(route('admin.providers.toggle', ['provider' => ':id'])); ?>",
            keyToggle: "<?php echo e(route('admin.keys.toggle', ['key' => ':id'])); ?>",
            keyDelete: "<?php echo e(route('admin.keys.delete', ['key' => ':id'])); ?>",
            updateOrder: "<?php echo e(route('admin.providers.update_order')); ?>"
        };

        // Helper to show alerts
        function showAlert(message, type = 'success') {
            const alertBox = document.getElementById('ajax-alert');
            alertBox.className = `alert alert-${type} alert-dismissible fade show fixed-top m-3`;
            alertBox.style.zIndex = '9999';
            alertBox.style.width = 'auto';
            alertBox.style.maxWidth = '500px';
            alertBox.style.left = '50%';
            alertBox.style.transform = 'translateX(-50%)';
            alertBox.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            alertBox.classList.remove('d-none');
            setTimeout(() => {
                alertBox.classList.add('d-none');
            }, 3000);
        }

        // Provider Status Toggle
        document.querySelectorAll('.provider-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const providerId = this.dataset.providerId;
                const label = document.getElementById(`providerLabel-${providerId}`);
                const sidebarBadge = document.getElementById(`sidebar-badge-${providerId}`);
                
                const isChecked = this.checked;
                const url = routes.providerToggle.replace(':id', providerId);
                
                // Optimistic UI update
                if (label) {
                    label.innerText = isChecked ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                }
                
                if (sidebarBadge) {
                    sidebarBadge.className = isChecked ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                    sidebarBadge.innerText = isChecked ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                }

                fetch(`${url}?t=${new Date().getTime()}`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'PATCH'
                    },
                    body: JSON.stringify({ _method: 'PATCH' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        // Confirm server state matches optimistic state
                         if (data.is_active !== isChecked) {
                            console.warn('Server state mismatch, correcting UI');
                            this.checked = data.is_active;
                             if (label) label.innerText = data.is_active ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                             if (sidebarBadge) {
                                sidebarBadge.className = data.is_active ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                                sidebarBadge.innerText = data.is_active ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                             }
                        }
                    } else {
                        throw new Error(data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                     // Revert on failure
                    this.checked = !isChecked;
                    if (label) label.innerText = !isChecked ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                    if (sidebarBadge) {
                        sidebarBadge.className = !isChecked ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                        sidebarBadge.innerText = !isChecked ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                    }
                    showAlert('Failed to update status.', 'danger');
                });
            });
        });

        // Add Key Form Submission
        document.querySelectorAll('.add-key-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const providerId = this.dataset.providerId;
                const btn = this.querySelector('button[type="submit"]');
                const originalBtnText = btn.innerHTML;
                const formData = new FormData(this);

                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <?php echo e(__("Adding...")); ?>';

                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        window.location.reload(); 
                    } else {
                        showAlert('Error adding key.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An unexpected error occurred.', 'danger');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnText;
                    this.reset();
                });
            });
        });

        // Toggle Key Status
        document.querySelectorAll('.toggle-key-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const keyId = this.dataset.keyId;
                const row = document.getElementById(`key-row-${keyId}`);
                const badge = document.getElementById(`status-badge-${keyId}`);
                const url = routes.keyToggle.replace(':id', keyId);
                
                // Optimistic UI update
                const wasActive = badge.classList.contains('bg-success');
                badge.className = wasActive ? 'badge bg-secondary rounded-pill' : 'badge bg-success rounded-pill';
                badge.innerText = wasActive ? '<?php echo e(__("Inactive")); ?>' : '<?php echo e(__("Active")); ?>';

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'PATCH'
                    },
                    body: JSON.stringify({ _method: 'PATCH' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        // Confirm server state matches optimistic state
                        if (data.is_active === wasActive) { // If server state is same as previous, revert optimistic
                            console.warn('Server state mismatch, correcting UI');
                            badge.className = wasActive ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                            badge.innerText = wasActive ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                        }
                    } else {
                        // Revert on failure
                        badge.className = wasActive ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                        badge.innerText = wasActive ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                        showAlert('Failed to update status.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert on failure
                    badge.className = wasActive ? 'badge bg-success rounded-pill' : 'badge bg-secondary rounded-pill';
                    badge.innerText = wasActive ? '<?php echo e(__("Active")); ?>' : '<?php echo e(__("Inactive")); ?>';
                    showAlert('Error toggling key.', 'danger');
                });
            });
        });

        // Delete Key
        document.querySelectorAll('.delete-key-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (!confirm('Bu API anahtarını silmek istediğinize emin misiniz?')) return;

                const keyId = this.dataset.keyId;
                const row = document.getElementById(`key-row-${keyId}`);
                const url = routes.keyDelete.replace(':id', keyId);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                         'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'DELETE'
                    },
                     body: JSON.stringify({ _method: 'DELETE' })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        row.remove();
                        showAlert(data.message, 'success');
                    } else {
                        showAlert('Failed to delete key.', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error deleting key.', 'danger');
                });
            });
        });

        // Sortable Implementation
        const sortableList = document.getElementById('list-tab');
        if (sortableList) {
            new Sortable(sortableList, {
                animation: 150,
                handle: '.drag-handle',
                onEnd: function() {
                    const ids = Array.from(sortableList.children).map(el => el.dataset.id);
                    
                    fetch(routes.updateOrder, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ order: ids })
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showAlert(data.message, 'success');
                        } else {
                            showAlert(data.message || 'Error updating order.', 'danger');
                        }
                    })
                    .catch(() => showAlert('Error updating order.', 'danger'));
                }
            });
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>
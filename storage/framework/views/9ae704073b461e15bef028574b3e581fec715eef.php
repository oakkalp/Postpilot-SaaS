

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-industry me-2 text-primary"></i>AI İçerik Fabrikası (Toplu Üretim)</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Toplu Üretim</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <form action="<?php echo e(route('posts.bulk_store')); ?>" method="POST" enctype="multipart/form-data" id="bulkForm">
                <?php echo csrf_field(); ?>
                
                
                <div class="card shadow mb-4 border-left-primary">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">1. Genel Yapılandırma</h6>
                        <span class="badge bg-primary">Adım 1/2</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Global Görev (Ana Talimat)</label>
                                    <textarea class="form-control" name="global_prompt" rows="3" placeholder="Tüm görseller için ortak bir tema belirtin. Örn: Profesyonel stüdyo çekimine çevir, arka planı ferah bir ofis yap."></textarea>
                                    <small class="text-muted">Bu talimat her görsel için temel alınacaktır.</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Paylaşım Türü</label>
                                    <select class="form-select" name="post_type">
                                        <option value="post">Instagram Gönderi (1:1)</option>
                                        <option value="story">Instagram Story (9:16)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Sonuç Modu</label>
                                    <select class="form-select" name="publish_mode">
                                        <option value="draft">Taslak Olarak Hazırla</option>
                                        <option value="now">Yayın Sırasına Al</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="form-check form-switch mt-3">
                                    <input class="form-check-input" type="checkbox" id="apply_logo" name="apply_logo" value="1" <?php echo e(auth()->user()->logo_path ? 'checked' : 'disabled'); ?>>
                                    <label class="form-check-label fw-bold" for="apply_logo">
                                        <i class="fas fa-stamp text-primary me-1"></i>Logo Ekle
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="card shadow mb-4 border-left-info">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-info">2. Görsel Havuzu ve Özel Talimatlar</h6>
                        <span class="badge bg-info">Adım 2/2</span>
                    </div>
                    <div class="card-body">
                        <div id="upload-zone" class="border-dashed p-5 text-center mb-4 bg-light rounded" style="cursor: pointer; border: 2px dashed #36b9cc;">
                            <i class="fas fa-cloud-upload-alt fa-3x text-info mb-3"></i>
                            <h5 class="fw-bold">Görselleri Buraya Sürükleyin veya Tıklayın</h5>
                            <p class="text-muted small">Aynı anda 20 fotoğrafa kadar yükleyebilirsiniz. Her biri için ayrı post oluşturulur.</p>
                            <input type="file" name="images[]" id="bulk-images" multiple accept="image/*" class="d-none">
                        </div>

                        <div id="bulk-preview-grid" class="row g-3">
                            
                        </div>

                        <div id="empty-state" class="text-center py-5">
                            <img src="https://illustrations.popsy.co/gray/work-from-home.svg" style="height: 150px;" class="mb-3 opacity-50">
                            <p class="text-muted italic">Henüz görsel seçilmedi.</p>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-5">
                    <button type="submit" class="btn btn-primary btn-lg shadow" id="generateBtn" disabled>
                        <i class="fas fa-rocket me-2"></i>Fabrikayı Çalıştır ve İçerikleri Üret
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .border-dashed { border-style: dashed !important; transition: all 0.3s; }
    .border-dashed:hover { background-color: #f1f9fb !important; border-color: #2c9faf !important; }
    .preview-card { position: relative; transition: all 0.2s; }
    .preview-card:hover { transform: translateY(-3px); }
    .remove-img { position: absolute; top: 5px; right: 5px; z-index: 10; cursor: pointer; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const zone = document.getElementById('upload-zone');
    const input = document.getElementById('bulk-images');
    const grid = document.getElementById('bulk-preview-grid');
    const empty = document.getElementById('empty-state');
    const btn = document.getElementById('generateBtn');

    zone.addEventListener('click', () => input.click());

    input.addEventListener('change', function() {
        if(this.files.length > 0) {
            empty.classList.add('d-none');
            btn.disabled = false;
            renderPreview(this.files);
        } else {
            empty.classList.remove('d-none');
            btn.disabled = true;
            grid.innerHTML = '';
        }
    });

    function renderPreview(files) {
        grid.innerHTML = '';
        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = e => {
                const html = `
                    <div class="col-md-4 col-lg-3 preview-card" id="card-${index}">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;">
                            <div class="card-body p-2">
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Özel Not (Opsiyonel)</label>
                                    <input type="text" name="prompts[${index}]" class="form-control form-control-sm" placeholder="Bu fotoğrafa özel...">
                                </div>
                                <span class="badge bg-light text-dark border w-100">${file.name.substring(0, 15)}...</span>
                            </div>
                        </div>
                    </div>
                `;
                grid.insertAdjacentHTML('beforeend', html);
            };
            reader.readAsDataURL(file);
        });
    }

    document.getElementById('bulkForm').addEventListener('submit', function() {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Fabrika Çalışıyor, Görseller İşleniyor...';
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/posts/bulk_create.blade.php ENDPATH**/ ?>
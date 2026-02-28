<?php $__env->startSection('title', 'Hoş Geldiniz'); ?>

<?php $__env->startSection('content'); ?>
<style>
.ob-wrap { max-width: 680px; margin: 0 auto; padding: 20px 0 60px; }
.ob-header { text-align: center; margin-bottom: 40px; }
.ob-steps { display: flex; align-items: center; gap: 0; margin-bottom: 40px; justify-content: center; }
.ob-step-dot {
    width: 36px; height: 36px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 700; flex-shrink: 0;
    transition: all .3s;
}
.ob-step-dot.done { background: var(--success); color: #fff; }
.ob-step-dot.active { background: var(--primary); color: #fff; box-shadow: 0 0 0 4px rgba(99,102,241,0.2); }
.ob-step-dot.pending { background: var(--border); color: var(--text-secondary); }
.ob-step-line { flex: 1; height: 2px; background: var(--border); max-width: 60px; }
.ob-step-line.done { background: var(--success); }

.ob-card { background: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; margin-bottom: 20px; }
.ob-card h3 { font-size: 1.2rem; font-weight: 700; margin-bottom: 6px; }
.ob-card p.sub { font-size: .875rem; color: var(--text-secondary); margin-bottom: 24px; }
.ob-skip { font-size: .78rem; color: var(--text-secondary); text-decoration: none; }
.ob-skip:hover { color: var(--primary); }

.step-panel { display: none; }
.step-panel.active { display: block; }
</style>

<div class="ob-wrap">

    <!-- Header -->
    <div class="ob-header">
        <div style="font-size: 2.5rem; margin-bottom: 12px;">🚀</div>
        <h1 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 8px;">
            Hoş geldiniz, <?php echo e(Auth::user()->name); ?>!
        </h1>
        <p style="color: var(--text-secondary); font-size: .95rem;">
            PostPilot'u kullanmaya başlamak için birkaç adımı tamamlayın.
        </p>
    </div>

    <!-- Step Progress -->
    <div class="ob-steps mb-4" id="stepProgress">
        <div class="ob-step-dot active" id="dot-1">1</div>
        <div class="ob-step-line" id="line-1"></div>
        <div class="ob-step-dot pending" id="dot-2">2</div>
        <div class="ob-step-line" id="line-2"></div>
        <div class="ob-step-dot pending" id="dot-3">3</div>
        <div class="ob-step-line" id="line-3"></div>
        <div class="ob-step-dot pending" id="dot-4">4</div>
    </div>

    <!-- Step 1: Instagram -->
    <div class="step-panel active" id="step-1">
        <div class="ob-card">
            <div class="d-flex align-items-start gap-3">
                <div style="font-size: 2rem; flex-shrink:0;">📱</div>
                <div class="flex-1">
                    <h3>Instagram Hesabını Bağla</h3>
                    <p class="sub">İçeriklerinizi doğrudan Instagram'a göndermek için hesabınızı bağlayın.</p>
                    <?php if(Auth::user()->instagram_account_id): ?>
                        <div class="alert alert-success d-flex align-items-center gap-2 py-2 mb-3">
                            <i class="fa-solid fa-circle-check"></i>
                            <span><strong>Bağlandı:</strong> {{ Auth::user()->instagram_username ?? 'Instagram hesabı' }}</span>
                        </div>
                        <button class="btn btn-gradient" onclick="nextStep(1)">
                            Devam Et <i class="fa-solid fa-arrow-right ms-1"></i>
                        </button>
                    <?php else: ?>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?php echo e(route('instagram.connect')); ?>" class="btn btn-gradient">
                                <i class="fa-brands fa-instagram me-2"></i>Instagram'ı Bağla
                            </a>
                            <button class="btn btn-outline-secondary" onclick="nextStep(1)">
                                Şimdi Değil, Sonra <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2: Business Info -->
    <div class="step-panel" id="step-2">
        <div class="ob-card">
            <div class="d-flex align-items-start gap-3">
                <div style="font-size: 2rem; flex-shrink:0;">🏢</div>
                <div class="flex-1">
                    <h3>İşletme Bilgilerini Gir</h3>
                    <p class="sub">AI daha iyi içerik üretmek için işletmenizi tanımalıdır.</p>
                    <form id="bizForm">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">İşletme Adı</label>
                                <input type="text" name="business_name" class="form-control"
                                       placeholder="Örn: Cafe Mia"
                                       value="<?php echo e(Auth::user()->business_name ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Sektör</label>
                                <select name="business_type" class="form-select">
                                    <option value="">Seçin...</option>
                                    <option value="cafe" <?php echo e((Auth::user()->business_type ?? '') === 'cafe' ? 'selected' : ''); ?>>Kafe / Restoran</option>
                                    <option value="retail" <?php echo e((Auth::user()->business_type ?? '') === 'retail' ? 'selected' : ''); ?>>Perakende / Mağaza</option>
                                    <option value="beauty" <?php echo e((Auth::user()->business_type ?? '') === 'beauty' ? 'selected' : ''); ?>>Güzellik / Sağlık</option>
                                    <option value="fitness" <?php echo e((Auth::user()->business_type ?? '') === 'fitness' ? 'selected' : ''); ?>>Fitness / Spor</option>
                                    <option value="tech" <?php echo e((Auth::user()->business_type ?? '') === 'tech' ? 'selected' : ''); ?>>Teknoloji</option>
                                    <option value="ecommerce" <?php echo e((Auth::user()->business_type ?? '') === 'ecommerce' ? 'selected' : ''); ?>>E-Ticaret</option>
                                    <option value="personal" <?php echo e((Auth::user()->business_type ?? '') === 'personal' ? 'selected' : ''); ?>>Kişisel / Influencer</option>
                                    <option value="other" <?php echo e((Auth::user()->business_type ?? '') === 'other' ? 'selected' : ''); ?>>Diğer</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kısa Açıklama</label>
                            <textarea name="business_description" class="form-control" rows="2"
                                      placeholder="Örn: Organik kahve ve tatlılar sunan butik kafe"><?php echo e(Auth::user()->business_description ?? ''); ?></textarea>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Hedef Kitle</label>
                                <input type="text" name="target_audience" class="form-control"
                                       placeholder="Örn: 25-35 yaş kadınlar"
                                       value="<?php echo e(Auth::user()->target_audience ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Şehir</label>
                                <input type="text" name="city" class="form-control"
                                       placeholder="Örn: İstanbul"
                                       value="<?php echo e(Auth::user()->city ?? ''); ?>">
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-gradient" onclick="saveBizInfo()">
                                Kaydet ve Devam Et <i class="fa-solid fa-arrow-right ms-1"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="nextStep(2)">Atla</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 3: AI API Key (Opsiyonel) -->
    <div class="step-panel" id="step-3">
        <div class="ob-card">
            <div class="d-flex align-items-start gap-3">
                <div style="font-size: 2rem; flex-shrink:0;">🤖</div>
                <div class="flex-1">
                    <h3>AI API Anahtarınızı Ekleyin <span class="badge bg-secondary" style="font-size:.65rem;">İsteğe Bağlı</span></h3>
                    <p class="sub">Kendi OpenAI, Gemini veya xAI anahtarınızı ekleyerek AI kullanım limitlerini aşın.</p>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Sağlayıcı</label>
                            <select class="form-select" id="ob_ai_provider">
                                <option value="openai">OpenAI (GPT + DALL-E)</option>
                                <option value="gemini">Google Gemini</option>
                                <option value="grok">xAI Grok</option>
                                <option value="runway">RunwayML (Video)</option>
                                <option value="pika">Pika Labs (Video)</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">API Key</label>
                            <input type="password" class="form-control" id="ob_ai_key" placeholder="sk-...">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-gradient" onclick="saveAiKey()">
                            <i class="fa-solid fa-key me-1"></i> Kaydet ve Devam
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="nextStep(3)">
                            <i class="fa-solid fa-forward me-1"></i> Atla
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 4: İlk İçerik -->
    <div class="step-panel" id="step-4">
        <div class="ob-card text-center">
            <div style="font-size: 3rem; margin-bottom: 16px;">🎉</div>
            <h3 style="font-size: 1.5rem;">Hazırsınız!</h3>
            <p style="color: var(--text-secondary); font-size: .95rem; margin-bottom: 28px;">
                Hesabınız başarıyla kuruldu. İlk içeriğinizi oluşturmaya başlayın!
            </p>
            <div class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <a href="<?php echo e(route('posts.create_advanced')); ?>" class="text-decoration-none">
                        <div class="p-3 text-center rounded-3"
                             style="background: linear-gradient(135deg,rgba(99,102,241,0.08),rgba(139,92,246,0.08)); border: 1px solid rgba(99,102,241,0.2);">
                            <div style="font-size:1.75rem;">✨</div>
                            <div class="fw-semibold small mt-1" style="color:var(--primary);">AI ile Düzenle</div>
                            <div class="text-secondary" style="font-size:.72rem;">Fotoğrafınızı AI ile geliştirin</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo e(route('posts.bulk_create')); ?>" class="text-decoration-none">
                        <div class="p-3 text-center rounded-3"
                             style="background: linear-gradient(135deg,rgba(16,185,129,0.08),rgba(52,211,153,0.08)); border: 1px solid rgba(16,185,129,0.2);">
                            <div style="font-size:1.75rem;">🏭</div>
                            <div class="fw-semibold small mt-1" style="color:var(--success);">AI Fabrikası</div>
                            <div class="text-secondary" style="font-size:.72rem;">Toplu içerik üretin</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="<?php echo e(route('posts.video_create')); ?>" class="text-decoration-none">
                        <div class="p-3 text-center rounded-3"
                             style="background: linear-gradient(135deg,rgba(245,158,11,0.08),rgba(251,191,36,0.08)); border: 1px solid rgba(245,158,11,0.2);">
                            <div style="font-size:1.75rem;">🎬</div>
                            <div class="fw-semibold small mt-1" style="color:var(--warning);">AI Video</div>
                            <div class="text-secondary" style="font-size:.72rem;">Reels oluşturun</div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="mt-4">
                <a href="<?php echo e(route('home')); ?>" class="btn btn-gradient btn-lg" onclick="completeOnboarding()">
                    Dashboard'a Git <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let currentStep = 1;

function nextStep(from) {
    document.getElementById('step-' + from).querySelector('.step-panel, .ob-card').classList.remove('active');
    document.getElementById('step-' + from).classList.remove('active');

    const next = from + 1;
    document.getElementById('dot-' + from).className = 'ob-step-dot done';
    document.getElementById('dot-' + from).innerHTML = '<i class="fa-solid fa-check" style="font-size:.7rem;"></i>';
    if (document.getElementById('line-' + from)) {
        document.getElementById('line-' + from).classList.add('done');
    }

    if (next <= 4) {
        document.getElementById('step-' + next).classList.add('active');
        document.getElementById('dot-' + next).className = 'ob-step-dot active';
        document.getElementById('dot-' + next).textContent = next;
        currentStep = next;
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function saveBizInfo() {
    const form = document.getElementById('bizForm');
    const data = new FormData(form);
    try {
        const resp = await fetch('<?php echo e(route("onboarding.save_biz")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: data,
        });
        const json = await resp.json();
        if (json.success) {
            showToast('İşletme bilgileri kaydedildi!', 'success');
            nextStep(2);
        } else {
            showToast(json.error || 'Kaydedilemedi.', 'error');
        }
    } catch(e) {
        showToast('Hata oluştu.', 'error');
    }
}

async function saveAiKey() {
    const provider = document.getElementById('ob_ai_provider').value;
    const key      = document.getElementById('ob_ai_key').value.trim();
    if (!key) { nextStep(3); return; }
    try {
        const resp = await fetch('<?php echo e(route("user.ai_keys.store")); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ provider_name: provider, api_key: key, label: provider + ' (Onboarding)' }),
        });
        const json = await resp.json();
        if (json.success || resp.ok) {
            showToast('API anahtarı eklendi!', 'success');
        }
    } catch(e) {}
    nextStep(3);
}

function completeOnboarding() {
    fetch('<?php echo e(route("onboarding.complete")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    }).catch(() => {});
}

// Init first step active
document.getElementById('step-1').classList.add('active');
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\inetpub\vhosts\cagapps.app\postpilot.cagapps.app\resources\views/onboarding/index.blade.php ENDPATH**/ ?>
@extends('layouts.dashboard')
@section('title', 'Video Durumu')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1><i class="fa-solid fa-film me-2 text-purple"></i>Video Oluşturuluyor</h1>
        <p class="text-secondary">AI video servisiniz görselinizi işliyor, lütfen bekleyin.</p>
    </div>
    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Gönderilerime Dön
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">

        {{-- Status Card --}}
        <div class="card-dark p-4 mb-4 text-center" id="statusCard">

            {{-- Completed State --}}
            <div id="stateCompleted" class="d-none">
                <div class="mb-3" style="font-size: 4rem;">🎬</div>
                <h3 class="text-success fw-bold mb-2">Video Hazır!</h3>
                <p class="text-secondary mb-4">AI videonuz başarıyla oluşturuldu.</p>
                <video id="videoPlayer" controls class="rounded-3 w-100 mb-4" style="max-height: 480px; background: #000;" preload="auto">
                    Tarayıcınız video oynatmayı desteklemiyor.
                </video>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a id="downloadBtn" href="#" download class="btn btn-gradient">
                        <i class="fa-solid fa-download me-1"></i> İndir
                    </a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-primary">
                        <i class="fa-solid fa-pen me-1"></i> Düzenle & Yayınla
                    </a>
                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-eye me-1"></i> Önizle
                    </a>
                </div>
            </div>

            {{-- Processing State --}}
            <div id="stateProcessing">
                <div class="mb-4">
                    <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;" role="status"></div>
                </div>
                <h3 class="fw-semibold mb-2">Video İşleniyor</h3>
                <p class="text-secondary mb-4" id="processingMessage">AI modeliniz videonuzu üretiyor, bu birkaç dakika sürebilir...</p>

                {{-- Progress Bar --}}
                <div class="progress mb-3" style="height: 10px; border-radius: 8px; background: rgba(255,255,255,0.1);">
                    <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                         role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                    </div>
                </div>
                <div class="d-flex justify-content-between small text-secondary mb-4">
                    <span>Video üretiliyor...</span>
                    <span id="progressText">0%</span>
                </div>

                <div class="alert alert-info small text-start" role="alert">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Video oluşturma <strong>2–4 dakika</strong> sürebilir. Bu sayfayı açık tutun.
                    Kapatırsanız video arka planda üretilmeye devam eder.
                </div>
            </div>

            {{-- Failed State --}}
            <div id="stateFailed" class="d-none">
                <div class="mb-3" style="font-size: 4rem;">❌</div>
                <h3 class="text-danger fw-bold mb-2">Video Üretilemedi</h3>
                <p class="text-secondary mb-3" id="errorMessage">Bir hata oluştu.</p>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('posts.video_create') }}" class="btn btn-gradient">
                        <i class="fa-solid fa-redo me-1"></i> Tekrar Dene
                    </a>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                        Gönderilerime Dön
                    </a>
                </div>
            </div>

        </div>

        {{-- Post Info --}}
        <div class="card-dark p-4">
            <h6 class="fw-semibold mb-3"><i class="fa-solid fa-info-circle me-2 text-muted"></i>Gönderi Bilgisi</h6>
            <div class="row g-2 text-sm">
                <div class="col-6">
                    <div class="text-secondary small">Tür</div>
                    <div class="fw-semibold">{{ ucfirst($post->type) }}</div>
                </div>
                <div class="col-6">
                    <div class="text-secondary small">Süre</div>
                    <div class="fw-semibold">{{ $post->video_duration ?? 5 }} saniye</div>
                </div>
                @if($post->caption)
                <div class="col-12">
                    <div class="text-secondary small">Caption</div>
                    <div class="fw-semibold small">{{ Str::limit($post->caption, 100) }}</div>
                </div>
                @endif
                <div class="col-6">
                    <div class="text-secondary small">Oluşturulma</div>
                    <div class="fw-semibold small">{{ $post->created_at->format('d.m.Y H:i') }}</div>
                </div>
                <div class="col-6">
                    <div class="text-secondary small">Durum</div>
                    <div class="fw-semibold">
                        <span class="badge bg-{{ $post->status === 'posted' ? 'success' : ($post->status === 'scheduled' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const POST_ID   = {{ $post->id }};
    const STATUS_URL = '{{ route("posts.video_task_status", $post->id) }}';

    @if($post->video_task_status === 'completed' && $post->video_path)
    // Zaten tamamlanmış
    showCompleted('{{ asset("storage/" . $post->video_path) }}');
    @elseif($post->video_task_status === 'failed')
    showFailed('{{ $post->ai_error ?? "Video üretilemedi." }}');
    @else
    // Polling başlat
    startPolling();
    @endif

    function startPolling() {
        let interval = 5000; // 5s → giderek azalır
        let attempts = 0;

        const poll = async () => {
            try {
                const resp = await fetch(STATUS_URL);
                const data = await resp.json();

                if (data.status === 'completed' && data.videoUrl) {
                    showCompleted(data.videoUrl);
                    return;
                }
                if (data.status === 'failed') {
                    showFailed(data.error || 'Video üretilemedi.');
                    return;
                }
                // processing
                if (data.progress > 0) {
                    document.getElementById('progressBar').style.width = data.progress + '%';
                    document.getElementById('progressBar').setAttribute('aria-valuenow', data.progress);
                    document.getElementById('progressText').textContent = data.progress + '%';
                } else {
                    // Simüle progress
                    const fake = Math.min(85, (attempts * 3));
                    document.getElementById('progressBar').style.width = fake + '%';
                    document.getElementById('progressText').textContent = '~' + fake + '%';
                }
                if (data.message) {
                    document.getElementById('processingMessage').textContent = data.message;
                }

            } catch(e) {
                console.warn('Polling error', e);
            }
            attempts++;
            // Max 10 dk bekleme (120 * 5s)
            if (attempts < 120) {
                setTimeout(poll, interval);
            } else {
                showFailed('Zaman aşımı. Lütfen sayfayı yenileyin.');
            }
        };

        setTimeout(poll, 3000);
    }

    function showCompleted(videoUrl) {
        document.getElementById('stateProcessing').classList.add('d-none');
        document.getElementById('stateCompleted').classList.remove('d-none');
        document.getElementById('stateFailed').classList.add('d-none');

        const player = document.getElementById('videoPlayer');
        player.src = videoUrl;
        document.getElementById('downloadBtn').href = videoUrl;

        // Confetti ile kutlama
        if (typeof confetti !== 'undefined') {
            confetti({ particleCount: 80, spread: 70, origin: { y: 0.6 } });
        }
    }

    function showFailed(errorMsg) {
        document.getElementById('stateProcessing').classList.add('d-none');
        document.getElementById('stateCompleted').classList.add('d-none');
        document.getElementById('stateFailed').classList.remove('d-none');
        document.getElementById('errorMessage').textContent = errorMsg;
    }
})();
</script>
@endpush

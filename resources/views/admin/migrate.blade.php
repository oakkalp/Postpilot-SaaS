@extends('layouts.dashboard')
@section('title', 'Migration Çalıştır')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><i class="fa-solid fa-database me-2"></i>Migration Çalıştır</h1>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <p class="text-muted mb-3">
                Veritabanı tablolarını güncellemek için (örn. Günlük içerik özelliği) aşağıdaki butona basın. Laravel migration'ları çalıştırılır.
            </p>
            <button type="button" class="btn btn-primary" id="runMigrateBtn">
                <i class="fa-solid fa-play me-1"></i>Migration Çalıştır
            </button>
            <div id="migrateResult" class="mt-3" style="display:none;"></div>
            <pre id="migrateOutput" class="bg-dark text-light p-3 rounded small mt-2 mb-0" style="max-height:400px;overflow:auto;display:none;white-space:pre-wrap;"></pre>
        </div>
    </div>
</div>
<script>
document.getElementById('runMigrateBtn').addEventListener('click', function() {
    var btn = this;
    var resultEl = document.getElementById('migrateResult');
    var outputEl = document.getElementById('migrateOutput');
    btn.disabled = true;
    resultEl.style.display = 'block';
    resultEl.innerHTML = '<span class="text-muted">Çalıştırılıyor…</span>';
    outputEl.style.display = 'none';
    fetch('{{ route("admin.run_migrate") }}?run=1', {
        method: 'GET',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        resultEl.innerHTML = data.success
            ? '<span class="text-success"><i class="fa-solid fa-check me-1"></i>Tamamlandı.</span>'
            : '<span class="text-danger">Hata.</span>';
        if (data.output) {
            outputEl.textContent = data.output;
            outputEl.style.display = 'block';
        }
    })
    .catch(function(e) {
        resultEl.innerHTML = '<span class="text-danger">İstek hatası: ' + e.message + '</span>';
    })
    .finally(function() { btn.disabled = false; });
});
</script>
@endsection

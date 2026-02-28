<?php
require __DIR__ . '/../vendor/autoload.php';
use Carbon\Carbon;

// Ensure timezone from PHP config is used
date_default_timezone_set(date_default_timezone_get());
$now = Carbon::now();
$offset = $now->getOffset();

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Sunucu Tarih/Saat</title>
  <style>body{font-family:system-ui,Segoe UI,Roboto,Helvetica,Arial;margin:24px}</style>
</head>
<body>
  <h2>Sunucu Tarih / Saat Kontrolü</h2>
  <ul>
    <li><strong>PHP date()</strong>: <?= htmlspecialchars(date('c')) ?></li>
    <li><strong>Carbon now</strong>: <?= htmlspecialchars($now->toIso8601String()) ?></li>
    <li><strong>Carbon timestamp</strong>: <?= htmlspecialchars($now->timestamp) ?></li>
    <li><strong>Carbon offset (seconds)</strong>: <?= htmlspecialchars($offset) ?></li>
    <li><strong>PHP timezone</strong>: <?= htmlspecialchars(date_default_timezone_get()) ?></li>
  </ul>

  <h3>Sunucu Saati (canlı)</h3>
  <div id="live" style="font-weight:700;font-size:1.1rem"></div>

  <script>
    // Use server epoch + offset to render server-local wall time in browser (prevents client TZ shift)
    const serverTs = <?= ($now->timestamp * 1000) ?>;
    const serverOffsetMs = <?= ($offset * 1000) ?>;
    let d = new Date(serverTs + serverOffsetMs);
    function pad(n){ return n.toString().padStart(2,'0'); }
    function fmt(dd){
      const months = ['Oca.','Şub.','Mar.','Nis.','May.','Haz.','Tem.','Ağu.','Eyl.','Eki.','Kas.','Ara.'];
      return pad(dd.getUTCDate()) + ' ' + months[dd.getUTCMonth()] + ' ' + dd.getUTCFullYear() + ' ' + pad(dd.getUTCHours()) + ':' + pad(dd.getUTCMinutes()) + ':' + pad(dd.getUTCSeconds());
    }
    document.getElementById('live').innerText = fmt(d);
    setInterval(()=>{ d.setUTCSeconds(d.getUTCSeconds()+1); document.getElementById('live').innerText = fmt(d); }, 1000);
  </script>
</body>
</html>


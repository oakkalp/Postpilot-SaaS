@extends('layouts.dashboard')
@section('title','Zamanlanmış Gönderiler (Admin)')
@section('content')
<div class="container py-4">
  <h3>Zamanlanmış Gönderiler</h3>
  <p class="text-muted">Sunucu zaman dilimi: <strong>{{ $server_timezone }}</strong></p>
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
        @foreach($posts as $p)
        <tr>
          <td>{{ $p->post_id }}</td>
          <td>{{ $p->user_id }} - {{ $p->user_name }} ({{ $p->user_email }})</td>
          <td>
            @if($p->status === 'failed')
              <span class="badge bg-danger">Failed</span>
            @elseif($p->status === 'scheduled')
              <span class="badge bg-warning text-dark">Scheduled</span>
            @else
              <span class="badge bg-secondary">{{ $p->status }}</span>
            @endif
          </td>
          <td>{{ $p->scheduled_date_utc }}</td>
          <td>{{ $p->scheduled_date_server }}</td>
          <td>{{ $p->scheduled_date_server }}</td>
          <td>{{ $p->updated_at }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection


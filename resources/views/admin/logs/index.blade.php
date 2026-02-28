@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('System Logs') }}</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Message') }}</th>
                        <th>{{ __('Context') }}</th>
                        <th>{{ __('Time') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>
                            <span class="badge bg-{{ $log->type === 'error' ? 'danger' : ($log->type === 'info' ? 'info' : 'secondary') }}">
                                {{ ucfirst($log->type) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($log->message, 50) }}</td>
                        <td>
                            @if($log->context)
                                <pre class="small mb-0" style="max-width: 300px; overflow-x: auto;">{{ json_encode($log->context) }}</pre>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection

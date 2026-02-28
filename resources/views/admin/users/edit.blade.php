@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit User') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">{{ __('Name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Email Address') }}</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Password') }} ({{ __('Leave blank to keep current') }})</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Role') }}</label>
                            <select name="role" class="form-control">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>{{ __('User') }}</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>{{ __('Admin') }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('Subscription') }}</label>
                            <select name="subscription_id" class="form-control">
                                <option value="">{{ __('None') }}</option>
                                @foreach($subscriptions as $sub)
                                    <option value="{{ $sub->id }}" {{ $user->subscription_id == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                        @if($sub->has_welcome_dm) ✉️ @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted small">✉️ işaretli paketler Karşılama DM özelliğini içerir.</div>
                        </div>

                        {{-- Admin Override: Karşılama DM --}}
                        <div class="card mb-3 border-warning border-opacity-50">
                            <div class="card-header py-2" style="background:rgba(255,193,7,.08);">
                                <h6 class="mb-0 fw-semibold" style="font-size:.85rem;">
                                    <i class="bi bi-chat-heart-fill text-primary me-1"></i>
                                    Karşılama DM — Admin Override
                                </h6>
                            </div>
                            <div class="card-body py-3">
                                <p class="text-muted mb-3" style="font-size:.78rem;">
                                    Paketin ayarından bağımsız olarak bu kullanıcı için Karşılama DM özelliğini
                                    zorla aktif veya pasif yapabilirsiniz.
                                    <strong>"Pakete bırak"</strong> seçeneği varsayılan davranışı uygular.
                                </p>
                                <div class="d-flex gap-3 flex-wrap">
                                    @php $override = $user->welcome_dm_override; @endphp

                                    <label class="d-flex align-items-center gap-2 px-3 py-2 rounded border"
                                        style="cursor:pointer;{{ is_null($override) ? 'border-color:#0d6efd!important;background:rgba(13,110,253,.06);' : '' }}">
                                        <input type="radio" name="welcome_dm_override" value=""
                                            {{ is_null($override) ? 'checked' : '' }}>
                                        <span style="font-size:.8rem;font-weight:600;">📦 Pakete bırak</span>
                                    </label>

                                    <label class="d-flex align-items-center gap-2 px-3 py-2 rounded border"
                                        style="cursor:pointer;{{ $override === true ? 'border-color:#198754!important;background:rgba(25,135,84,.06);' : '' }}">
                                        <input type="radio" name="welcome_dm_override" value="1"
                                            {{ $override === true ? 'checked' : '' }}>
                                        <span style="font-size:.8rem;font-weight:600;">✅ Zorla Aktif</span>
                                    </label>

                                    <label class="d-flex align-items-center gap-2 px-3 py-2 rounded border"
                                        style="cursor:pointer;{{ $override === false ? 'border-color:#dc3545!important;background:rgba(220,53,69,.06);' : '' }}">
                                        <input type="radio" name="welcome_dm_override" value="0"
                                            {{ $override === false ? 'checked' : '' }}>
                                        <span style="font-size:.8rem;font-weight:600;">🚫 Zorla Pasif</span>
                                    </label>
                                </div>

                                @if(!is_null($override))
                                <div class="mt-2 alert alert-{{ $override ? 'success' : 'danger' }} py-1 px-2 small mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Şu an bu kullanıcı için Karşılama DM <strong>{{ $override ? 'zorla aktif' : 'zorla pasif' }}</strong>.
                                    Paketi: <strong>{{ $user->subscription?->name ?? 'Yok' }}</strong>
                                    ({{ $user->subscription?->has_welcome_dm ? 'DM içeriyor' : 'DM içermiyor' }})
                                </div>
                                @endif
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="post-detail card-header d-flex justify-content-between align-items-center"
                     data-id="{{ $post->id }}"
                     data-scheduled="{{ $post->scheduled_date ? $post->scheduled_date->toIso8601String() : '' }}"
                     data-tags="{{ $post->hashtags ?? '' }}">
                    <span>{{ __('Post Details') }}</span>
                    <span class="badge bg-{{ in_array($post->status, ['published','posted']) ? 'success' : 'secondary' }}">
                        {{ __($post->status) }}
                    </span>
                </div>

                <div class="card-body post-detail-body">
                    <img src="{{ asset('storage/' . ($post->ai_generated_image ?? $post->image_path ?? '')) }}" class="img-fluid mb-3 rounded post-media" alt="{{ __('Post Image') }}">
                    
                    <div class="mb-3">
                        <label class="fw-bold">{{ __('Caption') }}:</label>
                        <p class="border p-2 rounded bg-light post-caption">{{ $post->caption }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">{{ __('Hashtags') }}:</label>
                        <p class="text-primary post-tags" data-tags="{{ $post->hashtags ?? '' }}">{{ $post->hashtags }}</p>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                        
                        @if($post->status != 'published')
                            <form action="{{ route('posts.publish', $post) }}" method="POST" class="d-inline-block">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-instagram"></i> {{ __('Publish to Instagram') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.home-layout')

@section('meta-title', $article->title)
@section('meta-description', $article->excerpt ?? $article->meta_description ?? 'Read ' . $article->title . ' by K.M. AL-AMIN')
@section('meta-keywords', $article->meta_keywords ?? '')

@section('content')

<!-- Article Detail -->
<article class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <!-- Article Header -->
                <header class="mb-5 text-center">
                    @if($article->category)
                        <span class="badge bg-primary-soft text-primary mb-3">{{ $article->category->name }}</span>
                    @endif
                    <h1 class="display-4 fw-bold mb-3">{{ $article->title }}</h1>
                    <div class="d-flex align-items-center justify-content-center gap-4 text-secondary">
                        <span><i class="ph ph-calendar me-1"></i> {{ $article->published_at->format('F j, Y') }}</span>
                        <span><i class="ph ph-eye me-1"></i> {{ $article->view_count }} views</span>
                    </div>
                </header>

                <!-- Thumbnail -->
                @if($article->thumbnail)
                    <div class="mb-5">
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" class="img-fluid rounded shadow-sm w-100" alt="{{ $article->title }}" style="max-height: 500px; object-fit: cover;">
                    </div>
                @endif

                <!-- Content -->
                <div class="article-content prose prose-lg max-w-none">
                    {!! $article->content !!}
                </div>

                <!-- Meta -->
                <hr class="my-5">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="text-secondary small">
                        <i class="ph ph-tag me-1"></i>
                        @if($article->category)
                            {{ $article->category->name }}
                        @else
                            Uncategorized
                        @endif
                    </div>
                    <div class="text-secondary small">
                        <i class="ph ph-eye me-1"></i>
                        {{ $article->view_count }} views
                    </div>
                </div>

                <!-- Share -->
                <div class="d-flex align-items-center gap-3 mb-4" style="border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 1.5rem 0;">
                    <span class="text-secondary small fw-medium">Share:</span>
                    <div class="d-flex gap-2">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($article->url) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on Twitter">
                            <i class="ph ph-logo-x"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($article->url) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on LinkedIn">
                            <i class="ph ph-logo-linkedin"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($article->url) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on Facebook">
                            <i class="ph ph-logo-facebook"></i>
                        </a>
                        <button class="share-btn" onclick="copyArticleUrl('{{ $article->url }}')" aria-label="Copy link">
                            <i class="ph ph-link"></i>
                        </button>
                    </div>
                </div>

                <!-- Navigation -->
                <hr class="my-5">
                <div class="d-flex justify-content-between">
                    <a href="{{ url('/article') }}" class="btn btn-outline-primary">
                        <i class="ph ph-arrow-left me-2"></i> Back to Blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>

@push('js')
<script>
function copyArticleUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        if (typeof showToast === 'function') {
            showToast('success', 'Link copied to clipboard!');
        } else {
            alert('Link copied to clipboard!');
        }
    }).catch(() => {
        if (typeof showToast === 'function') {
            showToast('error', 'Failed to copy link.');
        } else {
            alert('Failed to copy link.');
        }
    });
}
</script>
@endpush

@endsection
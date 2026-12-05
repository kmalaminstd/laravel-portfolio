@extends('layouts.home-layout')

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

@endsection
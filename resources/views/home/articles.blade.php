@extends('layouts.home-layout')

@section('meta-title', 'Blog')
@section('meta-description', 'Thoughts, tutorials, and insights on development by K.M. AL-AMIN')
@section('meta-keywords', 'blog, development, laravel, php, web development, tutorials')

@section('content')

<!-- Blog Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1 class="display-4 fw-bold">Blog</h1>
                <p class="lead text-secondary">Thoughts, tutorials, and insights on development</p>
            </div>
        </div>

        <div class="row g-4">
            @forelse($articles as $article)
                <div class="col-lg-6 col-xl-4">
                    <article class="card h-100 border-0 shadow-sm hover-shadow transition-all">
                        @if($article->thumbnail)
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: var(--primary-soft);">
                                <i class="ph ph-article fs-1" style="color: var(--primary);"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                @if($article->category)
                                    <span class="badge bg-primary-soft text-primary">{{ $article->category->name }}</span>
                                @endif
                            </div>
                            <h3 class="card-title h5 fw-bold">{{ $article->title }}</h3>
                            @if($article->excerpt)
                                <p class="card-text text-secondary flex-grow-1">{{ $article->excerpt }}</p>
                            @endif
                            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                <small class="text-secondary">
                                    <i class="ph ph-calendar me-1"></i>
                                    {{ $article->published_at->format('M j, Y') }}
                                </small>
                                <a href="{{ $article->url }}" class="btn btn-sm btn-outline-primary">
                                    Read More <i class="ph ph-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="ph ph-article fs-1 text-secondary mb-3"></i>
                    <h3>No articles yet</h3>
                    <p class="text-secondary">Check back soon for new content.</p>
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    {{ $articles->links() }}
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
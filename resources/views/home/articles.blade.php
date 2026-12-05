@extends('layouts.home-layout')

@section('meta-title', 'Blog')
@section('meta-description', 'Thoughts, tutorials, and insights on development by K.M. AL-AMIN')
@section('meta-keywords', 'blog, development, laravel, php, web development, tutorials')

@section('content')

<section class="page-header">
    <div class="container-site">
        <p class="eyebrow gs_reveal">Blog</p>
        <h1 class="gs_reveal">Notes & <em>insights</em></h1>
        <p class="gs_reveal_up">Thoughts on Laravel, backend systems, and building things that last.</p>
    </div>
</section>

<section class="section-tight" style="padding-top: 0;">
    <div class="container-site">
        @if(isset($articles) && $articles->count())
            <div class="articles-grid">
                @foreach($articles as $article)
                <article class="article-card gs_reveal_up">
                    @if($article->thumbnail)
                    <div class="article-card-media">
                        <a href="/article/{{ $article->slug }}">
                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" loading="lazy">
                        </a>
                    </div>
                    @endif
                    <div class="article-card-body">
                        <div class="article-card-meta">
                            {{ $article->published_at?->format('M d, Y') ?? $article->created_at?->format('M d, Y') }}
                        </div>
                        <h3><a href="/article/{{ $article->slug }}">{{ $article->title }}</a></h3>
                        @if($article->excerpt ?? $article->summary ?? null)
                            <p>{{ \Illuminate\Support\Str::limit($article->excerpt ?? $article->summary, 140) }}</p>
                        @endif
                        <a href="/article/{{ $article->slug }}" class="btn btn-outline btn-sm">Read more <i class="ph ph-arrow-right"></i></a>
                    </div>
                </article>
                @endforeach
            </div>
            @if(method_exists($articles, 'hasPages') && $articles->hasPages())
                <div style="margin-top: 3rem; display: flex; justify-content: center;">
                    {{ $articles->links() }}
                </div>
            @endif
        @else
            <p class="gs_reveal" style="text-align:center; color: var(--muted);">Articles will appear here once published from the admin panel.</p>
        @endif
    </div>
</section>

@endsection

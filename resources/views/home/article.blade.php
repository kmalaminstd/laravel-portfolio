@extends('layouts.home-layout')

@section('meta-title', $article->title)
@section('meta-description', $article->excerpt ?? $article->meta_description ?? 'Read ' . $article->title . ' by K.M. AL-AMIN')
@section('meta-keywords', $article->meta_keywords ?? '')

@section('content')

<section class="article-hero">
    <div class="container-site">
        <a href="/article" class="btn btn-outline btn-sm gs_reveal" style="margin-bottom: 1.5rem;">
            <i class="ph ph-arrow-left"></i> Back to blog
        </a>
        @if($article->category)
            <p class="eyebrow gs_reveal">{{ $article->category->name }}</p>
        @endif
        <h1 class="gs_reveal">{{ $article->title }}</h1>
        <div class="gs_reveal_up" style="display:flex; flex-wrap:wrap; gap:1.25rem; margin-top:1.25rem; font-size:0.85rem; color:var(--muted);">
            @if($article->published_at)
                <span><i class="ph ph-calendar-blank"></i> {{ $article->published_at->format('F j, Y') }}</span>
            @endif
            <span><i class="ph ph-eye"></i> {{ $article->view_count }} views</span>
        </div>
    </div>
</section>

@if($article->thumbnail)
<section class="container-site" style="margin-bottom: 2rem;">
    <div class="gs_reveal_up" style="border-radius: 4px; overflow: hidden; max-height: 480px;">
        <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->title }}" style="width:100%; height:100%; object-fit:cover; max-height:480px;">
    </div>
</section>
@endif

<section>
    <div class="container-site">
        <div class="article-body gs_reveal_up">
            {!! $article->content !!}
        </div>

        <div class="container-site" style="max-width:720px; margin:0 auto 4rem; padding:0 var(--gutter);">
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:1rem; padding-top:1.5rem; border-top: var(--border);">
                <span class="eyebrow" style="margin:0;">Share</span>
                <div style="display:flex; gap:0.5rem;">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url('/article/'.$article->slug)) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" aria-label="Share on X"><i class="ph ph-twitter-logo"></i></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url('/article/'.$article->slug)) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" aria-label="Share on LinkedIn"><i class="ph ph-linkedin-logo"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/article/'.$article->slug)) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" aria-label="Share on Facebook"><i class="ph ph-facebook-logo"></i></a>
                </div>
                <a href="/article" class="btn btn-primary btn-sm" style="margin-left:auto;">All articles</a>
            </div>
        </div>
    </div>
</section>

@endsection

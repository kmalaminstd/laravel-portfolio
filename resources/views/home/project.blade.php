@extends('layouts/home-layout')

@section('meta-title', $project->title ?? 'Project Details')
@section('meta-description', $project->short_summary ?? 'Project details by K.M. AL-AMIN')
@section('meta-keywords', $project->title ?? 'project, laravel, php, web development')

@section('content')

<section class="project-detail-hero">
    @foreach ($project?->projectMedia as $pm)
        @if($pm?->media?->featured)
            <img src="{{ asset('/storage/' . $pm->media->src) }}" alt="{{ $project->title }}">
        @endif
    @endforeach
    <div class="overlay-content">
        <a href="/projects" class="back-link"><i class="ph ph-arrow-left"></i> Back to work</a>
        <h1>{{ $project?->title }}</h1>
        <div class="project-techs">
            @foreach ($project?->techStacks as $tech)
                <span class="tech-chip" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);color:#fff;">{{ $tech->name }}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="project-detail-body">
    <div class="container-site">
        <div class="detail-grid">
            <div class="detail-content">
                <div class="gs_reveal_up">
                    <h3>Overview</h3>
                    <div class="prose">
                        {!! $project?->description !!}
                    </div>
                </div>

                @php
                    $gallery = $project->projectMedia->filter(fn($pm) => !$pm->media->featured);
                @endphp
                @if($gallery->count())
                <div class="gs_reveal_up">
                    <h3 style="margin-top: 2.5rem;">Screenshots</h3>
                    <div class="gallery-grid">
                        @foreach ($gallery as $pm)
                            <img src="{{ asset('/storage/' . $pm->media->src) }}"
                                 alt="Screenshot"
                                 class="gallery-img"
                                 data-full="{{ asset('/storage/' . $pm->media->src) }}"
                                 loading="lazy">
                        @endforeach
                    </div>
                </div>
                @endif

                @if($project?->process?->count())
                <div class="gs_reveal_up" style="margin-top: 2rem;">
                    <h3>Development process</h3>
                    <ul class="process-list">
                        @foreach ($project->process as $process)
                            <li>
                                <i class="ph-fill ph-check-circle"></i>
                                <span><strong>{{ $process->name }}</strong> — {{ $process->description }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if($project?->challenge?->description)
                <div class="gs_reveal_up" style="margin-top: 2rem;">
                    <h3>Challenges</h3>
                    <p class="prose">{{ $project->challenge->description }}</p>
                </div>
                @endif

                @if($project?->feature?->count())
                <div class="gs_reveal_up" style="margin-top: 2rem;">
                    <h3>Key features</h3>
                    <ul class="process-list">
                        @foreach ($project->feature as $feature)
                            <li>
                                <i class="ph-fill ph-check-circle"></i>
                                <span>{{ $feature->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

            <aside class="detail-sidebar">
                <div class="detail-panel gs_reveal_right">
                    <h5>Project details</h5>
                    @if($project?->client)
                    <div class="detail-meta-row">
                        <span class="label">Client</span>
                        <span class="value">{{ $project->client }}</span>
                    </div>
                    @endif
                    @if($project?->role)
                    <div class="detail-meta-row">
                        <span class="label">Role</span>
                        <span class="value">{{ $project->role }}</span>
                    </div>
                    @endif
                    @if($project?->timeline)
                    <div class="detail-meta-row">
                        <span class="label">Timeline</span>
                        <span class="value">{{ $project->timeline }}</span>
                    </div>
                    @endif
                    @if($project?->category)
                    <div class="detail-meta-row">
                        <span class="label">Category</span>
                        <span class="value">{{ $project->category->name }}</span>
                    </div>
                    @endif
                </div>

                <div class="detail-panel gs_reveal_right">
                    <h5>Links</h5>
                    <div style="display:flex;flex-direction:column;gap:0.75rem;">
                        @if($project?->live_link)
                            <a href="{{ $project->live_link }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm" style="justify-content:center;">Live site <i class="ph ph-arrow-up-right"></i></a>
                        @endif
                        @if($project?->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm" style="justify-content:center;">GitHub <i class="ph ph-github-logo"></i></a>
                        @endif
                        <a href="/projects" class="btn btn-outline btn-sm" style="justify-content:center;">All projects</a>
                    </div>
                </div>

                <div class="detail-panel gs_reveal_right">
                    <h5>Share</h5>
                    <div class="d-flex gap-2" style="margin-top: 0.5rem;">
                        @php $projectUrl = url('/project/' . $project->id) @endphp
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($project->title) }}&url={{ urlencode($projectUrl) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on Twitter">
                            <i class="ph ph-logo-x"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($projectUrl) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on LinkedIn">
                            <i class="ph ph-logo-linkedin"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($projectUrl) }}" target="_blank" rel="noopener" class="share-btn" aria-label="Share on Facebook">
                            <i class="ph ph-logo-facebook"></i>
                        </a>
                        <button class="share-btn" onclick="copyProjectUrl('{{ $projectUrl }}')" aria-label="Copy link">
                            <i class="ph ph-link"></i>
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- Lightweight lightbox --}}
<div id="lightbox" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.9);align-items:center;justify-content:center;padding:2rem;cursor:zoom-out;">
    <img id="lightboxImg" src="" alt="" style="max-width:100%;max-height:90vh;object-fit:contain;">
</div>

@push('js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const lb = document.getElementById('lightbox');
    const lbImg = document.getElementById('lightboxImg');
    document.querySelectorAll('.gallery-img').forEach(img => {
        img.style.cursor = 'zoom-in';
        img.addEventListener('click', () => {
            lbImg.src = img.dataset.full || img.src;
            lb.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    });
    lb.addEventListener('click', () => {
        lb.style.display = 'none';
        document.body.style.overflow = '';
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && lb.style.display === 'flex') {
            lb.style.display = 'none';
            document.body.style.overflow = '';
        }
    });
});

function copyProjectUrl(url) {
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
